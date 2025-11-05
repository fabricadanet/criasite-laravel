<?php
// database/seeders/TemplateSeeder.php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Template;

class TemplateSeeder extends Seeder
{
    public function run(): void
    {
        $templates = [
            [
                'name' => 'Restaurante Moderno',
                'slug' => 'restaurante-moderno',
                'category' => 'gastronomia',
                'preview_image' => '/storage/templates/restaurante/preview.jpg',
                'path' => 'templates/restaurante',
                'description' => 'Template elegante para restaurantes e delivery.',
            ],
            [
                'name' => 'Clínica de Psicologia',
                'slug' => 'clinica-psicologia',
                'category' => 'saude',
                'preview_image' => '/storage/templates/psicologo/preview.jpg',
                'path' => 'templates/psicologo',
                'description' => 'Modelo minimalista ideal para psicólogos e terapeutas.',
            ],
        ];

        foreach ($templates as $template) {
            Template::create($template);
        }
    }
}

