<?php

namespace App\Http\Controllers;

use App\Models\RplApplication;
use App\Support\RplCurriculum;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Throwable;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class RplReviewController extends Controller
{
    private const ACTIONS = [
        'submitted' => ['revision' => 'Kembalikan untuk perbaikan', 'assessment' => 'Verifikasi dan tugaskan asesor'],
        'assessment' => ['plenary' => 'Kirim rekomendasi asesor'],
        'plenary' => ['participant' => 'Sampaikan hasil pleno kepada pemohon'],
        'objection' => ['assessment' => 'Tinjau kembali bersama asesor'],
        'committee' => ['director' => 'Setujui sebagai Komite RPL'],
        'director' => ['published' => 'Catat SK Direktur dan umumkan hasil'],
    ];

    public static function visible(User $user)
    {
        if ($user->canAdministerRpl()) {
            return RplApplication::query();
        }
        $query = RplApplication::query()->where('status', '!=', 'draft');
        switch ($user->role) {
            case 'Panitia':
                return $query;
            case 'Asesor RPL':
                return $query->where('assessor_id', $user->id)
                    ->whereIn('status', ['assessment', 'plenary', 'participant', 'objection', 'committee', 'director', 'published']);
            case 'Komite RPL':
                return $query->whereIn('status', ['committee', 'director', 'published']);
            case 'Direktur':
                return $query->whereIn('status', ['director', 'published']);
            default:
                return $query->whereRaw('1 = 0');
        }
    }

    public function show(Request $request, RplApplication $application)
    {
        $user = $request->user();
        abort_unless(self::visible($user)->whereKey($application->id)->exists(), 403);

        return view('rpl.review', [
            'application' => $application->load('user'),
            'actions' => $this->actions($user, $application),
            'assessors' => $application->status === 'submitted'
                ? User::where('role', 'Asesor RPL')->when($user->canAdministerRpl(), function ($query) use ($user) {
                    $query->orWhere('id', $user->id);
                })->orderBy('name')->get(['id', 'name']) : collect(),
            'actors' => User::whereIn('id', collect($application->history)->pluck('actor'))->pluck('name', 'id'),
            'courses' => RplCurriculum::COURSES,
        ]);
    }

    public function update(Request $request, RplApplication $application)
    {
        $user = $request->user();
        $data = $request->validate(['status' => 'required|string', 'note' => 'required|string|max:3000']);
        DB::transaction(function () use ($request, $user, $application, $data) {
            $application = RplApplication::lockForUpdate()->findOrFail($application->id);
            $next = $data['status'];
            abort_unless(isset($this->actions($user, $application)[$next]), 403);
            if ($next === 'assessment' && $application->status === 'submitted') {
                if ($application->virtual_account && !$application->payment_verified_at) {
                    throw ValidationException::withMessages(['status' => 'Keuangan harus memverifikasi pembayaran VA sebelum penugasan asesor.']);
                }
                $assignment = $request->validate([
                    'assessment_at' => 'required_with:assessment_location|nullable|date_format:Y-m-d\TH:i',
                    'assessment_location' => 'required_with:assessment_at|nullable|string|max:255',
                    'assessor_id' => ['required', 'integer', Rule::exists('users', 'id')->where(function ($query) use ($user) {
                        $query->where(function ($roles) use ($user) {
                            $roles->where('role', 'Asesor RPL');
                            if ($user->canAdministerRpl()) {
                                $roles->orWhere('id', $user->id);
                            }
                        });
                    })],
                ]);
                $application->assessor_id = $assignment['assessor_id'];
                $application->assessment_at = isset($assignment['assessment_at']) ? str_replace('T', ' ', $assignment['assessment_at']) . ':00' : null;
                $application->assessment_location = $assignment['assessment_location'] ?? null;
            }
            if ($next === 'plenary') {
                $application->assessment = $this->assessment($request, $application);
            }

            $application->record($next, $user->id, $data['note']);
            $application->save();
        });

        return redirect()->route('rpl.review', $application)->with('message', 'Tahapan berhasil dicatat.');
    }

    public function respond(Request $request, ?RplApplication $application = null)
    {
        $user = $request->user();
        $assisted = $application !== null;
        $application = RplApplication::forApplicantAction($user, $application);
        $data = $request->validate([
            'decision' => 'required|in:committee,objection',
            'note' => 'required_if:decision,objection|nullable|string|max:3000',
            'scope' => 'required_if:decision,objection|nullable|string|max:500',
            'acknowledge' => 'accepted',
            'evidence' => 'exclude_unless:decision,objection|nullable|file|mimes:pdf|max:10240',
        ]);

        $created = null;
        $replaced = null;
        $disk = Storage::disk('local');
        try {
            DB::transaction(function () use ($user, $application, $data, &$created, &$replaced) {
                $application = RplApplication::lockForUpdate()->findOrFail($application->id);
                abort_unless($application->status === 'participant', 409);
                if (isset($data['evidence'])) {
                    $created = $data['evidence']->store('rpl/' . $application->id, 'local');
                    if (!$created) {
                        throw new \RuntimeException('Penyimpanan bukti keberatan gagal.');
                    }
                    $documents = $application->documents ?? [];
                    $replaced = $documents[RplApplication::OBJECTION_DOCUMENT] ?? null;
                    $documents[RplApplication::OBJECTION_DOCUMENT] = $created;
                    $application->documents = $documents;
                }
                $note = $data['decision'] === 'objection'
                    ? 'Mata kuliah/aspek: ' . $data['scope'] . "\nAlasan: " . $data['note']
                    : 'Peserta menyetujui rekomendasi untuk diteruskan ke Komite RPL.';
                $application->record($data['decision'], $user->id, $note);
                $application->save();
            });
        } catch (Throwable $exception) {
            if ($created) {
                $disk->delete($created);
            }
            throw $exception;
        }
        if ($replaced) {
            $disk->delete($replaced);
        }

        $destination = $assisted ? route('rpl.assisted.dashboard', $application) : route('rpl.dashboard');
        return redirect($destination)->with('message', 'Tanggapan berhasil dicatat.');
    }

    private function actions(User $user, RplApplication $application): array
    {
        $status = $application->status;
        if ($user->canAdministerRpl()) {
            return self::ACTIONS[$status] ?? [];
        }

        $allowed = [
            'submitted' => ['Admin', 'Panitia'],
            'assessment' => $application->assessor_id === $user->id ? ['Asesor RPL'] : [],
            'plenary' => ['Admin', 'Panitia'],
            'objection' => ['Admin', 'Panitia'],
            'committee' => ['Komite RPL'],
            'director' => ['Direktur'],
        ];

        return in_array($user->role, $allowed[$status] ?? [], true) ? self::ACTIONS[$status] : [];
    }

    private function assessment(Request $request, RplApplication $application): array
    {
        $data = $request->validate([
            'results' => 'required|array',
            'results.*.recognized' => 'required|in:yes,no',
            'results.*.grade' => 'nullable|string|max:12',
            'results.*.note' => 'required|string|max:1000',
            'results.*.vatm' => 'nullable|array',
            'results.*.vatm.*' => 'nullable|array',
            'results.*.vatm.*.*' => 'nullable|in:yes,no',
        ]);
        $claims = $application->details['claims'];
        $courses = RplCurriculum::COURSES;
        $credits = 0;
        $results = [];
        foreach ($claims as $code => $claim) {
            $result = $data['results'][$code] ?? [];
            if (!isset($result['recognized'], $result['note'])) {
                throw ValidationException::withMessages(['results' => "Isi hasil asesmen untuk $code."]);
            }
            $recognized = $result['recognized'] === 'yes';
            if ($recognized && empty($result['grade'])) {
                throw ValidationException::withMessages(['results' => "Isi nilai akademik untuk $code."]);
            }

            $checks = [];
            if ($claim['mechanism'] === 'acquisition') {
                foreach ($courses[$code]['indicators'] as $index => $indicator) {
                    foreach (['V', 'A', 'T', 'M'] as $criterion) {
                        $value = $result['vatm'][$index][$criterion] ?? null;
                        if (!$value) {
                            throw ValidationException::withMessages(['results' => "Lengkapi pemeriksaan VATM untuk $code."]);
                        }
                        $checks[$index][$criterion] = $value;
                    }
                }
            }
            $accepted = $recognized ? $courses[$code]['credits'] : 0;
            $credits += $accepted;
            $results[$code] = [
                'credits' => $accepted,
                'grade' => $recognized ? $result['grade'] : null,
                'note' => $result['note'],
                'vatm' => $checks,
            ];
        }
        if ($credits > 100) {
            throw ValidationException::withMessages(['results' => 'Jumlah pengakuan tidak boleh melebihi 100 SKS.']);
        }
        return ['courses' => $results, 'credits' => $credits];
    }
}
