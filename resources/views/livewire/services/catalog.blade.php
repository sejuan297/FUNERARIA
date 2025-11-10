<div class="p-4">
    <h1 class="text-xl font-semibold mb-4">Catálogo de Servicios</h1>

    <div class="mb-4 flex items-center gap-2">
        <input type="text" wire:model.live="search" placeholder="Buscar servicio..." class="border rounded px-3 py-2 w-full max-w-md">
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
        @forelse($services as $s)
            <div class="border rounded p-4 bg-white shadow-sm">
                <h2 class="font-bold text-lg">{{ $s->name }}</h2>
                <p class="text-sm text-gray-600 mt-1">{{ $s->description }}</p>
                <div class="mt-2 font-semibold">S/ {{ number_format($s->base_price, 2) }}</div>
                <div class="mt-3">
                    <button wire:click="requestService({{ $s->id }})" style="background:#0ea5e9;color:#fff" class="px-3 py-2 rounded text-sm">Solicitar</button>
                </div>
            </div>
        @empty
            <div class="col-span-full text-gray-500">No hay servicios disponibles.</div>
        @endforelse
    </div>

    <div class="mt-4">{{ $services->links() }}</div>
</div>
