<div class="container mx-auto p-6">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold">Meus Sites</h1>
        <a href="{{ route('templates') }}" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
            Criar novo site
        </a>
    </div>

    @if($projects->count())
        <div class="grid md:grid-cols-3 gap-6">
            @foreach($projects as $project)
                <div class="border rounded-xl p-4 shadow hover:shadow-lg transition">
                    <h2 class="text-lg font-semibold mb-2">{{ $project->name }}</h2>
                    <p class="text-sm text-gray-600 mb-2">
                        Status: <span class="font-medium">{{ ucfirst($project->status) }}</span>
                    </p>
                    <div class="flex gap-2">
                        <a href="{{ route('editor.show', $project->id) }}" class="bg-blue-600 text-white px-3 py-1 rounded">Editar</a>
                        @if($project->status === 'published')
                            <a href="{{ $project->published_url }}" target="_blank" class="bg-gray-600 text-white px-3 py-1 rounded">Ver</a>
                        @endif
                        <button wire:click="delete({{ $project->id }})" class="bg-red-600 text-white px-3 py-1 rounded">Excluir</button>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <p class="text-gray-600">Você ainda não criou nenhum site.</p>
    @endif
</div>

