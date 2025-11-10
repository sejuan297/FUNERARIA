<div class="max-w-7xl mx-auto p-6">
    <h1 class="text-2xl font-semibold mb-4">Contratos</h1>

    <div class="bg-white shadow rounded p-4 mb-6">
        <div class="flex items-center justify-between gap-4 mb-4">
            <input type="text" wire:model.debounce.500ms="search" placeholder="Buscar por cliente o fallecido" class="border rounded px-3 py-2 w-full">
            <button wire:click="create" class="bg-blue-600 text-white px-4 py-2 rounded">Nuevo</button>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label class="block text-sm">Cliente</label>
                <select wire:model="client_id" class="border rounded px-3 py-2 w-full">
                    <option value="">-- Seleccione --</option>
                    @foreach($clients as $c)
                        <option value="{{ $c->id }}">{{ $c->name }}</option>
                    @endforeach
                </select>
                @error('client_id')<p class="text-red-600 text-sm">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-sm">Fallecido (opcional)</label>
                <select wire:model="deceased_id" class="border rounded px-3 py-2 w-full">
                    <option value="">-- Ninguno --</option>
                    @foreach($deceaseds as $d)
                        <option value="{{ $d->id }}">{{ $d->full_name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm">Plan</label>
                <input type="text" wire:model="plan" class="border rounded px-3 py-2 w-full">
            </div>
            <div>
                <label class="block text-sm">Tipo de servicio</label>
                <select wire:model="service_type" class="border rounded px-3 py-2 w-full">
                    <option value="">-- Seleccione --</option>
                    <option value="entierro">Entierro</option>
                    <option value="cremacion">Cremación</option>
                </select>
            </div>
            <div>
                <label class="block text-sm">Costo base</label>
                <input type="number" step="0.01" wire:model="base_cost" class="border rounded px-3 py-2 w-full">
            </div>
            <div>
                <label class="block text-sm">Costo adicional</label>
                <input type="number" step="0.01" wire:model="additional_cost" class="border rounded px-3 py-2 w-full">
            </div>
            <div>
                <label class="block text-sm">Estado</label>
                <select wire:model="status" class="border rounded px-3 py-2 w-full">
                    <option value="activo">Activo</option>
                    <option value="finalizado">Finalizado</option>
                    <option value="cancelado">Cancelado</option>
                </select>
            </div>
            <div>
                <label class="block text-sm">Fecha de firma</label>
                <input type="date" wire:model="signed_at" class="border rounded px-3 py-2 w-full">
            </div>
        </div>

        <div class="mt-4 flex gap-2">
            <button wire:click="save" class="bg-green-600 text-white px-4 py-2 rounded">Guardar</button>
            <button wire:click="create" class="bg-gray-200 px-4 py-2 rounded">Limpiar</button>
        </div>
    </div>

    <div class="bg-white shadow rounded overflow-x-auto">
        <table class="min-w-full">
            <thead>
                <tr class="bg-gray-50 text-left text-sm">
                    <th class="p-3">Cliente</th>
                    <th class="p-3">Fallecido</th>
                    <th class="p-3">Plan</th>
                    <th class="p-3">Tipo</th>
                    <th class="p-3">Estado</th>
                    <th class="p-3">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($contracts as $c)
                <tr class="border-t">
                    <td class="p-3">{{ optional($c->client)->name }}</td>
                    <td class="p-3">{{ optional($c->deceased)->full_name }}</td>
                    <td class="p-3">{{ $c->plan }}</td>
                    <td class="p-3">{{ $c->service_type }}</td>
                    <td class="p-3">{{ ucfirst($c->status) }}</td>
                    <td class="p-3 flex gap-2">
                        <button class="px-3 py-1 bg-blue-500 text-white rounded" wire:click="edit({{ $c->id }})">Editar</button>
                        <button class="px-3 py-1 bg-red-600 text-white rounded" wire:click="delete({{ $c->id }})" onclick="return confirm('¿Eliminar?')">Eliminar</button>
                        <a href="{{ route('pdf.contract', $c->id) }}" class="px-3 py-1 bg-emerald-600 text-white rounded" target="_blank">PDF</a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="p-4 text-center text-gray-500">Sin registros</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="p-3">{{ $contracts->links() }}</div>
    </div>
</div>
