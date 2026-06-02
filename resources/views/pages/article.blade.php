@extends('layouts.app')

@section('title', $article->seo_title)
@section('meta_description', $article->seo_description)
@section('og_title', $article->title)
@section('og_description', $article->seo_description)
@section('og_image', $article->image_url ?? asset('images/og-default.png'))
@section('og_type', 'article')
@section('canonical', route('articles.show', $article->slug))

@push('schema')
<script type="application/ld+json">
{
  "@@context": "https://schema.org",
  "@type": "NewsArticle",
  "headline": "{{ addslashes($article->title) }}",
  "description": "{{ addslashes($article->seo_description) }}",
  "image": "{{ $article->image_url ?? asset('images/og-default.png') }}",
  "url": "{{ route('articles.show', $article->slug) }}",
  "datePublished": "{{ $article->published_at?->toIso8601String() }}",
  "dateModified": "{{ $article->updated_at->toIso8601String() }}",
  "author": {
    "@type": "{{ $article->is_ai ? 'Organization' : 'Person' }}",
    "name": "{{ $article->author?->name ?? (config('app.name') . ' AI') }}"
  },
  "publisher": {
    "@type": "NewsMediaOrganization",
    "name": "{{ config('app.name') }}",
    "url": "{{ url('/') }}"
  },
  "articleSection": "{{ $article->category?->name }}",
  "keywords": "{{ $article->tags->pluck('name')->implode(', ') }}"
}
</script>
@endpush

@section('content')

{{-- Reading Progress Bar --}}
<div class="fixed top-16 left-0 right-0 h-[3px] bg-white/[0.05] z-40">
    <div id="reading-progress"
         class="h-full w-0 bg-gradient-to-r from-blue-500 to-purple-500 transition-[width] duration-100"
         role="progressbar" aria-label="Progress membaca">
    </div>
</div>

