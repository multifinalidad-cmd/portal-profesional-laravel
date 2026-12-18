<x-mail::message>
# Nueva solicitud de cotización

Recibida el {{ $quote->created_at->timezone('America/Bogota')->format('d/m/Y H:i') }}.

<ul>
    <li><strong>Nombre:</strong> {{ $quote->name }}</li>
    <li><strong>Correo:</strong> {{ $quote->email }}</li>
    <li><strong>Teléfono:</strong> {{ $quote->phone ?: 'No indicado' }}</li>
    <li><strong>Empresa:</strong> {{ $quote->company ?: 'No indicada' }}</li>
    <li><strong>Tipo de proyecto:</strong> {{ $quote->project_type->label() }}</li>
    <li><strong>Presupuesto:</strong> {{ $quote->budget ?: 'No indicado' }}</li>
</ul>

**Descripción:**

<p style="white-space: pre-line;">{{ $quote->message }}</p>

<x-mail::button :url="$panelUrl">
    Ver en el panel
</x-mail::button>

Este aviso contiene datos personales. No reenvíes este correo.
</x-mail::message>
