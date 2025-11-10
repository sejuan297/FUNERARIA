<div class="p-4">
    <h1 class="text-xl font-semibold mb-4">Servicios Operativos (Admin)</h1>

    <div class="border rounded p-4 bg-white shadow-sm mb-4">
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <div>
                <label class="block text-sm mb-1">Contrato</label>
                <select wire:model="contract_id" class="border rounded px-3 py-2 w-full">
                    <option value="">-- Seleccione --</option>
                    @foreach($contracts as $c)
                        <option value="{{ $c->id }}">#{{ $c->id }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm mb-1">Tipo</label>
                <input type="text" wire:model="type" class="border rounded px-3 py-2 w-full" placeholder="traslado | sala | flores | ...">
            </div>
            <div class="sm:col-span-2">
                <label class="block text-sm mb-1">Detalles</label>
                <textarea wire:model="details" class="border rounded px-3 py-2 w-full" rows="3"></textarea>
            </div>
            <div>
                <label class="block text-sm mb-1">Programado para</label>
                <input type="datetime-local" wire:model="scheduled_at" class="border rounded px-3 py-2 w-full">
            </div>
            <div>
                <label class="block text-sm mb-1">Estado</label>
                <select wire:model="status" class="border rounded px-3 py-2 w-full">
                    <option value="pendiente">pendiente</option>
                    <option value="en_proceso">en_proceso</option>
                    <option value="finalizado">finalizado</option>
                </select>
            </div>
        </div>
        <div class="mt-3 flex gap-2">
            <button wire:click="save" style="background:#10b981;color:#fff" class="px-3 py-2 rounded">Guardar</button>
            <button wire:click="create" style="background:#6b7280;color:#fff" class="px-3 py-2 rounded">Nuevo</button>
        </div>
    </div>

    <div class="mb-3">
        <input type="text" wire:model.live="search" placeholder="Buscar por tipo o estado..." class="border rounded px-3 py-2 w-full max-w-md">
    </div>

    <div class="overflow-x-auto bg-white border rounded">
        <table class="min-w-full text-sm">
            <thead>
                <tr class="bg-gray-50">
                    <th class="text-left px-3 py-2">ID</th>
                    <th class="text-left px-3 py-2">Contrato</th>
                    <th class="text-left px-3 py-2">Tipo</th>
                    <th class="text-left px-3 py-2">Programado</th>
                    <th class="text-left px-3 py-2">Estado</th>
                    <th class="text-left px-3 py-2">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($services as $s)
                    <tr class="border-t">
                        <td class="px-3 py-2">{{ $s->id }}</td>
                        <td class="px-3 py-2">#{{ $s->contract_id }}</td>
                        <td class="px-3 py-2">{{ $s->type }}</td>
                        <td class="px-3 py-2">{{ optional($s->scheduled_at)->format('Y-m-d H:i') }}</td>
                        <td class="px-3 py-2">{{ $s->status }}</td>
                        <td class="px-3 py-2 flex gap-2">
                            <button wire:click="edit({{ $s->id }})" style="background:#3b82f6;color:#fff" class="px-2 py-1 rounded">Editar</button>
                            <button wire:click="delete({{ $s->id }})" style="background:#ef4444;color:#fff" class="px-2 py-1 rounded">Eliminar</button>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-3 py-4 text-gray-500">Sin registros.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $services->links() }}</div>
</div>
