<x-slot:title>
    WordPress News - Latest News, Tutorials & Tips
</x-slot:title>

<div class="pt-[73px]">
    <!-- Hero Newsletter Section -->
    <x-app.newsletter-signup variant="hero" class="border-b border-black/10 dark:border-white/10" />

    <!-- Main Content -->
    <div class="mx-auto max-w-7xl px-6 lg:px-8 py-12">
    
    <!-- Featured Article (if exists) -->
    @if($featuredArticle)
        <div class="mb-16">
            <x-app.section-heading title="Featured" />
            <x-app.article-card :article="$featuredArticle" featured class="max-w-4xl" />
        </div>
    @endif
    
    <div class="lg:grid lg:grid-cols-[1fr_320px] lg:gap-12">
        <!-- Main Content Column -->
        <div class="space-y-16">
            <!-- Latest Articles -->
            <section>
                <x-app.section-heading 
                    title="The Latest" 
                    viewAllUrl="#" 
                />
                <x-app.article-grid :articles="$latestArticles" :columns="3" />
            </section>
            
            <!-- Tutorials -->
            @if($tutorialArticles->count() > 0)
                <section>
                    <x-app.section-heading 
                        title="Tutorials" 
                        viewAllUrl="#" 
                    />
                    <x-app.article-grid :articles="$tutorialArticles" :columns="3" />
                </section>
            @endif
        </div>
        
        <!-- Sidebar -->
        <aside class="mt-16 lg:mt-0 space-y-8">
            <!-- Newsletter Signup -->
            <x-app.newsletter-signup variant="sidebar" />
            
            <!-- Popular Posts -->
            @if($popularArticles->count() > 0)
                <div class="rounded-lg border border-black/10 dark:border-white/10 p-6">
                    <x-ui.heading level="h3" size="md" class="mb-6">
                        Most Read
                    </x-ui.heading>
                    
                    <div class="space-y-6">
                        @foreach($popularArticles as $article)
                            <article class="group">
                                <a href="#" wire:navigate class="block">
                                    <div class="text-xs font-medium text-neutral-600 dark:text-neutral-400 uppercase tracking-wide mb-1">
                                        {{ $article->category }}
                                    </div>
                                    <h4 class="text-sm font-semibold text-neutral-900 dark:text-white group-hover:text-neutral-600 dark:group-hover:text-neutral-300 transition-colors line-clamp-2">
                                        {{ $article->title }}
                                    </h4>
                                    <div class="mt-1 text-xs text-neutral-500">
                                        {{ number_format($article->views) }} views
                                    </div>
                                </a>
                            </article>
                            
                            @if(!$loop->last)
                                <x-ui.separator class="my-4" />
                            @endif
                        @endforeach
                    </div>
                </div>
            @endif
            
            <!-- Community Links -->
            <div class="rounded-lg border border-black/10 dark:border-white/10 p-6">
                <x-ui.heading level="h3" size="md" class="mb-6">
                    Community
                </x-ui.heading>
                
                <div class="space-y-3">
                    @foreach([
                        ['name' => 'WordPress.org', 'url' => '#'],
                        ['name' => 'WordPress Forums', 'url' => '#'],
                        ['name' => 'WordCamps', 'url' => '#'],
                        ['name' => 'Plugin Directory', 'url' => '#'],
                        ['name' => 'Theme Directory', 'url' => '#'],
                    ] as $link)
                        <x-ui.link 
                            :href="$link['url']" 
                            class="block text-sm hover:underline"
                        >
                            {{ $link['name'] }}
                        </x-ui.link>
                    @endforeach
            </div>
        </aside>
    </div>
    </div>
</div>
</div>
