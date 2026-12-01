<?php

namespace App\Http\Controllers;

use App\Models\RplApplication;
use App\Models\RplSchedule;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class RplOperationsController extends Controller
{
    public function home()
    {
        $year = Carbon::now('Asia/Jakarta')->year;
        $annual = [];
        for ($current = $year - 4; $current <= $year; $current++) {
            $start = Carbon::create($current, 1, 1, 0, 0, 0, 'Asia/Jakarta')->setTimezone(config('app.timezone'));
            $end = $start->copy()->addYear();
            $annual[$current] = RplApplication::where('submitted_at', '>=', $start)
                ->where('submitted_at', '<', $end)->count();
        }

        return view('rpl.home', ['calendar' => RplSchedule::calendar(), 'annual' => $annual]);
    }

    public function schedule(Request $request)
    {
        abort_unless(in_array($request->user()->role, ['Admin', 'Panitia'], true), 403);

        return view('rpl.schedule', ['calendar' => RplSchedule::calendar()]);
    }

    public function saveSchedule(Request $request, string $stage)
    {
        abort_unless(in_array($request->user()->role, ['Admin', 'Panitia'], true), 403);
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
