<?php

namespace App\Http\Controllers;

use App\Enums\QuoteStatus;
use App\Http\Requests\StoreQuoteRequest;
use App\Models\QuoteRequest;
use App\Support\SiteSettings;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class QuoteController extends Controller
{
    public function create(): View
    {
        return view('quote');
    }

    public function store(StoreQuoteRequest $request): RedirectResponse
    {
        $success = (string) SiteSettings::get('quote_success');

        if (filled($request->input('website'))) {
            return $this->success($success);
        }

        QuoteRequest::query()->create([
            ...$request->safe()->except(['privacy', 'website']),
            'status' => QuoteStatus::Pending,
            'privacy_accepted_at' => now(),
        ]);

        return $this->success($success);
    }

    private function success(string $message): RedirectResponse
    {
        return redirect()
            ->to(route('quote').'#formulario')
            ->with('status', $message);
    }
}
