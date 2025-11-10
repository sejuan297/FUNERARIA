<?php

namespace App\Livewire\Deceased;

use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithFileUploads;
use App\Models\Deceased;
use App\Models\Client;

class Index extends Component
{
    use WithPagination, WithFileUploads;

    public $deceasedId = null;
    public $client_id = '';
    public $full_name = '';
    public $birth_date = '';
    public $death_date = '';
    public $biography = '';
    public $photo = null; // uploaded file
    public $service_type = '';
    public $ceremony_place = '';
    public $ceremony_datetime = '';
    public $service_status = 'planificacion';
    public $search = '';

    protected $rules = [
        'client_id' => 'nullable|exists:clients,id',
        'full_name' => 'required|string|max:255',
        'birth_date' => 'nullable|date',
        'death_date' => 'nullable|date',
        'biography' => 'nullable|string',
        'service_type' => 'nullable|string|max:30',
        'ceremony_place' => 'nullable|string|max:255',
        'ceremony_datetime' => 'nullable|date',
        'service_status' => 'required|string|max:30',
    ];

    public function updatingSearch() { $this->resetPage(); }

    public function create()
    {
        $this->reset(['deceasedId','client_id','full_name','birth_date','death_date','biography','photo','service_type','ceremony_place','ceremony_datetime','service_status']);
        $this->service_status = 'planificacion';
    }

    public function edit($id)
    {
        $d = Deceased::findOrFail($id);
        $this->deceasedId = $d->id;
        $this->client_id = $d->client_id;
        $this->full_name = $d->full_name;
        $this->birth_date = $d->birth_date;
        $this->death_date = $d->death_date;
        $this->biography = $d->biography;
        $this->service_type = $d->service_type;
        $this->ceremony_place = $d->ceremony_place;
        $this->ceremony_datetime = optional($d->ceremony_datetime)->format('Y-m-d\TH:i');
        $this->service_status = $d->service_status;
    }

    public function save()
    {
        $this->validate();

        $data = [
            'client_id' => $this->client_id ?: null,
            'full_name' => $this->full_name,
            'birth_date' => $this->birth_date ?: null,
            'death_date' => $this->death_date ?: null,
            'biography' => $this->biography,
            'service_type' => $this->service_type,
            'ceremony_place' => $this->ceremony_place,
            'ceremony_datetime' => $this->ceremony_datetime ?: null,
            'service_status' => $this->service_status,
        ];

        if ($this->photo) {
            $path = $this->photo->store('deceased_photos', 'public');
            $data['photo_path'] = $path;
        }

        Deceased::updateOrCreate(['id' => $this->deceasedId], $data);
        $this->dispatch('notify', message: 'Fallecido guardado');
        $this->create();
    }

    public function delete($id)
    {
        Deceased::whereKey($id)->delete();
        $this->dispatch('notify', message: 'Fallecido eliminado');
        $this->create();
    }

    public function render()
    {
        $clients = Client::orderBy('name')->get(['id','name']);
        $deceased = Deceased::with('client')
            ->when($this->search, fn($q) => $q->where('full_name','like',"%{$this->search}%"))
            ->orderByDesc('id')
            ->paginate(10);

        return view('livewire.deceased.index', compact('deceased','clients'))
            ->layout('layouts.app');
    }
}
