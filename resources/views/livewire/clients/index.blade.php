<div class="max-w-7xl mx-auto p-6">
    <h1 class="text-2xl font-semibold mb-4">Clientes</h1>

    <div class="bg-white shadow rounded p-4 mb-6">
        <div class="flex items-center justify-between gap-4 mb-4">
            <input type="text" wire:model.debounce.500ms="search" placeholder="Buscar por nombre o documento" class="border rounded px-3 py-2 w-full">
            <button wire:click="create" class="bg-blue-600 text-white px-4 py-2 rounded">Nuevo</button>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm">Nombre</label>
                <input type="text" wire:model="name" class="border rounded px-3 py-2 w-full">
                @error('name')<p class="text-red-600 text-sm">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-sm">Tipo documento</label>
                <input type="text" wire:model="document_type" class="border rounded px-3 py-2 w-full">
            </div>
            <div>
                <label class="block text-sm">No. documento</label>
                <input type="text" wire:model="document_number" class="border rounded px-3 py-2 w-full">
            </div>
            <div>
                <label class="block text-sm">Teléfono</label>
                <input type="text" wire:model="phone" class="border rounded px-3 py-2 w-full">
            </div>
            <div>
                <label class="block text-sm">Email</label>
                <input type="email" wire:model="email" class="border rounded px-3 py-2 w-full">
                @error('email')<p class="text-red-600 text-sm">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-sm">Dirección</label>
                <input type="text" wire:model="address" class="border rounded px-3 py-2 w-full">
            </div>
            <div>
                <label class="block text-sm">Relación</label>
                <input type="text" wire:model="relationship" class="border rounded px-3 py-2 w-full" placeholder="(p.e. hijo, cónyuge)">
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
                    <th class="p-3">Nombre</th>
                    <th class="p-3">Documento</th>
                    <th class="p-3">Teléfono</th>
                    <th class="p-3">Email</th>
                    <th class="p-3">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($clients as $c)
                <tr class="border-t">
                    <td class="p-3">{{ $c->name }}</td>
                    <td class="p-3">{{ $c->document_type }} {{ $c->document_number }}</td>
                    <td class="p-3">{{ $c->phone }}</td>
                    <td class="p-3">{{ $c->email }}</td>
                    <td class="p-3 flex gap-2">
                        <button wire:click="edit({{ $c->id }})" class="px-3 py-1 bg-blue-500 text-white rounded">Editar</button>
                        <button wire:click="delete({{ $c->id }})" class="px-3 py-1 bg-red-600 text-white rounded" onclick="return confirm('¿Eliminar?')">Eliminar</button>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="p-4 text-center text-gray-500">Sin resultados</td></tr>
                @endforelse
            </tbody>
        </table>

        <div class="p-3">{{ $clients->links() }}</div>
    </div>
 </div>
