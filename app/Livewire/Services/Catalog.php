<?php

namespace App\Livewire\Services;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\ServiceCatalog;
use App\Models\Client;
use App\Models\Contract;

class Catalog extends Component
{
    use WithPagination;

    public $search = '';

    public function updatingSearch(){ $this->resetPage(); }

    public function requestService($catalogId)
    {
        $catalog = ServiceCatalog::where('active', true)->findOrFail($catalogId);
        $client = Client::where('user_id', auth()->id())->first();

        if (!$client) {
            $this->dispatch('notify', message: 'Primero crea un Cliente en el módulo Clientes.');
            return;
        }

        $contract = Contract::create([
            'client_id' => $client->id,
            'deceased_id' => null,
            'plan' => null,
            'service_type' => $catalog->slug,
            'base_cost' => $catalog->base_price,
            'additional_cost' => 0,
            'status' => 'pendiente',
            'signed_at' => null,
        ]);

        $this->dispatch('notify', message: 'Solicitud registrada. Contrato #' . $contract->id);
    }

    public function render()
    {
        $services = ServiceCatalog::query()
            ->where('active', true)
            ->when($this->search, fn($q) => $q->where('name', 'like', "%{$this->search}%"))
            ->orderBy('name')
            ->paginate(12);

        return view('livewire.services.catalog', compact('services'))
            ->layout('layouts.app');
    }
}
