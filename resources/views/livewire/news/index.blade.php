<div class="max-w-5xl mx-auto p-6">
    <h1 class="text-2xl font-semibold mb-4">Noticias y Anuncios</h1>

    <div class="bg-white shadow rounded p-4 mb-6">
        <div class="flex items-center justify-between gap-4 mb-4">
            <input type="text" placeholder="Título" class="border rounded px-3 py-2 w-full" wire:model="title">
            <button class="bg-blue-600 text-white px-4 py-2 rounded" wire:click="create">Nuevo</button>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="md:col-span-2">
                <label class="block text-sm">Contenido</label>
                <textarea rows="4" class="border rounded px-3 py-2 w-full" wire:model="content"></textarea>
            </div>
            <div>
                <label class="inline-flex items-center gap-2">
                    <input type="checkbox" wire:model="published"> Publicado
                </label>
            </div>
        </div>
        <div class="mt-4 flex gap-2">
            <button wire:click="save" class="bg-green-600 text-white px-4 py-2 rounded">Guardar</button>
        </div>
    </div>

    <div class="bg-white shadow rounded overflow-x-auto">
        <table class="min-w-full">
            <thead>
                <tr class="bg-gray-50 text-left text-sm">
                    <th class="p-3">Título</th>
                    <th class="p-3">Publicado</th>
                    <th class="p-3">Fecha</th>
                    <th class="p-3">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($announcements as $a)
                <tr class="border-t">
                    <td class="p-3">{{ $a->title }}</td>
                    <td class="p-3">{{ $a->published ? 'Sí' : 'No' }}</td>
                    <td class="p-3">{{ optional($a->published_at)->format('Y-m-d H:i') }}</td>
                    <td class="p-3 flex gap-2">
                        <button class="px-3 py-1 bg-blue-500 text-white rounded" wire:click="edit({{ $a->id }})">Editar</button>
                        <button class="px-3 py-1 bg-red-600 text-white rounded" wire:click="delete({{ $a->id }})" onclick="return confirm('¿Eliminar?')">Eliminar</button>
                    </td>
                </tr>
                @empty
                <tr><td colspan="4" class="p-4 text-center text-gray-500">Sin anuncios</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="p-3">{{ $announcements->links() }}</div>
    </div>
</div>
