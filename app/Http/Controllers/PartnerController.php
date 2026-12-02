<?php

namespace App\Http\Controllers;

use App\Models\Partner;
use Illuminate\Http\Request;

class PartnerController extends Controller
{
    private const GOAL = 1500000;

    public function index()
    {
        $raised = (int)Partner::confirmed()->sum('amount');
        $remaining = max(0, self::GOAL - $raised);

        return view('partner', [
            'goal' => self::GOAL,
            'raised' => $raised,
            'percent' => min(100, (int)floor($raised / self::GOAL * 100)),
            'partnerCount' => Partner::confirmed()->count(),
            'goalShort' => $this->short(self::GOAL),
            'raisedShort' => $this->short($raised),
            'remaining' => $remaining,
            'remainingShort' => $this->short($remaining),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'amount' => ['required', 'integer', 'min:1', 'max:10000000'],
            'company' => ['required', 'string', 'max:255'],
            'industry' => ['required', 'string', 'max:255'],
            'tagline' => ['nullable', 'string', 'max:80'],
            'contact_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'consent' => ['accepted'],
        ]);

        // Saved without confirmed_at: it only counts once the team confirms the donation.
        Partner::create([
            ...collect($validated)->except('consent')->all(),
            'consented_at' => now(),
        ]);

        return redirect()->to(route('partner.index') . '#pledge')
            ->with('status', 'Thanks for your pledge! We will contact you to confirm.');
    }

    // 1000000 -> "$1M", 100000 -> "$100K"
    private function short(int $amount): string
    {
        foreach ([1000000 => 'M', 1000 => 'K'] as $size => $suffix) {
            if ($amount >= $size) {
                return '$' . rtrim(rtrim(number_format($amount / $size, 1), '0'), '.') . $suffix;
            }
        }

        return '$' . number_format($amount);
    }
}
