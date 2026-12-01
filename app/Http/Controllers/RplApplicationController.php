<?php

namespace App\Http\Controllers;

use App\Models\RplApplication;
use App\Models\User;
use App\Support\RplApplicantForms;
use App\Support\RplCurriculum;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Throwable;

class RplApplicationController extends Controller
{
    public const PROGRAMS = [
        'tlb' => 'D-III Teknik Listrik Bandara',
        'mekanikal' => 'D-III Mekanikal',
        'bangunan' => 'D-III Teknik Bangunan dan Landasan',
        'tbu' => 'D-III Teknologi Bandar Udara',
        'teknik' => 'D-III Rumpun Teknik (Sipil, Elektro, Mesin, atau Dirgantara)',
    ];

    public function index(Request $request)
    {
        $user = $request->user();
        if ($user->isRplApplicant()) {
            if (!RplApplication::whereUserId($user->id)->exists()) {
                return view('rpl.enroll', ['registrationOpen' => RplApplication::registrationOpen()]);
            }
            return $this->applicantDashboard($request);
        }

        abort_unless(in_array($user->role, RplAuthController::STAFF, true), 403);
        if ($user->role === 'Keuangan') {
            return redirect()->route('rpl.payments');
        }

        $scope = RplReviewController::visible($user);
        $counts = (clone $scope)->selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status');
        $status = $request->validate(['status' => ['nullable', Rule::in(array_keys(RplApplication::LABELS))]])['status'] ?? null;
        if ($status) {
            $scope->where('status', $status);
        }
        $applications = $scope->with('user')->latest()->paginate(25)->withQueryString();
        return view('rpl.queue', compact('applications', 'counts', 'status'));
    }

    public function enroll(Request $request)
    {
        abort_unless($request->user()->isRplApplicant(), 403);
        abort_unless(RplApplication::registrationOpen(), 403, 'Pendaftaran RPL sedang ditutup.');
        DB::transaction(function () use ($request) {
            $user = User::lockForUpdate()->findOrFail($request->user()->id);
            if (!RplApplication::whereUserId($user->id)->exists()) {
                $application = new RplApplication();
                $application->user_id = $user->id;
                $application->save();
            }
        });
        return redirect()->route('rpl.dashboard');
    }

    public function applicantDashboard(Request $request, ?RplApplication $application = null)
    {
        $assisted = $application !== null;
        $application = RplApplication::forApplicantAction($request->user(), $application);
        return view('rpl.dashboard', [
            'application' => $application,
            'assisted' => $assisted,
            'courses' => RplCurriculum::COURSES,
        ]);
    }

    public function edit(Request $request, ?RplApplication $application = null)
    {
        $assisted = $application !== null;
        $application = RplApplication::forApplicantAction($request->user(), $application);
        abort_unless(in_array($application->status, ['draft', 'revision'], true), 403);
        return view('rpl.application', [
            'application' => $application,
            'assisted' => $assisted,
            'programs' => self::PROGRAMS,
            'courses' => RplCurriculum::COURSES,
        ]);
    }

