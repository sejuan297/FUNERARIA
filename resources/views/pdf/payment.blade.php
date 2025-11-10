<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Recibo de Pago #{{ $payment->id }}</title>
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
    <h1>Recibo de Pago</h1>
    <p class="muted">Referencia: {{ $payment->reference }} | Fecha: {{ optional($payment->paid_at)->format('Y-m-d') }}</p>

    <div class="box">
        <h2>Usuario</h2>
        <div><strong>Nombre:</strong> {{ optional($payment->user)->name }}</div>
        <div><strong>Email:</strong> {{ optional($payment->user)->email }}</div>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width:25%">Monto</th>
                <th style="width:25%">Método</th>
                <th style="width:25%">Estado</th>
                <th style="width:25%">Membresía</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>$ {{ number_format($payment->amount, 2) }}</td>
                <td>{{ ucfirst($payment->method) }}</td>
                <td>{{ ucfirst($payment->status) }}</td>
                <td>{{ optional($payment->membership)->plan ?? '—' }}</td>
            </tr>
        </tbody>
    </table>

    <p class="muted" style="margin-top:12px;">Este comprobante es generado electrónicamente por el sistema.</p>
</body>
</html>
