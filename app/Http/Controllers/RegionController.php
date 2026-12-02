<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class RegionController extends Controller
{
    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'country' => ['required', 'string', 'in:ID,SG,MY,JP,US'],
            'currency' => ['required', 'string', 'in:IDR,USD'],
        ]);

        session([
            'dj_country' => $validated['country'],
            'dj_currency' => $validated['currency'],
        ]);

        return back();
    }
}