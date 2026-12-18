<?php

namespace App\Http\Controllers;

use App\Enums\QuoteStatus;
use App\Http\Requests\StoreQuoteRequest;
use App\Mail\QuoteRequestReceived;
use App\Models\QuoteRequest;
use App\Support\SiteSettings;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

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

        $quote = QuoteRequest::query()->create([
            ...$request->safe()->except(['privacy', 'website']),
            'status' => QuoteStatus::Pending,
            'privacy_accepted_at' => now(),
        ]);

        $this->sendNotification($quote);

        return $this->success($success);
    }

    private function sendNotification(QuoteRequest $quote): void
    {
        $recipient = (string) config('quotes.notification_email');

        if ($recipient === '') {
            return;
        }

        try {
            Mail::to($recipient)->send(new QuoteRequestReceived($quote));
        } catch (Throwable $exception) {
            // La solicitud ya está guardada: un fallo de correo no debe
            // impedir que la persona reciba la confirmación.
            Log::error('No se pudo enviar la notificación de la solicitud de cotización.', [
                'quote_id' => $quote->getKey(),
                'exception' => $exception->getMessage(),
            ]);
        }
    }

    private function success(string $message): RedirectResponse
    {
        return redirect()
            ->to(route('quote').'#formulario')
            ->with('status', $message);
    }
}
