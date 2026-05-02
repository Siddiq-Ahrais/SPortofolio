@php
    // Hardcoded fallback projects when database is unavailable
    $fallbackProjects = [
        ['title' => 'TipTap', 'description' => 'A full-stack Laravel web application built with Blade templating, featuring interactive UI components and dynamic content management.', 'tech_stack' => ['Laravel', 'PHP', 'Blade', 'JavaScript'], 'link_repo' => 'https://github.com/Siddiq-Ahrais/TipTap', 'link_demo' => null, 'is_featured' => true, 'icon' => '🌐', 'stars' => 2],
        ['title' => 'AdventureGUI', 'description' => 'GUI version of a text-based adventure game. Built with JavaFX featuring combat systems, inventory management, and interactive storylines with CSS-styled UI.', 'tech_stack' => ['Java', 'JavaFX', 'CSS'], 'link_repo' => 'https://github.com/Siddiq-Ahrais/AdvantureGUI', 'link_demo' => null, 'is_featured' => true, 'icon' => '🎮', 'stars' => 0],
        ['title' => 'PecutAI', 'description' => 'AI testing and experimentation playground. A Java-based sandbox for exploring artificial intelligence concepts and algorithm implementations.', 'tech_stack' => ['Java'], 'link_repo' => 'https://github.com/Siddiq-Ahrais/pecutAI', 'link_demo' => null, 'is_featured' => false, 'icon' => '🤖', 'stars' => 0],
        ['title' => 'TextAdventure CMD', 'description' => 'A command-line text adventure game created for learning algorithms. Features branching storylines, combat mechanics, and exploration through terminal input.', 'tech_stack' => ['Java'], 'link_repo' => 'https://github.com/Siddiq-Ahrais/TextAdvanture-CMD', 'link_demo' => null, 'is_featured' => false, 'icon' => '⌨️', 'stars' => 0],
        ['title' => 'Portfolio v1', 'description' => 'First iteration of my personal portfolio website. Full-stack Laravel application with dynamic content management and Blade-powered frontend.', 'tech_stack' => ['Laravel', 'PHP', 'Blade', 'JavaScript'], 'link_repo' => 'https://github.com/Siddiq-Ahrais/Portofolio', 'link_demo' => null, 'is_featured' => false, 'icon' => '💼', 'stars' => 0],
    ];

    $icons = ['🌐', '🎮', '🤖', '⌨️', '💼'];
    $iconColors = ['rgba(59,130,246,0.12)', 'rgba(52,211,153,0.12)', 'rgba(251,146,60,0.12)', 'rgba(96,165,250,0.12)', 'rgba(244,114,182,0.12)'];

    // Use DB projects if available, otherwise fallback
    $displayProjects = $projects->isNotEmpty() ? $projects : collect($fallbackProjects);
@endphp

<section class="section" id="projects">
    <div class="container">
        <div class="section-header fade-in">
            <div class="section-label">— Projects</div>
            <h2 class="section-title">What I've Built</h2>
            <p class="section-desc">Real projects, real code. From text-based games to full-stack web apps.</p>
        </div>
        <div class="projects-grid">
            @foreach($displayProjects as $index => $proj)
                @php
                    $isModel = $proj instanceof \App\Models\Project;
                    $title = $isModel ? $proj->title : $proj['title'];
                    $desc = $isModel ? $proj->description : $proj['description'];
                    $tech = $isModel ? ($proj->tech_stack ?? []) : ($proj['tech_stack'] ?? []);
                    $repo = $isModel ? $proj->link_repo : ($proj['link_repo'] ?? null);
                    $demo = $isModel ? $proj->link_demo : ($proj['link_demo'] ?? null);
                    $icon = $icons[$index % count($icons)] ?? '📦';
                    $iconColor = $iconColors[$index % count($iconColors)];
                @endphp

                @php
                    $projectData = json_encode([
                        'title' => $title,
                        'description' => $desc,
                        'tech' => $tech,
                        'repo' => $repo ?? '',
                        'demo' => $demo ?? '',
                    ]);
                @endphp
                <div class="project-card fade-in group cursor-pointer"
                     @click="showProject(JSON.parse(decodeURIComponent('{{ rawurlencode($projectData) }}')))"
                >
                    <div class="project-card-accent"></div>
                    <div class="project-card-body">
                        <div class="project-card-top">
                            <div class="project-icon" style="background:{{ $iconColor }};">{{ $icon }}</div>
                            @if($repo)
                                <div class="project-links">
                                    <a href="{{ $repo }}" target="_blank" class="project-link" title="Source Code" @click.stop>
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M12 0C5.37 0 0 5.37 0 12c0 5.31 3.435 9.795 8.205 11.385.6.105.825-.255.825-.57 0-.285-.015-1.23-.015-2.235-3.015.555-3.795-.735-4.035-1.41-.135-.345-.72-1.41-1.23-1.695-.42-.225-1.02-.78-.015-.795.945-.015 1.62.87 1.845 1.23 1.08 1.815 2.805 1.305 3.495.99.105-.78.42-1.305.765-1.605-2.67-.3-5.46-1.335-5.46-5.925 0-1.305.465-2.385 1.23-3.225-.12-.3-.54-1.53.12-3.18 0 0 1.005-.315 3.3 1.23.96-.27 1.98-.405 3-.405s2.04.135 3 .405c2.295-1.56 3.3-1.23 3.3-1.23.66 1.65.24 2.88.12 3.18.765.84 1.23 1.905 1.23 3.225 0 4.605-2.805 5.625-5.475 5.925.435.375.81 1.095.81 2.22 0 1.605-.015 2.895-.015 3.3 0 .315.225.69.825.57A12.02 12.02 0 0024 12c0-6.63-5.37-12-12-12z"/></svg>
                                    </a>
                                </div>
                            @endif
                        </div>
                        <h3>{{ $title }}</h3>
                        <p>{{ Str::limit($desc, 160) }}</p>
                        <div class="project-card-footer">
                            <div class="project-tech">
                                @foreach($tech as $t)
                                    <span>{{ $t }}</span>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