<div class="max-w-[1280px] mx-auto px-5 py-10">
    <div class="grid grid-cols-1 xl:grid-cols-[1fr_300px] gap-10">

        {{-- ============================
             ARTICLE MAIN CONTENT
             ============================ --}}
        <article>

            {{-- Breadcrumb --}}
            <nav class="flex items-center gap-2 text-xs text-slate-600 mb-6" aria-label="Breadcrumb">
                <a href="{{ route('home') }}" class="hover:text-white transition-colors">Beranda</a>
                <span>/</span>
                @if($article->category)
                <a href="{{ route('categories.show', $article->category->slug) }}" class="hover:text-white transition-colors">{{ $article->category->name }}</a>
                <span>/</span>
                @endif
                <span class="text-slate-500 truncate max-w-[200px]">{{ Str::limit($article->title, 40) }}</span>
            </nav>

            {{-- Category + Badges --}}
            <div class="flex items-center gap-2.5 mb-5" aria-label="Kategori dan label artikel">
                @if($article->is_breaking)
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-black tracking-wider uppercase bg-red-500/20 text-red-400 border border-red-500/30 animate-pulse-slow">
                    <span class="w-1.5 h-1.5 rounded-full bg-red-400 animate-pulse"></span> BREAKING
                </span>
                @endif
                @if($article->category)
                <a href="{{ route('categories.show', $article->category->slug) }}"
                   class="inline-flex px-2.5 py-1 rounded-full text-xs font-bold border {{ $article->category->color_class }} hover:opacity-80 transition-opacity">
                    {{ $article->category->icon }} {{ $article->category->name }}
                </a>
                @endif
                @if($article->is_ai)
                <span class="inline-flex items-center gap-1 px-2 py-1 rounded-md text-[10px] font-bold bg-gradient-to-r from-purple-500/20 to-blue-500/20 text-purple-300 border border-purple-500/25">
                    🤖 AI Generated · {{ $article->ai_model_label }}
                </span>
                @endif
            </div>

            {{-- Title --}}
            <h1 class="font-serif text-3xl sm:text-4xl font-black leading-tight text-white mb-6 tracking-tight">
                {{ $article->title }}
            </h1>

            {{-- Meta Bar --}}
            <div class="flex flex-wrap items-center gap-5 p-4 rounded-xl bg-white/[0.03] border border-white/[0.07] mb-8" aria-label="Info artikel">
                {{-- Author --}}
                <div class="flex items-center gap-2.5">
                    @if($article->author)
                    <img src="{{ $article->author->avatar }}" alt="{{ $article->author->name }}"
                         class="w-8 h-8 rounded-full object-cover border border-white/10" />
                    <span class="text-sm text-slate-300">{{ $article->author->name }}</span>
                    @else
                    <div class="w-8 h-8 rounded-full bg-gradient-brand flex items-center justify-center text-xs font-bold text-white">🤖</div>
                    <span class="text-sm text-slate-300">BeritaAI Redaksi</span>
                    @endif
                </div>
                <span class="text-slate-700">|</span>
                <span class="text-sm text-slate-500 flex items-center gap-1.5">🕐 {{ $article->formatted_date }}</span>
                <span class="text-sm text-slate-500 flex items-center gap-1.5">👁 {{ number_format($article->views_count) }}</span>
                <span class="text-sm text-slate-500 flex items-center gap-1.5">⏱ {{ $article->read_time_minutes }} mnt</span>
                @if($article->source_name)
                <span class="text-sm text-slate-500 flex items-center gap-1.5">📡 Sumber: {{ $article->source_name }}</span>
                @endif
            </div>

            {{-- Cover Image --}}
            @if($article->image_url)
            <figure class="rounded-2xl overflow-hidden mb-8 relative">
                <img src="{{ $article->image_url }}"
                     alt="{{ $article->title }}"
                     class="w-full max-h-[480px] object-cover"
                     loading="eager" />
                @if($article->image_caption)
                <figcaption class="absolute bottom-0 left-0 right-0 px-5 py-3 bg-gradient-to-t from-surface/90 to-transparent text-xs text-slate-400">
                    {{ $article->image_caption }}
                </figcaption>
                @endif
            </figure>
            @endif

            {{-- Excerpt / Lead --}}
            @if($article->excerpt)
            <div class="text-lg text-slate-300 leading-relaxed font-medium border-l-4 border-blue-500 pl-5 mb-8 italic">
                {{ $article->excerpt }}
            </div>
            @endif

            {{-- Article Body --}}
            <div class="prose prose-invert prose-lg max-w-none
                        prose-headings:font-serif prose-headings:text-white
                        prose-a:text-blue-400 prose-a:underline
                        prose-blockquote:border-blue-500 prose-blockquote:bg-white/[0.03] prose-blockquote:rounded-r-xl prose-blockquote:px-5
                        prose-img:rounded-xl prose-img:shadow-card
                        prose-code:text-blue-300 prose-code:bg-white/[0.05] prose-code:px-1.5 prose-code:rounded
                        " id="article-content">
                {!! $article->content !!}
            </div>

            {{-- Tags --}}
            @if($article->tags->isNotEmpty())
            <div class="flex flex-wrap gap-2 mt-8 pt-6 border-t border-white/[0.07]" aria-label="Tag artikel">
                <span class="text-xs text-slate-500 font-medium mr-1">🏷️ Tag:</span>
                @foreach($article->tags as $tag)
                <a href="{{ route('search', ['q' => $tag->name]) }}"
                   class="px-2.5 py-1 rounded-md text-xs font-medium bg-white/[0.04] border border-white/[0.07] text-slate-400 hover:bg-white/[0.08] hover:text-white transition-colors">
                    {{ $tag->name }}
                </a>
                @endforeach
            </div>
            @endif

            {{-- Share Bar --}}
            <div class="flex flex-wrap items-center gap-3 mt-8 pt-6 border-t border-white/[0.07]" aria-label="Bagikan artikel">
                <span class="text-xs font-semibold text-slate-500">Bagikan:</span>
                <a href="https://twitter.com/intent/tweet?url={{ urlencode(route('articles.show', $article->slug)) }}&text={{ urlencode($article->title) }}"
                   target="_blank" rel="noopener"
                   class="flex items-center gap-1.5 px-3.5 py-2 rounded-lg border border-white/[0.08] bg-white/[0.04] text-sm font-semibold text-slate-300 hover:bg-white/[0.08] hover:text-white transition-all">
                    𝕏 Twitter
                </a>
                <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(route('articles.show', $article->slug)) }}"
                   target="_blank" rel="noopener"
                   class="flex items-center gap-1.5 px-3.5 py-2 rounded-lg border border-white/[0.08] bg-white/[0.04] text-sm font-semibold text-slate-300 hover:bg-blue-600/30 hover:border-blue-500/30 hover:text-white transition-all">
                    Facebook
                </a>
                <a href="https://wa.me/?text={{ urlencode($article->title . ' ' . route('articles.show', $article->slug)) }}"
                   target="_blank" rel="noopener"
                   class="flex items-center gap-1.5 px-3.5 py-2 rounded-lg border border-white/[0.08] bg-white/[0.04] text-sm font-semibold text-slate-300 hover:bg-emerald-600/30 hover:border-emerald-500/30 hover:text-white transition-all">
                    WhatsApp
                </a>
                <button onclick="navigator.clipboard.writeText('{{ route('articles.show', $article->slug) }}').then(() => showToast('✅ Link disalin!', ''))"
                        class="flex items-center gap-1.5 px-3.5 py-2 rounded-lg border border-white/[0.08] bg-white/[0.04] text-sm font-semibold text-slate-300 hover:bg-white/[0.08] hover:text-white transition-all">
                    🔗 Salin Link
                </button>
            </div>

            {{-- Prev / Next Navigation --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mt-10" aria-label="Navigasi artikel">
                @if($previous)
                <a href="{{ route('articles.show', $previous->slug) }}"
                   class="group flex items-center gap-3 p-4 rounded-xl border border-white/[0.07] bg-white/[0.02] hover:bg-white/[0.05] hover:border-blue-500/25 transition-all">
                    <span class="text-2xl text-slate-600 group-hover:text-blue-400 transition-colors">←</span>
                    <div class="min-w-0">
                        <div class="text-xs text-slate-600 mb-1">Artikel Sebelumnya</div>
                        <div class="text-sm font-bold text-slate-300 group-hover:text-white transition-colors line-clamp-2">{{ $previous->title }}</div>
                    </div>
                </a>
                @endif
                @if($next)
                <a href="{{ route('articles.show', $next->slug) }}"
                   class="group flex items-center gap-3 p-4 rounded-xl border border-white/[0.07] bg-white/[0.02] hover:bg-white/[0.05] hover:border-blue-500/25 transition-all text-right justify-end sm:col-start-2">
                    <div class="min-w-0">
                        <div class="text-xs text-slate-600 mb-1">Artikel Berikutnya</div>
                        <div class="text-sm font-bold text-slate-300 group-hover:text-white transition-colors line-clamp-2">{{ $next->title }}</div>
                    </div>
                    <span class="text-2xl text-slate-600 group-hover:text-blue-400 transition-colors flex-shrink-0">→</span>
                </a>
                @endif
            </div>

            {{-- Related Articles --}}
            @if($related->isNotEmpty())
            <section class="mt-12" aria-label="Artikel terkait">
                <h2 class="font-serif text-2xl font-black text-white mb-6 flex items-center gap-3">
                    <span class="w-1 h-7 bg-gradient-brand rounded-full inline-block"></span>
                    Artikel Terkait
                </h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    @foreach($related as $rel)
                    <article class="group bg-white/[0.03] border border-white/[0.07] rounded-xl overflow-hidden hover:border-blue-500/25 hover:-translate-y-1 transition-all duration-250">
                        @if($rel->image_url)
                        <div class="h-36 overflow-hidden">
                            <img src="{{ $rel->image_url }}" alt="{{ $rel->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-400" loading="lazy" />
                        </div>
                        @endif
                        <div class="p-4">
                            @if($rel->category)
                            <span class="inline-flex px-2 py-0.5 rounded-full text-[10px] font-bold border mb-2 {{ $rel->category->color_class }}">{{ $rel->category->name }}</span>
                            @endif
                            <h3 class="text-sm font-bold text-white leading-snug line-clamp-2 mb-2 group-hover:text-blue-300 transition-colors">
                                <a href="{{ route('articles.show', $rel->slug) }}">{{ $rel->title }}</a>
                            </h3>
                            <div class="text-xs text-slate-600">{{ $rel->formatted_date }} · {{ $rel->read_time_minutes }} mnt</div>
                        </div>
                    </article>
                    @endforeach
                </div>
            </section>
            @endif

        </article>

        {{-- SIDEBAR --}}
        <aside class="flex flex-col gap-5" aria-label="Sidebar artikel">
            @include('partials.sidebar-trending')
            @include('partials.sidebar-newsletter')
        </aside>
    </div>
</div>

@endsection

@push('scripts')
<script>
// Reading progress bar
const progressBar = document.getElementById('reading-progress');
const articleContent = document.getElementById('article-content');

if (progressBar && articleContent) {
    window.addEventListener('scroll', () => {
        const contentTop    = articleContent.offsetTop;
        const contentHeight = articleContent.offsetHeight;
        const scrollTop     = window.scrollY - contentTop;
        const scrollableHeight = contentHeight - window.innerHeight;
        const progress = Math.min(Math.max(scrollTop / scrollableHeight, 0), 1);
        progressBar.style.width = (progress * 100) + '%';
    });
}
</script>
@endpush
