<div class="h-screen w-full">
    <div id="gjs" class="h-[calc(100vh-50px)] w-full"></div>

    <div class="fixed bottom-0 left-0 right-0 bg-gray-800 text-white flex justify-end p-2">
        <button onclick="saveProject()" class="bg-green-600 px-4 py-2 rounded mr-2">💾 Salvar</button>
        <a href="{{ route('dashboard') }}" class="bg-gray-600 px-4 py-2 rounded">Voltar</a>
    </div>

    <script src="https://unpkg.com/grapesjs"></script>
    <script>
        const editor = grapesjs.init({
            container: '#gjs',
            fromElement: false,
            components: `{!! $project->html !!}`,
            style: `{!! $project->css !!}`,
            height: '100vh',
            storageManager: false,
        });

        function saveProject() {
            Livewire.emit('saveProject', {
                html: editor.getHtml(),
                css: editor.getCss()
            });
        }
    </script>
</div>
