@extends('layouts.app')

@section('title', $category->name . ' — BeritaAI')
@section('meta_description', 'Berita terkini kategori ' . $category->name . ' dari BeritaAI')

@section('content')
<div class="max-w-[1280px] mx-auto px-5 py-10">
    <div class="mb-8">
        <div class="flex items-center gap-3 mb-2">
            <span class="text-3xl">{{ $category->icon }}</span>
            <h1 class="font-serif text-3xl font-black text-white">{{ $category->name }}</h1>
        </div>
        @if($category->description)
        <p class="text-slate-400">{{ $category->description }}</p>
        @endif
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
        @forelse($articles as $article)
        <article class="group bg-white/[0.04] border border-white/[0.07] rounded-xl overflow-hidden hover:border-blue-500/30 hover:-translate-y-1 transition-all duration-250">
            @if($article->image_url)
            <div class="h-44 overflow-hidden">
                <img src="{{ $article->image_url }}" alt="{{ $article->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform" loading="lazy" />
            </div>
            @endif
            <div class="p-4">
                <h2 class="text-sm font-bold text-white line-clamp-3 mb-2 group-hover:text-blue-300 transition-colors">
                    <a href="{{ route('articles.show', $article->slug) }}">{{ $article->title }}</a>
                </h2>
                <p class="text-xs text-slate-500 line-clamp-2 mb-3">{{ $article->excerpt }}</p>
                <div class="text-[11px] text-slate-600 flex gap-3">
                    <span>{{ $article->formatted_date }}</span>
                    <span>⏱ {{ $article->read_time_minutes }} mnt</span>
                    <span>👁 {{ number_format($article->views_count) }}</span>
                </div>
            </div>
        </article>
        @empty
        <div class="col-span-3 py-20 text-center text-slate-500">Belum ada artikel di kategori ini.</div>
        @endforelse
    </div>

    <div class="mt-8">{{ $articles->links() }}</div>
</div>
@endsection
