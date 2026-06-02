@extends('layouts.app')

@section('title', 'BeritaAI — Portal Berita Real-Time Bertenaga AI')
@section('meta_description', 'Portal berita terkini, real-time, dan bertenaga kecerdasan buatan. Berita terpercaya dari berbagai sumber, diproses dan dikurasi oleh AI.')

@push('schema')
<script type="application/ld+json">
{
  "@@context": "https://schema.org",
  "@type": "NewsMediaOrganization",
  "name": "{{ config('app.name') }}",
  "url": "{{ url('/') }}",
  "description": "Portal berita real-time bertenaga kecerdasan buatan"
}
</script>
@endpush

@section('content')

{{-- ============================
     BREAKING NEWS TICKER
     ============================ --}}
@if($breaking)
<div class="bg-gradient-to-r from-red-600 to-red-700 overflow-hidden" role="marquee" aria-label="Berita terkini berjalan">
    <div class="max-w-[1280px] mx-auto flex items-center">
        <div class="flex-shrink-0 px-5 py-2 flex items-center gap-2 bg-black/20 text-white text-xs font-black tracking-widest uppercase">
            <span class="w-2 h-2 rounded-full bg-white animate-pulse-slow inline-block"></span>
            BREAKING
        </div>
        <div class="overflow-hidden flex-1">
            <div class="animate-ticker inline-block whitespace-nowrap py-2 text-white text-sm font-semibold">
                <a href="{{ route('articles.show', $breaking->slug) }}" class="px-10 hover:underline">
                    {{ $breaking->title }}
                </a>
                @foreach(\App\Models\Article::published()->breaking()->take(5)->get() as $b)
                <span class="px-4 opacity-50">•</span>
                <a href="{{ route('articles.show', $b->slug) }}" class="px-4 hover:underline opacity-90">
                    {{ $b->title }}
                </a>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endif

{{-- ============================
     HERO SECTION
     ============================ --}}
