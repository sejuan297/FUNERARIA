<?php
namespace App\Livewire\News;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Announcement;

class Index extends Component
{
    use WithPagination;
    public $title = '';
    public $content = '';
    public $published = true;
    public $announcementId = null;

    protected $rules = [
        'title' => 'required|string|max:255',
        'content' => 'nullable|string',
        'published' => 'boolean',
    ];

    public function create(){
        $this->reset(['title','content','published','announcementId']);
        $this->published = true;
    }

    public function edit($id){
        $a = Announcement::findOrFail($id);
        $this->announcementId = $a->id;
        $this->title = $a->title;
        $this->content = $a->content;
        $this->published = $a->published;
    }

    public function save(){
        $this->validate();
        Announcement::updateOrCreate(
            ['id' => $this->announcementId],
            [
                'title' => $this->title,
                'content' => $this->content,
                'published' => $this->published,
                'published_at' => $this->published ? now() : null,
            ]
        );
        $this->dispatch('notify', message: 'Anuncio guardado');
        $this->create();
    }

    public function delete($id){
        Announcement::whereKey($id)->delete();
        $this->dispatch('notify', message: 'Anuncio eliminado');
        $this->create();
    }

    public function render()
    {
        $announcements = Announcement::orderByDesc('published_at')->paginate(10);
        return view('livewire.news.index', compact('announcements'));
    }
}
