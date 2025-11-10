<?php

namespace App\Livewire\Clients;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Client;

class Index extends Component
{
    use WithPagination;

    public $clientId = null;
    public $name = '';
    public $document_type = '';
    public $document_number = '';
    public $phone = '';
    public $email = '';
    public $address = '';
    public $relationship = '';
    public $search = '';

    protected $rules = [
        'name' => 'required|string|max:255',
        'document_type' => 'nullable|string|max:20',
        'document_number' => 'nullable|string|max:50',
        'phone' => 'nullable|string|max:50',
        'email' => 'nullable|email|max:255',
        'address' => 'nullable|string|max:255',
        'relationship' => 'nullable|string|max:255',
    ];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function edit($id)
    {
        $c = Client::findOrFail($id);
        $this->clientId = $c->id;
        $this->name = $c->name;
        $this->document_type = $c->document_type;
        $this->document_number = $c->document_number;
        $this->phone = $c->phone;
        $this->email = $c->email;
        $this->address = $c->address;
        $this->relationship = $c->relationship;
    }

    public function create()
    {
        $this->reset(['clientId','name','document_type','document_number','phone','email','address','relationship']);
    }

    public function save()
    {
        $this->validate();
        Client::updateOrCreate(
            ['id' => $this->clientId],
            [
                'user_id' => auth()->id(),
                'name' => $this->name,
                'document_type' => $this->document_type,
                'document_number' => $this->document_number,
                'phone' => $this->phone,
                'email' => $this->email,
                'address' => $this->address,
                'relationship' => $this->relationship,
            ]
        );
        $this->dispatch('notify', message: 'Cliente guardado');
        $this->create();
    }

    public function delete($id)
    {
        Client::whereKey($id)->delete();
        $this->dispatch('notify', message: 'Cliente eliminado');
        $this->create();
    }

    public function render()
    {
        $clients = Client::query()
            ->when($this->search, function($q){
                $q->where('name','like',"%{$this->search}%")
                  ->orWhere('document_number','like',"%{$this->search}%");
            })
            ->orderByDesc('id')
            ->paginate(10);

        return view('livewire.clients.index', compact('clients'))
            ->layout('layouts.app');
    }
}
