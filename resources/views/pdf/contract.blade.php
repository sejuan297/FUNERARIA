<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Contrato #{{ $contract->id }}</title>
    <style>
        @page { margin: 28px; }
        body{ font-family: 'DejaVu Sans', sans-serif; font-size:12px; color:#111; line-height:1.4; }
        h1{ font-size:18px; margin:0 0 10px 0; }
        h2{ font-size:14px; margin:0 0 8px 0; }
        .muted{ color:#666; }
        .box{ border:1px solid #ddd; padding:10px; margin-bottom:12px; border-radius:4px; }
        table{ width:100%; border-collapse: collapse; table-layout: fixed; }
        th, td{ border:1px solid #e5e7eb; padding:8px; text-align:left; vertical-align:top; }
        th{ background:#f9fafb; font-weight:600; }
    </style>
</head>
<body>
    <h1>Contrato #{{ $contract->id }}</h1>
    <p class="muted">Fecha: {{ optional($contract->created_at)->format('Y-m-d') }}</p>

    <div class="box">
        <h2>Cliente</h2>
        <div><strong>Nombre:</strong> {{ $contract->client->name ?? 'N/D' }}</div>
        <div><strong>Email:</strong> {{ $contract->client->email ?? 'N/D' }}</div>
        <div><strong>Teléfono:</strong> {{ $contract->client->phone ?? 'N/D' }}</div>
    </div>

    <div class="box">
        <h2>Fallecido</h2>
        <div>{{ $contract->deceased->full_name ?? 'No asociado' }}</div>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width:20%">Plan</th>
                <th style="width:20%">Tipo Servicio</th>
                <th style="width:20%">Costo base</th>
                <th style="width:20%">Adicional</th>
                <th style="width:20%">Estado</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>{{ $contract->plan ?? '—' }}</td>
                <td>{{ $contract->service_type ?? '—' }}</td>
                <td>S/ {{ number_format($contract->base_cost, 2) }}</td>
                <td>S/ {{ number_format($contract->additional_cost, 2) }}</td>
                <td>{{ $contract->status }}</td>
            </tr>
        </tbody>
    </table>

    <p class="muted" style="margin-top:12px;">Firmado: {{ optional($contract->signed_at)->format('Y-m-d') ?? 'Pendiente' }}</p>
</body>
</html>
