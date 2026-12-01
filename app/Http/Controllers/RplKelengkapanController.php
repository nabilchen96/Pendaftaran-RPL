<?php

namespace App\Http\Controllers;

use App\Models\Catar;
use App\Models\Dokumen;
use App\Models\RplKelengkapan;
use App\Models\User;
use App\Support\RplCurriculum;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Throwable;

class RplKelengkapanController extends Controller
{
    private const TABS = ['home' => 'Biodata', 'profile' => 'Pendidikan dan mata kuliah', 'contact' => 'Dokumen'];

    public function show(Request $request, ?Catar $catar = null)
    {
        if (!$catar) {
            $catar = Catar::where('user_id', $request->user()->id)->first();
        }
        $tab = $request->query('p', 'home');
        abort_unless(is_string($tab) && isset(self::TABS[$tab]), 404);
        if (!$catar) {
            return view('backend.catar.index', ['catar' => null]);
        }

        $this->authorizeAccess($request, $catar);
        $kelengkapan = RplKelengkapan::find($catar->id) ?? new RplKelengkapan();
        $legacy = Dokumen::where('catar_id', $catar->id)->first();
        $documents = $kelengkapan->dokumen ?? [];
        foreach (['ktp', 'ijazah', 'transkrip_nilai'] as $key) {
            if (!empty($legacy->{$key})) {
                $documents[$key] = $documents[$key] ?? $legacy->{$key};
            }
        }

        return view('backend.catar.index', [
            'catar' => $catar,
            'participant' => User::findOrFail($catar->user_id),
            'program' => DB::table('prodis')->where('id', $catar->prodi_id)->value('nama_prodi'),
            'kelengkapan' => $kelengkapan,
            'documents' => $documents,
            'tab' => $tab,
            'tabs' => self::TABS,
            'courses' => collect(RplCurriculum::COURSES)->except('6TRBUA849')->groupBy(function ($course, $code) {
                return (int) substr($code, 6, 1);
            }, true),
            'editable' => $this->canEdit($request, $catar),
        ]);
    }

    public function save(Request $request, Catar $catar, string $tab)
    {
        $this->authorizeAccess($request, $catar);
        abort_unless(isset(self::TABS[$tab]), 404);
        abort_unless($this->canEdit($request, $catar), 403);

        if ($tab === 'contact') {
            $this->saveDocuments($request, $catar);
        } else {
            $data = $tab === 'home' ? $this->validateBiodata($request) : $this->validateEducation($request);
            DB::transaction(function () use ($catar, $request, $tab, $data) {
                $locked = Catar::lockForUpdate()->findOrFail($catar->id);
                abort_unless($this->canEdit($request, $locked), 403);
                $form = RplKelengkapan::firstOrNew(['catar_id' => $locked->id]);
                if ($tab === 'home') {
                    $keys = ['nik', 'tempat_lahir', 'tanggal_lahir', 'jenis_kelamin', 'no_hp', 'jalan', 'provinsi', 'kota'];
                    $locked->fill(Arr::only($data, $keys))->save();
                    $participant = User::findOrFail($locked->user_id);
                    $participant->name = $data['name'];
                    $participant->save();
                    $form->biodata = Arr::except($data, array_merge($keys, ['name']));
                } else {
                    $keys = ['asal_sekolah', 'asal_jurusan', 'kota_sekolah', 'tahun_lulus', 'nomor_ijazah'];
                    $locked->fill(Arr::only($data, $keys))->save();
                    $form->pendidikan = Arr::except($data, $keys);
                }
                $form->save();
            });
        }
        return redirect()->to($catar->user_id == $request->user()->id
            ? route('rpl.kelengkapan', ['p' => $tab])
            : route('rpl.kelengkapan.review', [$catar, 'p' => $tab]))
            ->with('kelengkapan_status', 'Kelengkapan data berhasil disimpan.');
    }

