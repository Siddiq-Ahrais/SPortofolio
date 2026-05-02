<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ahmad Raisul Siddiq — Portfolio</title>
    <meta name="description" content="Portfolio of Ahmad Raisul Siddiq. Java & Laravel developer, Indraprasta PGRI University.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="{{ asset('css/portfolio.css') }}">
</head>
<body x-data="projectModal">

<div class="ambient-bg">
    <div class="orb"></div><div class="orb"></div><div class="orb"></div>
</div>

@include('public.partials.nav')
@include('public.partials.hero')
@include('public.partials.projects')
@include('public.partials.techstack')
@include('public.partials.footer')

{{-- Project Detail Modal --}}
<div x-show="open" x-cloak
     x-transition:enter="transition ease-out duration-300"
     x-transition:enter-start="opacity-0"
     x-transition:enter-end="opacity-100"
     x-transition:leave="transition ease-in duration-200"
     x-transition:leave-start="opacity-100"
     x-transition:leave-end="opacity-0"
     class="fixed inset-0 z-[9999] flex items-center justify-center p-4 modal-backdrop"
     @click.self="close()" @keydown.escape.window="close()">

    <div x-show="open"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 scale-95 translate-y-4"
         x-transition:enter-end="opacity-100 scale-100 translate-y-0"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100 scale-100"
         x-transition:leave-end="opacity-0 scale-95"
         class="w-full max-w-2xl rounded-2xl overflow-hidden"
         style="background:var(--bg-card);border:1px solid var(--border);">

        {{-- Modal Header --}}
        <div class="flex items-center justify-between p-6" style="border-bottom:1px solid var(--border);">
            <h3 class="text-xl font-bold" x-text="project?.title"></h3>
            <button @click="close()" class="p-2 rounded-lg hover:bg-white/5 transition-colors cursor-pointer" style="color:var(--text-muted);">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
            </button>
        </div>

        {{-- Modal Body --}}
        <div class="p-6 space-y-5 max-h-[70vh] overflow-y-auto">
            <p class="text-[15px] leading-relaxed" style="color:var(--text-secondary);" x-text="project?.description"></p>

            {{-- Tech Stack --}}
            <template x-if="project?.tech && project.tech.length > 0">
                <div>
                    <h4 class="text-xs font-semibold uppercase tracking-wider mb-3" style="color:var(--text-muted);">Tech Stack</h4>
                    <div class="flex flex-wrap gap-2">
                        <template x-for="t in project.tech" :key="t">
                            <span class="px-3 py-1 rounded-full text-xs font-medium" style="background:var(--bg-elevated);border:1px solid var(--border);color:var(--text-secondary);" x-text="t"></span>
                        </template>
                    </div>
                </div>
            </template>

            {{-- Links --}}
            <div class="flex flex-wrap gap-3 pt-2">
                <template x-if="project?.repo">
                    <a :href="project.repo" target="_blank" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-lg text-sm font-medium transition-all hover:-translate-y-0.5" style="background:var(--bg-elevated);border:1px solid var(--border);color:var(--text-secondary);">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M12 0C5.37 0 0 5.37 0 12c0 5.31 3.435 9.795 8.205 11.385.6.105.825-.255.825-.57 0-.285-.015-1.23-.015-2.235-3.015.555-3.795-.735-4.035-1.41-.135-.345-.72-1.41-1.23-1.695-.42-.225-1.02-.78-.015-.795.945-.015 1.62.87 1.845 1.23 1.08 1.815 2.805 1.305 3.495.99.105-.78.42-1.305.765-1.605-2.67-.3-5.46-1.335-5.46-5.925 0-1.305.465-2.385 1.23-3.225-.12-.3-.54-1.53.12-3.18 0 0 1.005-.315 3.3 1.23.96-.27 1.98-.405 3-.405s2.04.135 3 .405c2.295-1.56 3.3-1.23 3.3-1.23.66 1.65.24 2.88.12 3.18.765.84 1.23 1.905 1.23 3.225 0 4.605-2.805 5.625-5.475 5.925.435.375.81 1.095.81 2.22 0 1.605-.015 2.895-.015 3.3 0 .315.225.69.825.57A12.02 12.02 0 0024 12c0-6.63-5.37-12-12-12z"/></svg>
                        Source Code
                    </a>
                </template>
                <template x-if="project?.demo">
                    <a :href="project.demo" target="_blank" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-lg text-sm font-medium transition-all hover:-translate-y-0.5" style="background:var(--accent);color:#fff;">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
                        Live Demo
                    </a>
                </template>
            </div>
        </div>
    </div>
</div>

</body>
</html>
