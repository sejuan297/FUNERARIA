<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ficha del Fallecido</title>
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
        .row{ width:100%; }
        .col-8{ width:66%; display:inline-block; vertical-align:top; }
        .col-4{ width:32%; display:inline-block; vertical-align:top; text-align:right; }
        .avatar{ width:84px; height:84px; object-fit:cover; border-radius:6px; border:1px solid #e5e7eb; }
        .kv{ margin:0; }
        .kv dt{ font-weight:600; display:inline; }
        .kv dd{ display:inline; margin:0 0 4px 6px; }
    </style>
</head>
<body>
    <h1>Ficha del Fallecido</h1>
    <p class="muted">Generado: {{ now()->format('Y-m-d H:i') }}</p>

    <div class="box">
        <div class="row">
            <div class="col-8">
                <dl class="kv">
                    <dt>Nombre:</dt>
                    <dd>{{ $deceased->full_name }}</dd><br>
                    <dt>Nacimiento:</dt>
                    <dd>{{ $deceased->birth_date ?? '—' }}</dd><br>
                    <dt>Fallecimiento:</dt>
                    <dd>{{ $deceased->death_date ?? '—' }}</dd>
                </dl>
            </div>
            <div class="col-4">
                @if($deceased->photo_path)
                    <img class="avatar" src="{{ public_path('storage/'. $deceased->photo_path) }}" alt="foto">
                @endif
            </div>
        </div>
    </div>

    <div class="box">
        <h2>Cliente</h2>
        <div><strong>Nombre:</strong> {{ optional($deceased->client)->name ?? 'N/D' }}</div>
        <div><strong>Contacto:</strong> {{ optional($deceased->client)->phone ?? 'N/D' }} | {{ optional($deceased->client)->email ?? 'N/D' }}</div>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width:20%">Tipo de servicio</th>
                <th style="width:20%">Estado</th>
                <th style="width:30%">Lugar de ceremonia</th>
                <th style="width:30%">Fecha/Hora</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>{{ $deceased->service_type ?? '—' }}</td>
                <td>{{ $deceased->service_status ?? '—' }}</td>
                <td>{{ $deceased->ceremony_place ?? '—' }}</td>
                <td>{{ $deceased->ceremony_datetime ?? '—' }}</td>
            </tr>
        </tbody>
    </table>

    @if($deceased->biography)
        <div class="box">
            <h2>Biografía</h2>
            <div>{{ $deceased->biography }}</div>
        </div>
    @endif
</body>
</html>