    public function download(Request $request, Catar $catar, string $key)
    {
        $this->authorizeAccess($request, $catar);
        abort_unless(isset(RplKelengkapan::DOCUMENTS[$key]), 404);
        $form = RplKelengkapan::find($catar->id);
        $path = $form->dokumen[$key] ?? null;
        if ($path && Storage::disk('local')->exists($path)) {
            return Storage::disk('local')->download($path, $key . '.' . pathinfo($path, PATHINFO_EXTENSION), [
                'Cache-Control' => 'private, no-store',
                'X-Content-Type-Options' => 'nosniff',
            ]);
        }

        abort_unless(in_array($key, ['ktp', 'ijazah', 'transkrip_nilai'], true), 404);
        $legacy = Dokumen::where('catar_id', $catar->id)->value($key);
        abort_unless($legacy && $legacy === basename($legacy) && is_file(public_path("$key/$legacy")), 404);
        return response()->download(public_path("$key/$legacy"), null, [
            'Cache-Control' => 'private, no-store',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    private function authorizeAccess(Request $request, Catar $catar): void
    {
        $user = $request->user();
        abort_unless($catar->user_id == $user->id || in_array($user->role, ['Admin', 'Panitia'], true), 403);
    }

    private function canEdit(Request $request, Catar $catar): bool
    {
        $user = $request->user();
        return $user->role === 'Admin' || ($catar->user_id == $user->id &&
            !in_array($catar->status_berkas, ['Lolos Berkas', 'Minta Tinjau Ulang'], true));
    }

    private function validateBiodata(Request $request): array
    {
        return $request->validate([
            'name' => 'required|string|max:150',
            'nik' => 'required|digits:16',
            'tempat_lahir' => 'required|string|max:120',
            'tanggal_lahir' => 'required|date_format:Y-m-d|before:today',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'status_perkawinan' => 'required|in:Lajang,Menikah,Pernah menikah',
            'kebangsaan' => 'required|string|max:100',
            'no_hp' => 'required|digits_between:8,13',
            'telepon_rumah' => 'nullable|string|max:32',
            'telepon_kantor' => 'nullable|string|max:32',
            'jalan' => 'required|string|max:255',
            'provinsi' => 'required|string|max:100',
            'kota' => 'required|string|max:100',
            'kode_pos' => 'nullable|digits:5',
        ]);
    }

    private function validateEducation(Request $request): array
    {
        $data = $request->validate([
            'kelompok_asal' => ['required', Rule::in(array_keys(RplKelengkapan::PROGRAMS))],
            'asal_sekolah' => 'required|string|max:200',
            'asal_jurusan' => 'required|string|max:150',
            'kota_sekolah' => 'nullable|string|max:100',
            'tahun_lulus' => 'required|integer|min:1950|max:' . now()->year,
            'nomor_ijazah' => 'nullable|string|max:100',
            'nim' => 'nullable|string|max:60',
            'ipk' => 'nullable|numeric|between:0,4',
            'instansi' => 'nullable|string|max:180',
            'jabatan' => 'nullable|string|max:120',
            'lama_kerja' => 'required_if:kelompok_asal,teknik|nullable|integer|max:900|min:' . ($request->input('kelompok_asal') === 'teknik' ? 12 : 0),
            'pengalaman' => 'required_if:kelompok_asal,teknik|nullable|string|max:3000',
            'mata_kuliah' => 'required|array|max:55',
            'mata_kuliah.*' => 'nullable|in:transfer,perolehan',
            'pernyataan' => 'accepted',
        ]);
        $data['mata_kuliah'] = array_filter($data['mata_kuliah']);
        $catalog = array_diff_key(RplCurriculum::COURSES, ['6TRBUA849' => true]);
        if (!$data['mata_kuliah'] || array_diff_key($data['mata_kuliah'], $catalog)) {
            throw ValidationException::withMessages(['mata_kuliah' => 'Pilih minimal satu mata kuliah yang dapat diajukan untuk RPL.']);
        }
        return $data;
    }

    private function saveDocuments(Request $request, Catar $catar): void
    {
        $request->validate([
            'dokumen' => 'required|array:' . implode(',', array_keys(RplKelengkapan::DOCUMENTS)),
            'dokumen.*' => 'file|mimes:pdf,jpg,jpeg,png|max:10240',
        ]);
        $created = [];
        $replaced = [];
        $disk = Storage::disk('local');
        try {
            DB::transaction(function () use ($request, $catar, &$created, &$replaced) {
                $locked = Catar::lockForUpdate()->findOrFail($catar->id);
                abort_unless($this->canEdit($request, $locked), 403);
                $form = RplKelengkapan::firstOrNew(['catar_id' => $locked->id]);
                $documents = $form->dokumen ?? [];
                foreach ($request->file('dokumen', []) as $key => $file) {
                    $path = $file->store('kelengkapan-rpl/' . $locked->id, 'local');
                    if (!$path) {
                        throw new \RuntimeException('Penyimpanan dokumen RPL gagal.');
                    }
                    $created[] = $path;
                    if (isset($documents[$key])) {
                        $replaced[] = $documents[$key];
                    }
                    $documents[$key] = $path;
                }
                $form->dokumen = $documents;
                $form->save();
            });
        } catch (Throwable $exception) {
            $disk->delete($created);
            throw $exception;
        }
        $disk->delete($replaced);
    }
}
