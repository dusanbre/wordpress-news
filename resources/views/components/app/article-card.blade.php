@props([
    'article',
    'featured' => false
])

<article {{ $attributes->class('group') }}>
    <a href="#" wire:navigate class="block">
        <div class="overflow-hidden rounded-lg {{ $featured ? 'aspect-[21/9]' : 'aspect-video' }} bg-neutral-100 dark:bg-neutral-800">
            <img 
                src="{{ $article->featured_image }}" 
                alt="{{ $article->title }}"
                class="h-full w-full object-cover transition-transform duration-300 group-hover:scale-105"
            >
        </div>
        
        <div class="mt-4 space-y-2">
            <div class="text-xs font-medium text-neutral-600 dark:text-neutral-400 uppercase tracking-wide">
                {{ $article->category }}
            </div>
            
            <x-ui.heading 
                level="h3" 
                :size="$featured ? 'lg' : 'md'"
                class="group-hover:text-neutral-600 dark:group-hover:text-neutral-300 transition-colors line-clamp-2"
            >
                {{ $article->title }}
            </x-ui.heading>
            
            @if($featured)
                <x-ui.text class="line-clamp-2 text-neutral-600 dark:text-neutral-400">
                    {{ $article->excerpt }}
                </x-ui.text>
            @endif
            
            <div class="flex items-center gap-2 text-sm text-neutral-500 dark:text-neutral-500">
                <time datetime="{{ $article->published_at->format('Y-m-d') }}">
                    {{ $article->published_at->format('M d, Y') }}
                </time>
                <span>•</span>
                <span>{{ number_format($article->views) }} views</span>
            </div>
        </div>
    </a>
</article>
