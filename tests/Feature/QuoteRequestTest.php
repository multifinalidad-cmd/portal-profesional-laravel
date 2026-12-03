<?php

namespace Tests\Feature;

use App\Enums\ProjectType;
use App\Enums\QuoteStatus;
use App\Filament\Resources\QuoteRequests\Pages\EditQuoteRequest;
use App\Models\QuoteRequest;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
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
