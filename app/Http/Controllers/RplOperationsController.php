<?php

namespace App\Http\Controllers;

use App\Models\RplSchedule;
use App\Models\User;
use Illuminate\Http\Request;

class RplOperationsController extends Controller
{
    public function calendar()
    {
        return view('rpl.calendar', ['calendar' => RplSchedule::calendar()]);
    }

    public function schedule(Request $request)
    {
        abort_unless(in_array($request->user()->role, ['Admin', 'Panitia', User::ROLE_SUPER_ADMIN], true), 403);

        return view('rpl.schedule', ['calendar' => RplSchedule::calendar()]);
    }

    public function saveSchedule(Request $request, string $stage)
    {
        abort_unless(in_array($request->user()->role, ['Admin', 'Panitia', User::ROLE_SUPER_ADMIN], true), 403);
        abort_unless(isset(RplSchedule::STAGES[$stage]), 404);
        $data = $request->validate([
            'opens_on' => 'required|date_format:Y-m-d',
            'closes_on' => 'required|date_format:Y-m-d|after_or_equal:opens_on',
            'note' => 'nullable|string|max:1500',
        ]);
        RplSchedule::upsert([array_merge($data, ['stage' => $stage])], ['stage'], ['opens_on', 'closes_on', 'note']);

        return redirect()->route('rpl.schedule')->with('message', 'Jadwal RPL diperbarui.');
    }
}
