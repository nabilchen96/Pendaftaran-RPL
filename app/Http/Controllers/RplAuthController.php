<?php

namespace App\Http\Controllers;

use App\Models\RplApplication;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class RplAuthController extends Controller
{
    public const STAFF = ['Admin', 'Panitia', 'Asesor RPL', 'Komite RPL', 'Direktur', 'Keuangan'];

    public function form(Request $request)
    {
        return $request->user() ? redirect()->route('rpl.dashboard') : view('rpl.auth', [
            'registering' => $request->routeIs('rpl.register'),
            'registrationOpen' => RplApplication::registrationOpen(),
        ]);
    }

    public function register(Request $request)
    {
        abort_if($request->user(), 403);
        abort_unless(RplApplication::registrationOpen(), 403, 'Pendaftaran RPL sedang ditutup.');
        $data = $request->validate([
            'name' => 'required|string|max:150',
            'email' => 'required|email|max:254|unique:users,email',
            'password' => 'required|string|min:8|max:72|confirmed',
        ]);

        $user = DB::transaction(function () use ($data) {
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => Hash::make($data['password']),
                'role' => 'Pemohon RPL',
            ]);
            $application = new RplApplication();
            $application->user_id = $user->id;
            $application->save();
            return $user;
        });

        Auth::login($user);
        $request->session()->regenerate();
        return redirect()->route('rpl.dashboard');
    }

    public function login(Request $request)
    {
        abort_if($request->user(), 403);
        $credentials = $request->validate(['email' => 'required|email|max:254', 'password' => 'required|string|max:72']);
        if (!Auth::attempt($credentials) || !in_array(Auth::user()->role, array_merge(self::STAFF, ['Pemohon RPL']), true)) {
            Auth::logout();
            throw ValidationException::withMessages(['email' => 'Email atau kata sandi tidak sesuai untuk portal RPL.']);
        }

        $request->session()->regenerate();
        return redirect()->route('rpl.dashboard');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}
