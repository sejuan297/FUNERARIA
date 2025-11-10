<?php

namespace App\Livewire\Admin\Services;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Service;
use App\Models\Contract;

class Index extends Component
{
    use WithPagination;

    public $serviceId = null;
    public $contract_id = '';
    public $type = '';
    public $details = '';
    public $scheduled_at = '';
    public $status = 'pendiente';
    public $search = '';

    protected $rules = [
        'contract_id' => 'required|exists:contracts,id',
        'type' => 'required|string|max:50',
        'details' => 'nullable|string',
        'scheduled_at' => 'nullable|date',
        'status' => 'required|string|max:30',
    ];

    public function updatingSearch(){ $this->resetPage(); }

    public function create(){
        $this->reset(['serviceId','contract_id','type','details','scheduled_at','status']);
        $this->status = 'pendiente';
    }

    public function edit($id){
        $s = Service::findOrFail($id);
        $this->serviceId = $s->id;
        $this->contract_id = (string)$s->contract_id;
        $this->type = (string)$s->type;
        $this->details = (string)($s->details ?? '');
        $this->scheduled_at = optional($s->scheduled_at)?->format('Y-m-d\TH:i');
        $this->status = (string)$s->status;
    }

    public function save(){
        $this->validate();
        Service::updateOrCreate(['id' => $this->serviceId], [
            'contract_id' => $this->contract_id,
            'type' => $this->type,
            'details' => $this->details ?: null,
            'scheduled_at' => $this->scheduled_at ?: null,
            'status' => $this->status,
        ]);
        $this->dispatch('notify', message: 'Servicio guardado');
        $this->create();
    }

    public function delete($id){
        Service::whereKey($id)->delete();
        $this->dispatch('notify', message: 'Servicio eliminado');
        $this->create();
    }

    public function render(){
        $contracts = Contract::orderByDesc('id')->get(['id']);
        $services = Service::with('contract')
            ->when($this->search, function($q){
                $q->where('type','like',"%{$this->search}%")
                  ->orWhere('status','like',"%{$this->search}%");
            })
            ->orderByDesc('id')
            ->paginate(10);
        return view('livewire.admin.services.index', compact('services','contracts'))
            ->layout('layouts.app');
    }
}
