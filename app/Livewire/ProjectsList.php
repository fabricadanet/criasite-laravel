<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\SiteProject;
use Illuminate\Support\Facades\Auth;

class ProjectsList extends Component
{
    public function render()
    {
        $projects = SiteProject::where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->get();

        return view('livewire.projects-list', compact('projects'));
    }

    public function delete($id)
    {
        $project = SiteProject::where('user_id', Auth::id())->findOrFail($id);
        $project->delete();
    }
}

