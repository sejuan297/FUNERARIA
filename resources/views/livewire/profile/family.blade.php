<div class="max-w-5xl mx-auto p-6">
    <h1 class="text-2xl font-semibold mb-4">Grupo familiar y mascotas</h1>

    <div class="bg-white shadow rounded p-4 mb-6">
        <div class="flex items-center gap-3 mb-4">
            <input type="text" wire:model.debounce.300ms="search" placeholder="Buscar por nombre" class="border rounded px-3 py-2 w-full">
            <button wire:click="create" class="bg-blue-600 text-white px-4 py-2 rounded">Nuevo</button>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm">Tipo</label>
                <select wire:model="type" class="border rounded px-3 py-2 w-full">
                    <option value="persona">Persona</option>
                    <option value="mascota">Mascota</option>
                </select>
            </div>
            <div>
                <label class="block text-sm">Nombre</label>
                <input type="text" wire:model="name" class="border rounded px-3 py-2 w-full">
                @error('name')<p class="text-red-600 text-sm">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-sm">Parentesco</label>
                <input type="text" wire:model="relationship" class="border rounded px-3 py-2 w-full">
            </div>
            <div>
                <label class="block text-sm">Tipo de documento</label>
                <input type="text" wire:model="document_type" class="border rounded px-3 py-2 w-full">
            </div>
            <div>
                <label class="block text-sm">No. documento</label>
                <input type="text" wire:model="document_number" class="border rounded px-3 py-2 w-full">
            </div>
            <div>
                <label class="block text-sm">Fecha de nacimiento</label>
                <input type="date" wire:model="birth_date" class="border rounded px-3 py-2 w-full">
            </div>
            @if($type === 'mascota')
                <label class="block text-sm">Especie (Mascota)</label>
                <input type="text" wire:model="species" class="border rounded px-3 py-2 w-full">
            @endif
            @if($type === 'mascota')
                <label class="block text-sm">Raza (Mascota)</label>
                <input type="text" wire:model="breed" class="border rounded px-3 py-2 w-full">
            @endif
        </div>
        <div class="mt-4 flex gap-2">
            <button wire:click="save" class="bg-green-600 text-white px-4 py-2 rounded" style="border:1px solid #16a34a; background:#16a34a; color:#fff;">Agregar</button>
            <button wire:click="create" class="bg-gray-200 px-4 py-2 rounded" style="border:1px solid #e5e7eb; background:#e5e7eb;">Limpiar</button>
        </div>
    </div>

    <div class="bg-white shadow rounded overflow-x-auto">
        <table class="min-w-full">
            <thead>
                <tr class="bg-gray-50 text-left text-sm">
                    <th class="p-3">Tipo</th>
                    <th class="p-3">Nombre</th>
                    <th class="p-3">Parentesco</th>
                    <th class="p-3">Documento</th>
                    <th class="p-3">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($members as $m)
                <tr class="border-t">
                    <td class="p-3">{{ ucfirst($m->type) }}</td>
                    <td class="p-3">{{ $m->name }}</td>
                    <td class="p-3">{{ $m->relationship }}</td>
                    <td class="p-3">{{ $m->document_type }} {{ $m->document_number }}</td>
                    <td class="p-3 flex gap-2">
                        <button class="px-3 py-1 bg-blue-500 text-white rounded" wire:click="edit({{ $m->id }})">Editar</button>
                        <button class="px-3 py-1 bg-red-600 text-white rounded" wire:click="delete({{ $m->id }})" onclick="return confirm('¿Eliminar?')">Eliminar</button>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="p-4 text-center text-gray-500">Sin registros</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="p-3">{{ $members->links() }}</div>
    </div>
</div>
