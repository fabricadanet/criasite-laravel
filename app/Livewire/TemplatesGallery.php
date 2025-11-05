<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Template;
use App\Models\SiteProject;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;

class TemplatesGallery extends Component
{
    public function render()
    {
        return view('livewire.templates-gallery', [
            'templates' => Template::where('is_active', true)->get()
        ]);
    }

    public function createProject($templateId)
    {
        $template = Template::findOrFail($templateId);
        $user = Auth::user();

        $project = SiteProject::create([
            'user_id' => $user->id,
            'template_id' => $template->id,
            'name' => $template->name,
            'slug' => Str::slug($template->name . '-' . uniqid()),
            'html' => file_get_contents(storage_path("app/{$template->path}/index.html")),
            'css' => file_get_contents(storage_path("app/{$template->path}/style.css")),
        ]);

        return redirect()->route('editor.show', $project->id);
    }
}

