<?php

namespace App\Http\Controllers;

use App\Models\RplApplication;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class RplPaymentController extends Controller
{
    public static function canManage(User $user): bool
    {
        return $user->isSuperAdmin() || in_array($user->role, ['Admin', 'Keuangan'], true);
    }

    public function index(Request $request)
    {
        abort_unless(self::canManage($request->user()), 403);
        $scope = RplApplication::query();
        $summary = [
            'assigned' => (clone $scope)->whereNotNull('virtual_account')->count(),
            'verified' => (clone $scope)->whereNotNull('payment_verified_at')->count(),
            'unverified' => (clone $scope)->whereNotNull('submitted_at')->whereNull('payment_verified_at')->count(),
        ];
        $applications = $scope->with('user')->latest('id')->paginate(25);

        return view('rpl.payments', compact('applications', 'summary'));
    }

    public function show(Request $request, RplApplication $application)
    {
        abort_unless(self::canManage($request->user()), 403);

        return view('rpl.payment', ['application' => $application->load('user')]);
    }

    public function update(Request $request, RplApplication $application)
    {
        abort_unless(self::canManage($request->user()), 403);
        $action = $request->validate(['action' => 'required|in:assign,confirm,reject'])['action'];

        DB::transaction(function () use ($request, $application, $action) {
            $application = RplApplication::lockForUpdate()->findOrFail($application->id);
            abort_unless(in_array($application->status, ['draft', 'submitted', 'revision'], true), 409);
            abort_if($application->payment_verified_at, 409);

            if ($action === 'assign') {
                abort_unless(in_array($application->status, ['draft', 'revision'], true), 409);
                $data = $request->validate([
                    'virtual_account' => ['required', 'digits_between:6,24', Rule::unique('rpl_applications')->ignore($application->id)],
                    'payment_bank' => 'required|string|max:80',
                    'payment_due_on' => 'required|date_format:Y-m-d|after_or_equal:' . now('Asia/Jakarta')->toDateString(),
                ]);
                if (!$application->virtual_account && isset($application->documents['payment'])) {
                    throw ValidationException::withMessages(['virtual_account' => 'Permohonan sudah memakai bukti pembayaran. Periksa bukti sebelum mengubah metode.']);
                }
                if ($application->virtual_account && $application->virtual_account !== $data['virtual_account']) {
                    throw ValidationException::withMessages(['virtual_account' => 'Nomor VA sudah ditetapkan untuk permohonan ini.']);
                }
                $application->forceFill($data)->save();
                return;
            }

            abort_unless(isset($application->documents['payment']), 409);
            $data = $request->validate(['payment_note' => 'required|string|max:1000']);
            $application->payment_note = $data['payment_note'];
            if ($action === 'confirm') {
                $application->payment_verified_at = now();
                $application->payment_verified_by = $request->user()->id;
            } else {
                $application->record('revision', $request->user()->id, 'Bukti pembayaran: ' . $data['payment_note']);
            }
            $application->save();
        });

        return redirect()->route('rpl.payment', $application)->with('message', 'Pembayaran pendaftaran diperbarui.');
    }
}
