<?php

namespace Tests\Feature;

use App\Enums\ProjectType;
use App\Enums\QuoteStatus;
use App\Filament\Resources\QuoteRequests\Pages\EditQuoteRequest;
use App\Mail\QuoteRequestReceived;
use App\Models\QuoteRequest;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Livewire\Livewire;
use RuntimeException;
use Tests\TestCase;

class QuoteRequestTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    private function payload(array $overrides = []): array
    {
        return array_merge([
            'name' => 'Ana Pérez',
            'email' => 'ana@example.com',
            'phone' => '+57 300 123 4567',
            'company' => 'Estudio Ana',
            'project_type' => ProjectType::Website->value,
            'budget' => 'Por definir',
            'message' => 'Necesito un sitio web para presentar mis servicios y recibir solicitudes.',
            'privacy' => '1',
        ], $overrides);
    }

    public function test_quote_page_shows_the_form(): void
    {
        $this->get(route('quote'))
            ->assertOk()
            ->assertSee('action="'.route('quote.store').'"', false)
            ->assertSee('name="project_type"', false)
            ->assertSee('name="privacy"', false);
    }

    public function test_legacy_contact_route_redirects_to_the_quote_form(): void
    {
        $this->get('/contacto')->assertRedirect(route('quote'));
    }

    public function test_quote_request_is_stored_with_its_consent(): void
    {
        $this->post(route('quote.store'), $this->payload())
            ->assertRedirect(route('quote').'#formulario')
            ->assertSessionHas('status');

        $quote = QuoteRequest::query()->firstOrFail();

        $this->assertSame('Ana Pérez', $quote->name);
        $this->assertSame('ana@example.com', $quote->email);
        $this->assertSame(ProjectType::Website, $quote->project_type);
        $this->assertSame(QuoteStatus::Pending, $quote->status);
        $this->assertNotNull($quote->privacy_accepted_at);
    }

    public function test_quote_request_sends_a_notification_when_a_recipient_is_configured(): void
    {
        Mail::fake();
        config(['quotes.notification_email' => 'equipo@example.com']);

        $this->post(route('quote.store'), $this->payload())
            ->assertRedirect(route('quote').'#formulario')
            ->assertSessionHas('status');

        $quote = QuoteRequest::query()->firstOrFail();

        Mail::assertSent(QuoteRequestReceived::class, function (QuoteRequestReceived $mail) use ($quote): bool {
            return $mail->hasTo('equipo@example.com')
                && $mail->quote->is($quote);
        });
    }

    public function test_quote_notification_contains_the_request_data(): void
    {
        $quote = QuoteRequest::query()->create([
            'name' => 'Ana Pérez',
            'email' => 'ana@example.com',
            'phone' => '+57 300 123 4567',
            'company' => 'Estudio Ana',
            'project_type' => ProjectType::Website,
            'budget' => 'Por definir',
            'message' => 'Necesito un sitio web para presentar mis servicios.',
            'status' => QuoteStatus::Pending,
            'privacy_accepted_at' => now(),
        ]);

        $mail = new QuoteRequestReceived($quote);

        $mail->assertSeeInHtml('Ana Pérez');
        $mail->assertSeeInHtml('ana@example.com');
        $mail->assertSeeInHtml('Sitio web');
        $mail->assertSeeInHtml('Necesito un sitio web para presentar mis servicios.');
        $mail->assertSeeInHtml(route('filament.admin.resources.quote-requests.edit', ['record' => $quote]));
    }

    public function test_quote_request_is_stored_even_if_the_notification_fails(): void
    {
        config(['quotes.notification_email' => 'equipo@example.com']);

        Mail::shouldReceive('to')->once()->andReturnSelf();
        Mail::shouldReceive('send')->once()->andThrow(new RuntimeException('SMTP no disponible'));

        $this->post(route('quote.store'), $this->payload())
            ->assertRedirect(route('quote').'#formulario')
            ->assertSessionHas('status');

        $this->assertDatabaseCount('quote_requests', 1);
    }

    public function test_quote_request_does_not_send_a_notification_without_a_recipient(): void
    {
        Mail::fake();
        config(['quotes.notification_email' => '']);

        $this->post(route('quote.store'), $this->payload())
            ->assertRedirect(route('quote').'#formulario');

        Mail::assertNothingSent();
    }

    public function test_quote_request_requires_valid_data(): void
    {
        $this->post(route('quote.store'), [])
            ->assertSessionHasErrors(['name', 'email', 'project_type', 'message', 'privacy']);

        $this->assertDatabaseCount('quote_requests', 0);
    }

    public function test_honeypot_submissions_are_ignored(): void
    {
        $this->post(route('quote.store'), $this->payload(['website' => 'https://spam.example']))
            ->assertRedirect(route('quote').'#formulario');

        $this->assertDatabaseCount('quote_requests', 0);
    }

    public function test_editor_can_review_and_update_a_quote_request(): void
    {
        $editor = User::factory()->create();

        $quote = QuoteRequest::query()->create([
            'name' => 'Ana Pérez',
            'email' => 'ana@example.com',
            'phone' => '+57 300 123 4567',
            'company' => 'Estudio Ana',
            'project_type' => ProjectType::Website,
            'budget' => 'Por definir',
            'message' => 'Necesito un sitio web para presentar mis servicios y recibir solicitudes.',
            'status' => QuoteStatus::Pending,
            'privacy_accepted_at' => now(),
        ]);

        $this->actingAs($editor)
            ->get('/admin/quote-requests')
            ->assertOk()
            ->assertSee('Ana Pérez');

        $this->actingAs($editor)
            ->get('/admin/quote-requests/'.$quote->getKey().'/edit')
            ->assertOk()
            ->assertSee('Necesito un sitio web para presentar mis servicios');

        Livewire::actingAs($editor)
            ->test(EditQuoteRequest::class, ['record' => $quote->getKey()])
            ->fillForm([
                'status' => QuoteStatus::Contacted->value,
                'internal_notes' => 'Llamada agendada para el viernes.',
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $quote->refresh();

        $this->assertSame(QuoteStatus::Contacted, $quote->status);
        $this->assertSame('Llamada agendada para el viernes.', $quote->internal_notes);
    }
}
