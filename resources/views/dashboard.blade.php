<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-8" style="margin-top: 20px;">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg">
                <div class="p-6">
                    
                    {{-- Estilos de GitHub Markdown y highlight.js desde CDN --}}
                    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/github-markdown-css@5.5.1/github-markdown.min.css">
                    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/highlight.js/11.9.0/styles/github.min.css">
        
                    {{-- Contenedor con estilos de GitHub --}}
                    <article class="markdown-body mx-auto">
                        {!! $readme !!}
                    </article>
        
                    {{-- highlight.js desde CDN --}}
                    <script src="https://cdnjs.cloudflare.com/ajax/libs/highlight.js/11.9.0/highlight.min.js"></script>
                    <script>
                        document.addEventListener("DOMContentLoaded", () => {
                            hljs.highlightAll();
                        });
                    </script>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
