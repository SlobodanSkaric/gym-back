<?php

namespace App\Http\Controllers;

use App\Models\Coach;
use App\Models\TrainingProgram;
use App\Models\User;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $stats = [
            'members' => User::where('status', 1)->count(),
            'coaches' => Coach::count(),
            'programs' => TrainingProgram::count(),
        ];

        $programs = TrainingProgram::take(3)->get();

        return view('home', compact('stats', 'programs'));
    }
}
