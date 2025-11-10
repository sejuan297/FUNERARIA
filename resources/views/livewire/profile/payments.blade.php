<div class="max-w-5xl mx-auto p-6">
    <h1 class="text-2xl font-semibold mb-4">Afiliación y Pagos</h1>

    <div class="mb-6">
        <h2 class="text-xl font-semibold mb-3">Planes de previsión exequial</h2>
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div class="bg-white shadow rounded p-4 flex flex-col">
                <div class="text-center font-semibold text-orange-600 mb-2">Plan Familiar</div>
                <div class="flex-1">
                    <img src="https://via.placeholder.com/320x180?text=Familiar" class="w-full rounded mb-3" alt="Plan Familiar">
                    <div class="text-sm text-gray-600">{{ $personsCount }} Afiliados</div>
                </div>
                <button class="mt-3 bg-blue-600 text-white px-4 py-2 rounded" wire:click="selectPlan('basico', 30000)">Ver Plan</button>
            </div>
            <div class="bg-white shadow rounded p-4 flex flex-col">
                <div class="text-center font-semibold text-orange-600 mb-2">Plan Un Solo Pago</div>
                <div class="flex-1">
                    <img src="https://via.placeholder.com/320x180?text=Un+Solo+Pago" class="w-full rounded mb-3" alt="Plan Un Solo Pago">
                    <div class="text-sm text-gray-600">1 Afiliado</div>
                </div>
                <button class="mt-3 bg-blue-600 text-white px-4 py-2 rounded" wire:click="selectPlan('estandar', 0)">Ver Plan</button>
            </div>
            <div class="bg-white shadow rounded p-4 flex flex-col">
                <div class="text-center font-semibold text-orange-600 mb-2">Plan Empresarial</div>
                <div class="flex-1">
                    <img src="https://via.placeholder.com/320x180?text=Empresarial" class="w-full rounded mb-3" alt="Plan Empresarial">
                    <div class="text-sm text-gray-600">Ver Plan</div>
                </div>
                <button class="mt-3 bg-blue-600 text-white px-4 py-2 rounded" wire:click="selectPlan('premium', 50000)">Ver Plan</button>
            </div>
            <div class="bg-white shadow rounded p-4 flex flex-col">
                <div class="text-center font-semibold text-orange-600 mb-2">Plan Mascota</div>
                <div class="flex-1">
                    <img src="https://via.placeholder.com/320x180?text=Mascota" class="w-full rounded mb-3" alt="Plan Mascota">
                    <div class="text-sm text-gray-600">{{ $petsCount }} Afiliados</div>
                </div>
                <button class="mt-3 bg-blue-600 text-white px-4 py-2 rounded" wire:click="selectPlan('estandar', 15000)">Ver Plan</button>
            </div>
        </div>
    </div>

    <div class="bg-white shadow rounded p-4 mb-6">
        <h2 class="font-semibold mb-3">Membresía</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label class="block text-sm">Plan</label>
                <select wire:model="plan" class="border rounded px-3 py-2 w-full">
                    <option value="basico">Básico</option>
                    <option value="estandar">Estándar</option>
                    <option value="premium">Premium</option>
                </select>
            </div>
            <div>
                <label class="block text-sm">Cuota mensual</label>
                <input type="number" step="0.01" wire:model="monthly_fee" class="border rounded px-3 py-2 w-full">
            </div>
            <div class="flex items-end">
                <button wire:click="updateMembership" class="bg-blue-600 text-white px-4 py-2 rounded">Guardar</button>
            </div>
        </div>
        <div class="mt-4 border-t pt-4">
            <h3 class="font-semibold mb-2">Estado: <span class="px-2 py-1 rounded text-white {{ $active ? 'bg-green-600' : 'bg-gray-500' }}">{{ $active ? 'Activo' : 'Inactivo' }}</span></h3>
            <div class="flex gap-2 items-center">
                <input type="text" wire:model="cancel_reason" placeholder="Motivo de cancelación" class="border rounded px-3 py-2 w-full">
                <button wire:click="cancelMembership" class="bg-red-600 text-white px-4 py-2 rounded" @disabled(!$active)>Cancelar afiliación</button>
            </div>
        </div>
    </div>

    <div class="bg-white shadow rounded p-4 mb-6">
        <div class="flex items-center justify-between mb-3 gap-2">
            <h2 class="font-semibold">Historial de pagos</h2>
            <div class="flex items-center gap-2">
                @if($lastPaymentId)
                    <a href="{{ route('pdf.payment', $lastPaymentId) }}" target="_blank" class="bg-emerald-600 text-white px-4 py-2 rounded">Descargar recibo último pago</a>
                @endif
                <button wire:click="createManualPayment" class="bg-green-600 text-white px-4 py-2 rounded">Registrar pago manual</button>
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full">
                <thead>
                    <tr class="bg-gray-50 text-left text-sm">
                        <th class="p-3">Fecha</th>
                        <th class="p-3">Referencia</th>
                        <th class="p-3">Monto</th>
                        <th class="p-3">Método</th>
                        <th class="p-3">Estado</th>
                        <th class="p-3">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($payments as $p)
                    <tr class="border-t">
                        <td class="p-3">{{ $p->paid_at->format('Y-m-d') }}</td>
                        <td class="p-3">{{ $p->reference }}</td>
                        <td class="p-3">$ {{ number_format($p->amount, 2) }}</td>
                        <td class="p-3">{{ ucfirst($p->method) }}</td>
                        <td class="p-3">{{ ucfirst($p->status) }}</td>
                        <td class="p-3">
                            <a href="{{ route('pdf.payment', $p->id) }}" target="_blank" class="px-3 py-1 bg-emerald-600 text-white rounded">PDF</a>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="p-4 text-center text-gray-500">Sin pagos</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-3">{{ $payments->links() }}</div>
    </div>

    @if($showReceiptModal)
        <div style="position:fixed;inset:0;background:rgba(0,0,0,.5);display:flex;align-items:center;justify-content:center;z-index:9999;">
            <div style="background:#fff;border-radius:8px;max-width:480px;width:90%;padding:20px;box-shadow:0 10px 25px rgba(0,0,0,.2);">
                <div style="font-size:18px;font-weight:600;margin-bottom:8px;">Pago registrado</div>
                <div style="color:#4b5563;margin-bottom:16px;">¿Deseas descargar el recibo ahora?</div>
                <div style="display:flex;gap:8px;justify-content:flex-end;">
                    <a href="{{ $lastPaymentId ? route('pdf.payment', $lastPaymentId) : '#' }}" target="_blank" style="background:#059669;color:#fff;padding:8px 12px;border-radius:6px;text-decoration:none;">Descargar</a>
                    <button wire:click="$set('showReceiptModal', false)" style="background:#6b7280;color:#fff;padding:8px 12px;border-radius:6px;">Cerrar</button>
                </div>
            </div>
        </div>
    @endif
</div>
