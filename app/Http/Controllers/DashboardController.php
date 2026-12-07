<?php

namespace App\Http\Controllers;

use App\Models\Administrator;
use App\Models\Coach;
use App\Models\Payment;
use App\Models\TrainingProgram;
use App\Models\User;
use App\Support\AuthActor;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $role = AuthActor::role();
        $actor = AuthActor::user();

        $programs = TrainingProgram::latest('id')->take(6)->get();

        if ($role === 'coach') {
            $memberQuery = User::where('coach_id', $actor->id);

            $stats = [
                'users' => (clone $memberQuery)->count(),
                'active_users' => (clone $memberQuery)->where('status', 1)->count(),
                'coaches' => 1,
                'programs' => TrainingProgram::count(),
                'admins' => 0,
                'payments' => 0,
            ];

            $recentUsers = User::with('coach')
                ->where('coach_id', $actor->id)
                ->latest()
                ->take(5)
                ->get();
        } elseif ($role === 'user') {
            $stats = [
                'users' => 1,
                'active_users' => (int) ($actor->status ?? 0),
                'coaches' => $actor->coach_id ? 1 : 0,
                'programs' => $actor->training_programs()->count(),
                'admins' => 0,
                'payments' => Payment::where('user_id', $actor->id)->count(),
            ];

            $recentUsers = Collection::make();
        } else {
            $stats = [
                'users' => User::count(),
                'active_users' => User::where('status', 1)->count(),
                'coaches' => Coach::count(),
                'programs' => TrainingProgram::count(),
                'admins' => Administrator::where('status', 1)->count(),
                'payments' => Payment::count(),
            ];

            $recentUsers = User::with('coach')->latest()->take(5)->get();
        }

        return view('dashboard.index', compact('role', 'actor', 'stats', 'recentUsers', 'programs'));
    }
}
