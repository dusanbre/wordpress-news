@props([
    'variant' => 'hero' // 'hero' or 'sidebar'
])

@php
    $isHero = $variant === 'hero';
    $containerClasses = $isHero 
        ? 'py-16 px-6 lg:px-8' 
        : 'p-6';
    $bgClasses = $isHero
        ? 'bg-gradient-to-br from-neutral-50 to-neutral-100 dark:from-neutral-900 dark:to-neutral-800'
        : 'bg-neutral-50 dark:bg-neutral-900 border border-black/10 dark:border-white/10 rounded-lg';
@endphp

<div {{ $attributes->class([$containerClasses, $bgClasses]) }}>
    <div class="{{ $isHero ? 'mx-auto max-w-2xl text-center' : '' }}">
        <x-ui.heading 
            :level="$isHero ? 'h2' : 'h3'" 
            :size="$isHero ? 'xl' : 'md'"
            class="{{ $isHero ? 'mb-2 text-center!' : 'mb-2' }}"
        >
            {{ $isHero ? 'Join the WordPress Community' : 'Newsletter' }}
        </x-ui.heading>
        
        <x-ui.text class="{{ $isHero ? 'mb-6 text-center' : 'mb-6 text-sm' }}">
            Get the latest WordPress news, tutorials, and tips delivered to your inbox {{ $isHero ? 'weekly' : '' }}.
        </x-ui.text>
        
        <form class="flex {{ $isHero ? 'flex-col sm:flex-row' : 'flex-col' }} gap-3 {{ $isHero ? 'mx-auto max-w-md' : '' }}">
            <x-ui.input 
                type="email" 
                placeholder="Your email address"
                class="flex-1"
            />
            <x-ui.button type="submit" variant="primary">
                Subscribe
            </x-ui.button>
        </form>
        
        @if($isHero)
            <p class="mt-4 text-xs text-neutral-500 dark:text-neutral-500">
                Join 40,000+ developers already subscribed
            </p>
        @endif
    </div>
</div>
