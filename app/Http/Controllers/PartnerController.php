<?php

namespace App\Http\Controllers;

use App\Models\Partner;
use Illuminate\Http\Request;

class PartnerController extends Controller
{
    public function index()
    {
        return view('partner', [
            'goal' => 1500000,
            'raised' => Partner::whereNotNull('confirmed_at')->sum('amount'),
            'partnerCount' => Partner::whereNotNull('confirmed_at')->count(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'amount' => ['required', 'integer', 'min:1'],
            'company' => ['required', 'string', 'max:255'],
            'industry' => ['required', 'string', 'max:255'],
            'tagline' => ['nullable', 'string', 'max:80'],
            'contact_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'consent' => ['accepted'],
        ]);

        // Saved without confirmed_at: it only counts once the team confirms the donation.
        Partner::create($validated);

        return redirect('/partners#pledge')
            ->with('status', 'Thanks for your pledge! We will contact you to confirm.');
    }
}
