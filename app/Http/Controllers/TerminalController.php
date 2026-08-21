<?php

namespace App\Http\Controllers;

use App\Models\Device;
use Illuminate\View\View;

class TerminalController extends Controller
{
    public function index(): View
    {
        return view('terminal', [
            'device' => Device::where('active', true)->orderBy('id')->first(),
        ]);
    }
}