    public function submit(Request $request, ?RplApplication $application = null)
    {
        $assisted = $application !== null;
        $application = RplApplication::forApplicantAction($request->user(), $application);
        abort_unless(in_array($application->status, ['draft', 'revision'], true), 403);
        abort_if($application->status === 'draft' && !RplApplication::registrationOpen(), 403, 'Pendaftaran RPL sedang ditutup.');
        $catalog = array_diff_key(RplCurriculum::COURSES, ['6TRBUA849' => true]);
        $cvRules = [];
        foreach (RplApplicantForms::CV as $field => $definition) {
            $cvRules['cv.' . $field] = 'nullable|string|max:' . $definition[1];
        }
        $data = $request->validate($cvRules + [
            'nik' => 'required|digits:16',
            'birthplace' => 'required|string|max:120',
            'birthdate' => 'required|date|before:today',
            'gender' => 'required|in:Laki-laki,Perempuan',
            'marital_status' => 'required|in:Lajang,Menikah,Pernah menikah',
            'nationality' => 'required|string|max:100',
            'phone' => 'required|string|max:32',
            'home_phone' => 'nullable|string|max:32',
            'work_phone' => 'nullable|string|max:32',
            'address' => 'required|string|max:1000',
            'postal_code' => 'nullable|digits:5',
            'institution' => 'required|string|max:200',
            'origin' => ['required', Rule::in(array_keys(self::PROGRAMS))],
            'origin_name' => 'required|string|max:150',
            'student_number' => 'nullable|string|max:50',
            'diploma_number' => 'nullable|string|max:100',
            'gpa' => 'nullable|numeric|between:0,4',
            'completed_credits' => 'nullable|integer|min:0',
            'graduation_year' => 'required|integer|min:1950|max:' . now()->year,
            'employer' => 'nullable|string|max:180',
            'position' => 'nullable|string|max:120',
            'months' => 'required_if:origin,teknik|nullable|integer|max:900|min:' . ($request->input('origin') === 'teknik' ? 12 : 0),
            'experience' => 'required_if:origin,teknik|nullable|string|max:3000',
            'courses' => 'required|array|min:1|max:' . count($catalog),
            'courses.*' => 'nullable|in:transfer,acquisition',
            'transfer' => 'nullable|array',
            'transfer.*' => 'nullable|string|max:300',
            'fed' => 'nullable|array',
            'fed.*' => 'array',
            'fed.*.*.rating' => 'nullable|in:SB,B,TP',
            'fed.*.*.evidence' => 'nullable|string|max:100',
            'fed.*.*.note' => 'nullable|string|max:1000',
            'evidence_index' => 'nullable|string|max:12000',
            'cv' => 'nullable|array:' . implode(',', array_keys(RplApplicantForms::CV)),
            'declaration' => 'accepted',
            'finalize' => 'accepted',
            'documents' => 'nullable|array:' . implode(',', array_keys(RplApplication::DOCUMENTS)),
            'documents.*' => 'file|mimes:pdf,jpg,jpeg,png|max:10240',
        ]);

        $selected = array_filter($data['courses']);
        if (!$selected || array_diff_key($selected, $catalog)) {
            throw ValidationException::withMessages(['courses' => 'Pilih minimal satu mata kuliah yang dapat diajukan.']);
        }

        $evidence = RplApplicantForms::evidenceIndex($data['evidence_index'] ?? null);
        if (in_array('acquisition', $selected, true) && !$evidence) {
            throw ValidationException::withMessages(['evidence_index' => 'Isi daftar bukti untuk perolehan kredit.']);
        }
        $claims = [];
        foreach ($selected as $code => $mechanism) {
            if ($mechanism === 'transfer') {
                $origin = $data['transfer'][$code] ?? null;
                if (!$origin) {
                    throw ValidationException::withMessages(['courses' => "Isi keterangan mata kuliah asal untuk $code."]);
                }
                $claims[$code] = ['mechanism' => $mechanism, 'origin' => $origin];
                continue;
            }

            $ratings = [];
            foreach ($catalog[$code]['indicators'] as $index => $indicator) {
                $entry = $data['fed'][$code][$index] ?? [];
                if (empty($entry['rating']) || ($entry['rating'] !== 'TP' && empty($entry['evidence']))) {
                    throw ValidationException::withMessages(['courses' => "Lengkapi penilaian diri dan kode bukti yang relevan untuk $code."]);
                }
                $codes = preg_split('/[\s,;]+/', strtoupper($entry['evidence'] ?? ''), -1, PREG_SPLIT_NO_EMPTY);
                if (array_diff($codes, array_keys($evidence))) {
                    throw ValidationException::withMessages(['courses' => "Kode bukti untuk $code harus terdaftar pada Daftar Bukti FED."]);
                }
                $ratings[] = [
                    'rating' => $entry['rating'],
                    'evidence' => $codes ? implode(', ', $codes) : null,
                    'note' => $entry['note'] ?? null,
                ];
            }
            $claims[$code] = ['mechanism' => $mechanism, 'ratings' => $ratings];
        }

        $required = ['identity', 'diploma', 'transcript', 'cv', 'payment'];
        if (in_array('transfer', $selected, true)) {
            $required[] = 'syllabus';
        }
        if (in_array('acquisition', $selected, true)) {
            $required[] = 'portfolio';
        }
        if ($data['origin'] === 'teknik') {
            $required[] = 'work';
        }
        $files = $request->file('documents', []);
        $created = [];
        $replaced = [];
        $disk = Storage::disk('local');
        try {
            DB::transaction(function () use ($application, $request, $data, $claims, $required, $files, &$created, &$replaced) {
                $application = RplApplication::lockForUpdate()->findOrFail($application->id);
                abort_unless(in_array($application->status, ['draft', 'revision'], true), 409);
                $documents = $application->documents ?? [];
                if (config('rpl.require_va') && !$application->virtual_account && !$application->submitted_at) {
                    throw ValidationException::withMessages(['documents.payment' => 'Tunggu nomor virtual account dari bagian Keuangan.']);
                }
                if (isset($files['payment']) && $application->payment_verified_at) {
                    throw ValidationException::withMessages(['documents.payment' => 'Bukti pembayaran yang sudah terverifikasi tidak dapat diganti.']);
                }
                if ($application->payment_note && !$application->payment_verified_at && !isset($files['payment'])) {
                    throw ValidationException::withMessages(['documents.payment' => 'Unggah bukti pembayaran pengganti.']);
                }
                foreach ($required as $key) {
                    if (!isset($files[$key]) && !isset($documents[$key])) {
                        throw ValidationException::withMessages(["documents.$key" => 'Unggah ' . RplApplication::DOCUMENTS[$key] . '.']);
                    }
                }
                foreach ($files as $key => $file) {
                    $path = $file->store('rpl/' . $application->id, 'local');
                    if (!$path) {
                        throw new \RuntimeException('Penyimpanan dokumen RPL gagal.');
                    }
                    $created[] = $path;
                    if (isset($documents[$key])) {
                        $replaced[] = $documents[$key];
                    }
                    $documents[$key] = $path;
                }
                $application->details = collect($data)->except(['courses', 'transfer', 'fed', 'documents', 'finalize'])
                    ->put('claims', $claims)->all();
                $application->documents = $documents;
                if (isset($files['payment'])) {
                    $application->payment_note = null;
                }
                $application->record('submitted', $request->user()->id);
                $application->save();
            });
        } catch (Throwable $exception) {
            $disk->delete($created);
            throw $exception;
        }
        $disk->delete($replaced);

        $destination = $assisted ? route('rpl.assisted.dashboard', $application) : route('rpl.dashboard');
        return redirect($destination)->with('message', 'Permohonan RPL berhasil dikirim.');
    }

    public function download(Request $request, RplApplication $application, string $key)
    {
        $user = $request->user();
        abort_unless($application->user_id === $user->id ||
            ($key === 'payment' && RplPaymentController::canManage($user)) ||
            RplReviewController::visible($user)->whereKey($application->id)->exists(), 403);

        $path = $application->documents[$key] ?? null;
        $disk = Storage::disk('local');
        abort_unless($path && RplApplication::documentLabel($key) && $disk->exists($path), 404);

        return $disk->download($path, $key . '.' . pathinfo($path, PATHINFO_EXTENSION), [
            'Cache-Control' => 'private, no-store',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

}
