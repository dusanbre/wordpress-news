<?php

use App\Models\Article;
use Livewire\Attributes\Layout;
use Livewire\Component;

new #[Layout('layouts::guest')] class extends Component
{
    public function with(): array
    {
        return [
            'latestArticles' => Article::query()
                ->latest('published_at')
                ->take(6)
                ->get(),
            'tutorialArticles' => Article::query()
                ->where('category', 'Tutorials')
                ->latest('published_at')
                ->take(6)
                ->get(),
            'popularArticles' => Article::query()
                ->orderBy('views', 'desc')
                ->take(4)
                ->get(),
            'featuredArticle' => Article::query()
                ->where('is_featured', true)
                ->latest('published_at')
                ->first(),
        ];
    }
};
