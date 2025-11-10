<?php
namespace App\Livewire\Admin\Contracts;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Contract;
use App\Models\Client;
use App\Models\Deceased;

class Index extends Component
{
    use WithPagination;

    public $contractId = null;
    public $client_id = '';
    public $deceased_id = '';
    public $plan = '';
    public $service_type = '';
    public $base_cost = '';
    public $additional_cost = '';
    public $status = 'activo';
    public $signed_at = '';
    public $search = '';

    protected $rules = [
        'client_id' => 'required|exists:clients,id',
        'deceased_id' => 'nullable|exists:deceaseds,id',
        'plan' => 'nullable|string|max:100',
        'service_type' => 'nullable|string|max:50',
        'base_cost' => 'nullable|numeric',
        'additional_cost' => 'nullable|numeric',
        'status' => 'required|string|max:30',
        'signed_at' => 'nullable|date',
    ];

    public function updatingSearch(){ $this->resetPage(); }
    public function create(){
        $this->reset(['contractId','client_id','deceased_id','plan','service_type','base_cost','additional_cost','status','signed_at']);
        $this->status = 'activo';
    }
    public function edit($id){
        $c = Contract::findOrFail($id);
        $this->contractId = $c->id;
        $this->client_id = $c->client_id;
        $this->deceased_id = $c->deceased_id;
        $this->plan = $c->plan;
        $this->service_type = $c->service_type;
        $this->base_cost = $c->base_cost;
        $this->additional_cost = $c->additional_cost;
        $this->status = $c->status;
        $this->signed_at = optional($c->signed_at)?->format('Y-m-d');
    }
    public function save(){
        $this->validate();
        Contract::updateOrCreate(['id' => $this->contractId], [
            'client_id' => $this->client_id,
            'deceased_id' => $this->deceased_id ?: null,
            'plan' => $this->plan,
            'service_type' => $this->service_type,
            'base_cost' => $this->base_cost ?: 0,
            'additional_cost' => $this->additional_cost ?: 0,
            'status' => $this->status,
            'signed_at' => $this->signed_at ?: null,
        ]);
        $this->dispatch('notify', message: 'Contrato guardado');
        $this->create();
    }
    public function delete($id){
        Contract::whereKey($id)->delete();
        $this->dispatch('notify', message: 'Contrato eliminado');
        $this->create();
    }

    public function render(){
        $clients = Client::orderBy('name')->get(['id','name']);
        $deceaseds = Deceased::orderBy('full_name')->get(['id','full_name']);
        $contracts = Contract::with(['client','deceased'])
            ->when($this->search, function($q){
                $q->whereHas('client', fn($qq) => $qq->where('name','like',"%{$this->search}%"))
                  ->orWhereHas('deceased', fn($qq) => $qq->where('full_name','like',"%{$this->search}%"));
            })
            ->orderByDesc('id')
            ->paginate(10);
        return view('livewire.admin.contracts.index', compact('contracts','clients','deceaseds'))->layout('layouts.app');
    }
}
