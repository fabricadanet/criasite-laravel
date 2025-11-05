<div class="container mx-auto p-6">
    <h1 class="text-2xl font-bold mb-6">Escolha um template para começar</h1>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        @foreach($templates as $template)
            <div class="border rounded-xl shadow p-4 hover:shadow-lg transition">
                <img src="{{ $template->preview_image }}" class="rounded mb-4 w-full h-48 object-cover">
                <h2 class="text-lg font-semibold">{{ $template->name }}</h2>
                <p class="text-gray-600 text-sm mb-4">{{ $template->description }}</p>

                <button wire:click="createProject({{ $template->id }})"
                    class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                    Usar este template
                </button>
            </div>
        @endforeach
    </div>
</div>

