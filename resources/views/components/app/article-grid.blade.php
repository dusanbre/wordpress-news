@props([
    'articles',
    'columns' => 3
])

@php
    $gridClasses = match($columns) {
        2 => 'grid-cols-1 md:grid-cols-2',
        3 => 'grid-cols-1 md:grid-cols-2 lg:grid-cols-3',
        4 => 'grid-cols-1 md:grid-cols-2 lg:grid-cols-4',
        default => 'grid-cols-1 md:grid-cols-2 lg:grid-cols-3'
    };
@endphp

<div {{ $attributes->class(['grid gap-8', $gridClasses]) }}>
    @foreach($articles as $article)
        <x-app.article-card :article="$article" />
    @endforeach
</div>
