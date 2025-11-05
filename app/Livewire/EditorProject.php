<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\SiteProject;
use Illuminate\Support\Facades\Auth;

class EditorProject extends Component
{
    public $project;

    protected $listeners = ['saveProject' => 'save'];

    public function mount(SiteProject $project)
    {
        abort_unless($project->user_id === Auth::id(), 403);
        $this->project = $project;
    }

    public function save($data)
    {
        $this->project->update([
            'html' => $data['html'],
            'css'  => $data['css'],
        ]);
    }

    public function render()
    {
        return view('livewire.editor-project');
    }
}