<section class="relative min-h-[85vh] flex flex-col justify-end pb-14 pt-24 overflow-hidden" aria-label="Berita Utama">

    {{-- Background --}}
    <div class="absolute inset-0 bg-gradient-dark" aria-hidden="true"></div>
    @if(isset($heroArticles[0]) && $heroArticles[0]->image_url)
    <div class="absolute inset-0 bg-cover bg-center opacity-30" style="background-image: url('{{ $heroArticles[0]->image_url }}')" aria-hidden="true"></div>
    @endif
    <div class="absolute inset-0 bg-gradient-to-b from-transparent via-surface/60 to-surface" aria-hidden="true"></div>

    <div class="relative z-10 max-w-[1280px] mx-auto px-5 w-full">
        <div class="grid grid-cols-1 lg:grid-cols-[1fr_320px] gap-5 items-end">

            {{-- MAIN HERO ARTICLE --}}
            @if($heroArticles->isNotEmpty())
            @php $mainArticle = $heroArticles->first(); @endphp
            <article class="group bg-surface/60 backdrop-blur-md border border-white/[0.07] rounded-2xl overflow-hidden hover:border-blue-500/30 transition-all duration-300 animate-fade-up">
                <div class="relative h-72 sm:h-96 overflow-hidden">
                    @if($mainArticle->image_url)
                    <img src="{{ $mainArticle->image_url }}"
                         alt="{{ $mainArticle->title }}"
                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                         loading="eager" />
                    @else
                    <div class="w-full h-full bg-gradient-to-br from-surface-300 to-surface-400 flex items-center justify-center text-7xl opacity-20">📰</div>
                    @endif
                    <div class="absolute inset-0 bg-gradient-to-t from-surface via-surface/50 to-transparent" aria-hidden="true"></div>
                </div>
                <div class="p-7 lg:p-8">
                    <div class="flex items-center gap-2.5 mb-4">
                        @if($mainArticle->is_breaking)
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-black tracking-wider uppercase bg-red-500/20 text-red-400 border border-red-500/30 animate-pulse-slow">
                            <span class="w-1.5 h-1.5 rounded-full bg-red-400 inline-block animate-pulse"></span>
                            LIVE
                        </span>
                        @endif
                        @if($mainArticle->category)
                        <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-bold border {{ $mainArticle->category->color_class }}">
                            {{ $mainArticle->category->icon }} {{ $mainArticle->category->name }}
                        </span>
                        @endif
                        @if($mainArticle->is_ai)
                        <span class="inline-flex items-center gap-1 px-2 py-1 rounded-md text-[10px] font-bold bg-gradient-to-r from-purple-500/20 to-blue-500/20 text-purple-300 border border-purple-500/25">
                            🤖 AI
                        </span>
                        @endif
                    </div>
                    <h1 class="font-serif text-2xl sm:text-3xl lg:text-4xl font-black leading-tight mb-4 text-white">
                        <a href="{{ route('articles.show', $mainArticle->slug) }}" class="hover:text-blue-300 transition-colors">
                            {{ $mainArticle->title }}
                        </a>
                    </h1>
                    <p class="text-slate-400 text-sm sm:text-base leading-relaxed mb-5 line-clamp-2">{{ $mainArticle->excerpt }}</p>
                    <div class="flex items-center gap-5 text-xs text-slate-500 flex-wrap">
                        <span class="flex items-center gap-1.5">🤖 {{ $mainArticle->author?->name ?? 'BeritaAI Redaksi' }}</span>
                        <span class="flex items-center gap-1.5">🕐 {{ $mainArticle->formatted_date }}</span>
                        <span class="flex items-center gap-1.5">👁 {{ number_format($mainArticle->views_count) }} views</span>
                        <span class="flex items-center gap-1.5">⏱ {{ $mainArticle->read_time_minutes }} mnt baca</span>
                    </div>
                </div>
            </article>
            @endif

            {{-- HERO SIDEBAR --}}
            <div class="flex flex-col gap-3.5" aria-label="Berita pilihan">
                @foreach($heroArticles->skip(1)->take(3) as $sideArticle)
                <article class="group bg-white/[0.04] border border-white/[0.07] rounded-xl overflow-hidden hover:bg-white/[0.07] hover:border-blue-500/25 hover:translate-x-1 transition-all duration-250">
                    @if($sideArticle->image_url)
                    <div class="h-32 overflow-hidden">
                        <img src="{{ $sideArticle->image_url }}"
                             alt="{{ $sideArticle->title }}"
                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-400"
                             loading="lazy" />
                    </div>
                    @endif
                    <div class="p-4">
                        @if($sideArticle->category)
                        <div class="mb-2">
                            <span class="inline-flex px-2 py-0.5 rounded-full text-[10px] font-bold border {{ $sideArticle->category->color_class }}">
                                {{ $sideArticle->category->name }}
                            </span>
                        </div>
                        @endif
                        <h2 class="text-sm font-bold leading-snug text-white line-clamp-2 mb-2">
                            <a href="{{ route('articles.show', $sideArticle->slug) }}" class="hover:text-blue-300 transition-colors">
                                {{ $sideArticle->title }}
                            </a>
                        </h2>
                        <div class="text-xs text-slate-600 flex gap-2">
                            <span>{{ $sideArticle->category?->name }}</span>
                            <span>{{ $sideArticle->formatted_date }}</span>
                        </div>
                    </div>
                </article>
                @endforeach
            </div>

        </div>
    </div>
</section>

{{-- ============================
     MAIN CONTENT AREA
     ============================ --}}
