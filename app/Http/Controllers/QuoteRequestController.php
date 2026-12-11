<?php

namespace App\Http\Controllers;

use App\Models\QuoteRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class QuoteRequestController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'company' => ['nullable', 'string', 'max:180'],
            'email' => ['required', 'email:rfc', 'max:190'],
            'phone' => ['nullable', 'string', 'max:40'],
            'product_interest' => ['nullable', 'string', 'max:150'],
            'application' => ['nullable', 'string', 'max:2000'],
        ]);

        QuoteRequest::create([
            ...$validated,
            'status' => 'pendiente',
        ]);

        return back()->with('quote_sent', 'Gracias. Te contactamos en menos de un día hábil.');
    }
}
