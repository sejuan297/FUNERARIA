<?php
namespace App\Livewire\Profile;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\FamilyMember;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Illuminate\Pagination\LengthAwarePaginator;

class Family extends Component
{
    use WithPagination;

    public $type = 'persona';
    public $name = '';
    public $relationship = '';
    public $document_type = '';
    public $document_number = '';
    public $birth_date = '';
    public $species = '';
    public $breed = '';
    public $memberId = null;
    public $search = '';

    protected $rules = [
        'type' => 'required|in:persona,mascota',
        'name' => 'required|string|max:255',
        'relationship' => 'nullable|string|max:100',
        'document_type' => 'nullable|string|max:50',
        'document_number' => 'nullable|string|max:50',
        'birth_date' => 'nullable|date',
        'species' => 'nullable|string|max:100',
        'breed' => 'nullable|string|max:100',
    ];

    public function updatingSearch(){ $this->resetPage(); }

    public function create(){
        $this->reset(['type','name','relationship','document_type','document_number','birth_date','species','breed','memberId']);
        $this->type = 'persona';
    }

    public function edit($id){
        $m = FamilyMember::where('user_id', Auth::id())->findOrFail($id);
        $this->memberId = $m->id;
        $this->type = $m->type;
        $this->name = $m->name;
        $this->relationship = $m->relationship;
        $this->document_type = $m->document_type;
        $this->document_number = $m->document_number;
        $this->birth_date = optional($m->birth_date)?->format('Y-m-d');
        $this->species = $m->species;
        $this->breed = $m->breed;
    }

    public function save(){
        if (!Schema::hasTable('family_members')) {
            $this->dispatch('notify', message: 'Falta ejecutar migraciones (tabla family_members). Corre: php artisan migrate');
            return;
        }
        $this->validate();
        FamilyMember::updateOrCreate(
            ['id' => $this->memberId],
            [
                'user_id' => Auth::id(),
                'type' => $this->type,
                'name' => $this->name,
                'relationship' => $this->relationship,
                'document_type' => $this->document_type,
                'document_number' => $this->document_number,
                'birth_date' => $this->birth_date ?: null,
                'species' => $this->species,
                'breed' => $this->breed,
            ]
        );
        $this->dispatch('notify', message: 'Miembro guardado');
        $this->create();
    }

    public function delete($id){
        if (!Schema::hasTable('family_members')) {
            $this->dispatch('notify', message: 'Falta ejecutar migraciones (tabla family_members). Corre: php artisan migrate');
            return;
        }
        FamilyMember::where('user_id', Auth::id())->whereKey($id)->delete();
        $this->dispatch('notify', message: 'Miembro eliminado');
        $this->create();
    }

    public function render()
    {
        if (!Schema::hasTable('family_members')) {
            $members = new LengthAwarePaginator([], 0, 10, 1);
            return view('livewire.profile.family', compact('members'))->layout('layouts.app');
        }

        $members = FamilyMember::where('user_id', Auth::id())
            ->when($this->search, fn($q) => $q->where('name','like',"%{$this->search}%"))
            ->orderBy('name')
            ->paginate(10);
        return view('livewire.profile.family', compact('members'))->layout('layouts.app');
    }
}