<main class="max-w-[1280px] mx-auto px-5 py-10">

    {{-- STATS BAR --}}
    <div class="flex flex-wrap items-center gap-8 p-5 bg-white/[0.03] border border-white/[0.07] rounded-xl mb-8" role="complementary" aria-label="Statistik portal hari ini">
        <div class="flex items-center gap-3">
            <span class="text-xl">📰</span>
            <div>
                <div class="text-xl font-black text-white" x-data="counter({{ $stats['total_articles'] }})" x-init="start()" x-text="formatted()">{{ number_format($stats['total_articles']) }}</div>
                <div class="text-xs text-slate-600">Artikel Hari Ini</div>
            </div>
        </div>
        <div class="flex items-center gap-3">
            <span class="text-xl">🤖</span>
            <div>
                <div class="text-xl font-black text-white" x-data="counter({{ $stats['ai_articles'] }})" x-init="start()" x-text="formatted()">{{ number_format($stats['ai_articles']) }}</div>
                <div class="text-xs text-slate-600">Dibuat AI</div>
            </div>
        </div>
        <div class="flex items-center gap-3">
            <span class="text-xl">✍️</span>
            <div>
                <div class="text-xl font-black text-white" x-data="counter({{ $stats['human_articles'] }})" x-init="start()" x-text="formatted()">{{ number_format($stats['human_articles']) }}</div>
                <div class="text-xs text-slate-600">Jurnalis</div>
            </div>
        </div>
        <div class="ml-auto">
            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-bold bg-emerald-500/15 text-emerald-400 border border-emerald-500/25">
                <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                Sistem Normal
            </span>
        </div>
    </div>

    {{-- TWO COLUMN LAYOUT --}}
    <div class="grid grid-cols-1 xl:grid-cols-[1fr_300px] gap-8">

        {{-- MAIN COLUMN --}}
        <section aria-label="Daftar berita">

            {{-- LiveWire News Grid (handles filtering, pagination, real-time) --}}
            <livewire:news-grid />

        </section>

        {{-- SIDEBAR --}}
        <aside class="flex flex-col gap-5" aria-label="Konten sampingan">

            {{-- AI Insights --}}
            <div class="p-5 rounded-xl bg-gradient-to-br from-purple-500/10 to-blue-500/[0.06] border border-purple-500/20">
                <div class="flex items-center gap-2.5 mb-4">
                    <span class="text-xl animate-float">🤖</span>
                    <div>
                        <div class="font-bold text-sm text-white">AI Insight</div>
                        <div class="text-xs text-slate-500">Rekomendasi cerdas untuk Anda</div>
                    </div>
                </div>
                <div class="text-xs text-slate-400 leading-relaxed p-3 rounded-lg bg-white/[0.04] border border-purple-500/10 mb-3">
                    📊 <strong class="text-blue-300">Tren hari ini:</strong> Topik tentang AI generatif naik +340% dalam 24 jam terakhir.
                </div>
                <div class="text-xs text-slate-400 leading-relaxed p-3 rounded-lg bg-white/[0.04] border border-purple-500/10">
                    🔥 <strong class="text-amber-300">Viral:</strong> Artikel tentang ekonomi Indonesia mendapat 89K+ views hari ini.
                </div>
            </div>

            {{-- Trending Widget --}}
            <div class="bg-surface-100 border border-white/[0.07] rounded-xl p-5">
                <div class="font-bold text-sm text-white mb-5 pb-3 border-b border-white/[0.07] flex items-center gap-2">
                    🔥 Trending Sekarang
                </div>
                <div class="flex flex-col gap-3" aria-label="Artikel trending">
                    @foreach($trendingArticles as $i => $trending)
                    <div class="flex gap-3 items-start p-2.5 rounded-lg hover:bg-white/[0.04] cursor-pointer transition-colors">
                        <div class="font-serif text-2xl font-black w-7 flex-shrink-0 leading-none
                            {{ $i === 0 ? 'text-blue-500' : ($i === 1 ? 'text-purple-500' : ($i === 2 ? 'text-emerald-500' : 'text-slate-600')) }}">
                            {{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}
                        </div>
                        <div>
                            <div class="text-sm font-bold text-white leading-snug mb-1 line-clamp-2">
                                <a href="{{ route('articles.show', $trending->slug) }}" class="hover:text-blue-300 transition-colors">
                                    {{ $trending->title }}
                                </a>
                            </div>
                            <div class="text-xs text-slate-600">{{ number_format($trending->views_count) }} views · {{ $trending->category?->name }}</div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            {{-- Popular Bento --}}
            <div class="bg-surface-100 border border-white/[0.07] rounded-xl p-5">
                <div class="font-bold text-sm text-white mb-4 pb-3 border-b border-white/[0.07]">
                    ⭐ Paling Populer
                </div>
                <div class="flex flex-col gap-3">
                    @foreach($popularArticles->take(3) as $pop)
                    <a href="{{ route('articles.show', $pop->slug) }}" class="flex gap-3 items-center group">
                        @if($pop->image_url)
                        <div class="w-16 h-12 rounded-lg overflow-hidden flex-shrink-0">
                            <img src="{{ $pop->image_url }}" alt="{{ $pop->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform" loading="lazy" />
                        </div>
                        @endif
                        <div>
                            <div class="text-xs font-bold text-slate-300 group-hover:text-white line-clamp-2 transition-colors leading-snug">{{ $pop->title }}</div>
                            <div class="text-[10px] text-slate-600 mt-1">👁 {{ number_format($pop->views_count) }}</div>
                        </div>
                    </a>
                    @endforeach
                </div>
            </div>

            {{-- Newsletter Widget --}}
            <div class="bg-surface-100 border border-white/[0.07] rounded-xl p-5">
                <div class="font-bold text-sm text-white mb-2">📧 Newsletter Harian</div>
                <p class="text-xs text-slate-500 leading-relaxed mb-4">Ringkasan AI dari 10 berita penting langsung di inbox Anda setiap pagi.</p>
                <livewire:newsletter-subscribe />
            </div>

        </aside>

    </div>{{-- end two column --}}

</main>{{-- end main --}}

@endsection

@push('scripts')
<script>
// Real-time new article notification via custom event (dispatched from Livewire/Echo)
document.addEventListener('DOMContentLoaded', function () {
    // Counter animations are already handled in app.js Alpine.data('counter')
    // This block is reserved for page-specific scripts
});
</script>
@endpush
