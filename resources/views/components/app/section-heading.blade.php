@props([
    'title',
    'viewAllUrl' => null
])

<div {{ $attributes->class('flex items-center justify-between mb-8') }}>
    <x-ui.heading level="h2" size="lg">
        {{ $title }}
    </x-ui.heading>
    
    @if($viewAllUrl)
        <x-ui.link 
            :href="$viewAllUrl" 
            class="text-sm font-semibold flex items-center gap-1 hover:gap-2 transition-all"
            wire:navigate
        >
            View all
            <x-ui.icon name="arrow-right" variant="mini" class="size-4" />
        </x-ui.link>
    @endif
</div>
