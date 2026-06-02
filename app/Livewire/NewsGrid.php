<?php

namespace App\Livewire;

use App\Models\Article;
use App\Models\Category;
use Livewire\Component;
use Livewire\WithPagination;

class NewsGrid extends Component
{
    use WithPagination;

    public string $activeCategory = 'semua';
    public string $sortBy         = 'latest';
    public bool   $showAiOnly     = false;
    public int    $perPage        = 12;

    protected string $paginationTheme = 'tailwind';

    // Listen for real-time article published event from Pusher
    protected $listeners = [
        'echo:public.news,ArticlePublished' => 'handleNewArticle',
    ];

    public bool $newArticleAvailable = false;
    public int  $newArticleCount     = 0;

    public function handleNewArticle(): void
    {
        $this->newArticleAvailable = true;
        $this->newArticleCount++;
    }

    public function loadNewArticles(): void
    {
        $this->newArticleAvailable = false;
        $this->newArticleCount     = 0;
        $this->resetPage();
    }

    public function setCategory(string $category): void
    {
        $this->activeCategory = $category;
        $this->resetPage();
        $this->dispatch('category-changed', category: $category);
    }

    public function setSortBy(string $sort): void
    {
        $this->sortBy = $sort;
        $this->resetPage();
    }

    public function toggleAiFilter(): void
    {
        $this->showAiOnly = ! $this->showAiOnly;
        $this->resetPage();
    }

    public function render()
    {
        $query = Article::published()
            ->with(['category', 'author', 'tags']);

        // Category filter
        if ($this->activeCategory !== 'semua') {
            $query->byCategory($this->activeCategory);
        }

        // AI filter
        if ($this->showAiOnly) {
            $query->aiGenerated();
        }

        // Sort
        $query = match ($this->sortBy) {
            'most_viewed' => $query->mostViewed(30),
            'trending'    => $query->mostViewed(7),
            default       => $query->latest('published_at'),
        };

        $articles   = $query->paginate($this->perPage);
        $categories = Category::active()->get();

        return view('livewire.news-grid', [
            'articles'   => $articles,
            'categories' => $categories,
        ]);
    }
}
