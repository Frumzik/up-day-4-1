<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class CabinetController extends Controller
{
    public function __invoke(Request $request): View
    {
        $applications = $request->user()
            ->applications()
            ->with('course')
            ->latest()
            ->get();

        return view('cabinet.index', compact('applications'));
    }
}
