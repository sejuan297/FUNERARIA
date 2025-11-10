<div class="max-w-7xl mx-auto p-6">
    <h1 class="text-2xl font-semibold mb-4">Fallecidos</h1>

    <div class="bg-white shadow rounded p-4 mb-6">
        <div class="flex items-center justify-between gap-4 mb-4">
            <input type="text" wire:model.debounce.500ms="search" placeholder="Buscar por nombre" class="border rounded px-3 py-2 w-full">
            <button wire:click="create" class="bg-blue-600 text-white px-4 py-2 rounded">Nuevo</button>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm">Cliente (contratante)</label>
                <select wire:model="client_id" class="border rounded px-3 py-2 w-full">
                    <option value="">-- Opcional --</option>
                    @foreach($clients as $c)
                        <option value="{{ $c->id }}">{{ $c->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm">Nombre completo</label>
                <input type="text" wire:model="full_name" class="border rounded px-3 py-2 w-full">
                @error('full_name')<p class="text-red-600 text-sm">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-sm">Fecha de nacimiento</label>
                <input type="date" wire:model="birth_date" class="border rounded px-3 py-2 w-full">
            </div>
            <div>
                <label class="block text-sm">Fecha de fallecimiento</label>
                <input type="date" wire:model="death_date" class="border rounded px-3 py-2 w-full">
            </div>
            <div class="md:col-span-2">
                <label class="block text-sm">Biografía</label>
                <textarea wire:model="biography" rows="3" class="border rounded px-3 py-2 w-full"></textarea>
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
                <label class="block text-sm">Estado del servicio</label>
                <select wire:model="service_status" class="border rounded px-3 py-2 w-full">
                    <option value="planificacion">Planificación</option>
                    <option value="en_proceso">En proceso</option>
                    <option value="finalizado">Finalizado</option>
                </select>
            </div>
            <div>
                <label class="block text-sm">Lugar de ceremonia</label>
                <input type="text" wire:model="ceremony_place" class="border rounded px-3 py-2 w-full">
            </div>
            <div>
                <label class="block text-sm">Fecha y hora de ceremonia</label>
                <input type="datetime-local" wire:model="ceremony_datetime" class="border rounded px-3 py-2 w-full">
            </div>
            <div>
                <label class="block text-sm">Foto (opcional)</label>
                <input type="file" wire:model="photo" accept="image/*" class="block w-full">
                <div wire:loading wire:target="photo" class="text-sm text-gray-500">Subiendo...</div>
            </div>
        </div>

        <div class="mt-4 flex gap-2">
            <button wire:click="save" class="bg-green-600 text-white px-4 py-2 rounded">Guardar</button>
            <button wire:click="create" class="bg-gray-200 px-4 py-2 rounded">Limpiar</button>
        </div>
    </div>

    <div class="bg-white shadow rounded overflow-x-auto">
        <table class="min-w-full table-fixed">
            <thead>
                <tr class="bg-gray-50 text-left text-sm">
                    <th class="p-3 w-5/12">Nombre</th>
                    <th class="p-3 w-2/12">Cliente</th>
                    <th class="p-3 w-1/12">Tipo</th>
                    <th class="p-3 w-1/12">Estado</th>
                    <th class="p-3 w-2/12">Ceremonia</th>
                    <th class="p-3 w-1/12">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($deceased as $d)
                <tr class="border-t align-top">
                    <td class="p-3 align-top">
                        <div class="flex items-start gap-3">
                            @if($d->photo_path)
                                <img src="{{ Storage::url($d->photo_path) }}" class="rounded object-cover" style="width:64px;height:64px;object-fit:cover;" alt="foto">
                            @endif
                            <div class="min-w-0">
                                <div class="font-medium truncate">{{ $d->full_name }}</div>
                                @if($d->biography)
                                    <div class="text-xs text-gray-500 line-clamp-2">{{ $d->biography }}</div>
                                @endif
                            </div>
                        </div>
                    </td>
                    <td class="p-3 align-top whitespace-normal break-words">{{ optional($d->client)->name }}</td>
                    <td class="p-3 align-top whitespace-nowrap">{{ $d->service_type }}</td>
                    <td class="p-3 align-top whitespace-nowrap">{{ $d->service_status }}</td>
                    <td class="p-3 align-top whitespace-normal break-words">
                        <div>{{ $d->ceremony_place }}</div>
                        <div class="text-xs text-gray-500">{{ $d->ceremony_datetime }}</div>
                    </td>
                    <td class="p-3 align-top">
                        <div class="flex gap-2">
                        <button wire:click="edit({{ $d->id }})" class="px-3 py-1 bg-blue-500 text-white rounded">Editar</button>
                        <button wire:click="delete({{ $d->id }})" class="px-3 py-1 bg-red-600 text-white rounded" onclick="return confirm('¿Eliminar?')">Eliminar</button>
                        <a href="{{ route('pdf.deceased', $d->id) }}" target="_blank" class="px-3 py-1 bg-emerald-600 text-white rounded">PDF</a>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="p-4 text-center text-gray-500">Sin resultados</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="p-3">{{ $deceased->links() }}</div>
    </div>
</div>
