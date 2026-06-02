@extends('layouts.app')

@section('title', 'Cari: ' . $q . ' — BeritaAI')

@section('content')
<div class="max-w-[1280px] mx-auto px-5 py-10">
    <h1 class="font-serif text-3xl font-black text-white mb-2">🔍 Hasil Pencarian</h1>
    @if($q)
    <p class="text-slate-400 mb-8">Menampilkan hasil untuk: <strong class="text-white">{{ $q }}</strong></p>
    @endif

    <form method="GET" action="{{ route('search') }}" class="flex gap-3 mb-10">
        <input type="search" name="q" value="{{ $q }}" placeholder="Cari artikel..."
               class="flex-1 px-4 py-2.5 bg-white/[0.04] border border-white/[0.08] rounded-lg text-white placeholder:text-slate-500 outline-none focus:border-blue-500/60" />
        <button type="submit" class="px-6 py-2.5 rounded-lg bg-blue-600 text-white font-semibold hover:bg-blue-500 transition-colors">Cari</button>
    </form>

    @if($articles instanceof \Illuminate\Support\Collection && $articles->isEmpty())
    <div class="text-center py-20 text-slate-500">Masukkan kata kunci untuk mencari artikel.</div>
    @else
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
        @forelse($articles as $article)
        <article class="group bg-white/[0.04] border border-white/[0.07] rounded-xl overflow-hidden hover:border-blue-500/30 hover:-translate-y-1 transition-all">
            @if($article->image_url)
            <div class="h-40 overflow-hidden">
                <img src="{{ $article->image_url }}" alt="{{ $article->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform" loading="lazy" />
            </div>
            @endif
            <div class="p-4">
                @if($article->category)
                <span class="inline-flex px-2 py-0.5 rounded-full text-[10px] font-bold border mb-2 {{ $article->category->color_class }}">{{ $article->category->name }}</span>
                @endif
                <h2 class="text-sm font-bold text-white line-clamp-3 mb-2 group-hover:text-blue-300 transition-colors">
                    <a href="{{ route('articles.show', $article->slug) }}">{{ $article->title }}</a>
                </h2>
                <div class="text-[11px] text-slate-600 flex gap-3">
                    <span>{{ $article->formatted_date }}</span>
                    <span>👁 {{ number_format($article->views_count) }}</span>
                </div>
            </div>
        </article>
        @empty
        <div class="col-span-3 py-20 text-center text-slate-500">Tidak ada artikel ditemukan untuk "<strong>{{ $q }}</strong>".</div>
        @endforelse
    </div>
    @if(method_exists($articles, 'links'))
    <div class="mt-8">{{ $articles->links() }}</div>
    @endif
    @endif
</div>
@endsection
