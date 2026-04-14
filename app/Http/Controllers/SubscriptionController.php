<?php

namespace App\Http\Controllers;

use App\Models\Plan;
use App\Models\Subscription;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SubscriptionController extends Controller
{
    public function dashboard()
    {
        $user = Auth::user();
        $subscription = $user?->subscriptions()->with('plan')->latest()->first();

        return view('dashboard', [
            'user'         => $user,
            'subscription' => $subscription,
        ]);
    }

    public function index()
    {
        $plans          = Plan::where('is_active', true)->orderBy('sort_order')->get();
        $billingPeriods = Plan::BILLING_PERIODS;
        // Période active sélectionnée dans l'onglet (par défaut mensuel)
        $selectedPeriod = request('period', 'monthly');

        return view('subscriptions.index', compact('plans', 'billingPeriods', 'selectedPeriod'));
    }

    public function subscribe(Request $request)
    {
        $periods = array_keys(Plan::BILLING_PERIODS);

        $request->validate([
            'plan_id'        => ['required', 'exists:plans,id'],
            'billing_period' => ['required', 'in:' . implode(',', $periods)],
        ]);

        $plan   = Plan::findOrFail($request->plan_id);
        $user   = Auth::user();
        $period = $request->billing_period;
        $months = Plan::monthsFor($period);
        $amount = $plan->priceFor($period);

        // Annuler l'abonnement actif précédent
        $user->subscriptions()
            ->whereIn('status', [Subscription::STATUS_ACTIVE, Subscription::STATUS_TRIALING])
            ->update(['status' => Subscription::STATUS_CANCELLED, 'cancelled_at' => now()]);

        Subscription::create([
            'user_id'        => $user->id,
            'plan_id'        => $plan->id,
            'status'         => Subscription::STATUS_ACTIVE,
            'billing_period' => $period,
            'amount_paid'    => $amount,
            'starts_at'      => now(),
            'ends_at'        => now()->addMonths($months),
            'renews_at'      => now()->addMonths($months),
        ]);

        $label = Plan::BILLING_PERIODS[$period];
        return redirect()->route('dashboard')
            ->with('status', "Abonnement {$plan->name} ({$label}) activé avec succès.");
    }
}
