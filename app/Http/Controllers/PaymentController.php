<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\User;
use App\Support\AuthActor;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PaymentController extends Controller
{
    public function create(): View|RedirectResponse
    {
        $this->authorize('create', Payment::class);
        /** @var User $user */
        $user = AuthActor::user();

        if ($user->status) {
            return redirect()
                ->route('dashboard')
                ->with('success', 'Članarina je već aktivna.');
        }

        return view('payments.create', compact('user'));
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorize('create', Payment::class);

        /** @var User $user */
        $user = AuthActor::user();

        if ($user->status) {
            return redirect()
                ->route('dashboard')
                ->with('success', 'Članarina je već aktivna.');
        }

        $data = $request->validate([
            'count' => ['required', 'integer', 'min:1'],
        ]);

        DB::transaction(function () use ($user, $data) {
            Payment::create([
                'count' => $data['count'],
                'user_id' => $user->id,
                'payment_at' => now(),
            ]);

            $user->update(['status' => 1]);
        });

        return redirect()
            ->route('dashboard')
            ->with('success', 'Uplata je evidentirana. Članarina je aktivna.');
    }
}
