<div>
    {{-- NEW ARTICLE TOAST BANNER --}}
    @if($newArticleAvailable)
    <div class="flex items-center justify-between p-3.5 rounded-xl bg-blue-500/15 border border-blue-500/30 mb-5 animate-fade-up">
        <div class="flex items-center gap-2 text-sm text-blue-300">
            <span class="animate-pulse">⚡</span>
            <span><strong>{{ $newArticleCount }}</strong> artikel baru tersedia!</span>
        </div>
        <button wire:click="loadNewArticles"
                class="flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-blue-500 text-white text-xs font-bold hover:bg-blue-400 transition-colors">
            Muat Sekarang ↑
        </button>
    </div>
    @endif

    {{-- CATEGORY FILTER TABS --}}
    <div class="flex items-center gap-2 flex-wrap mb-6" role="tablist" aria-label="Filter kategori berita">
        <button wire:click="setCategory('semua')"
                role="tab"
                :aria-selected="{{ $activeCategory === 'semua' ? 'true' : 'false' }}"
                class="px-4 py-2 rounded-full text-sm font-semibold border transition-all duration-150
                    {{ $activeCategory === 'semua'
                        ? 'bg-blue-500 border-blue-500 text-white shadow-glow-blue'
                        : 'bg-white/[0.04] border-white/[0.08] text-slate-400 hover:text-white hover:bg-white/[0.07]' }}">
            Semua
        </button>
        @foreach($categories as $cat)
        <button wire:click="setCategory('{{ $cat->slug }}')"
                role="tab"
                aria-selected="{{ $activeCategory === $cat->slug ? 'true' : 'false' }}"
                class="px-4 py-2 rounded-full text-sm font-semibold border transition-all duration-150
                    {{ $activeCategory === $cat->slug
                        ? 'bg-blue-500 border-blue-500 text-white shadow-glow-blue'
                        : 'bg-white/[0.04] border-white/[0.08] text-slate-400 hover:text-white hover:bg-white/[0.07]' }}">
            {{ $cat->icon }} {{ $cat->name }}
        </button>
        @endforeach
    </div>

    {{-- SORT + FILTER BAR --}}
    <div class="flex items-center justify-between mb-5">
        {{-- Section Title --}}
        <h2 class="font-serif text-xl font-black text-white flex items-center gap-3">
            <span class="w-1 h-6 bg-gradient-brand rounded-full inline-block"></span>
            Berita Terkini
        </h2>
        <div class="flex items-center gap-2">
            {{-- AI Filter --}}
            <button wire:click="toggleAiFilter"
                    class="flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-bold border transition-all duration-150
                        {{ $showAiOnly
                            ? 'bg-purple-500/20 border-purple-500/40 text-purple-300'
                            : 'bg-white/[0.04] border-white/[0.08] text-slate-400 hover:text-white' }}">
                🤖 {{ $showAiOnly ? 'AI Only ✓' : 'Semua Sumber' }}
            </button>

            {{-- Sort --}}
            <select wire:model.live="sortBy"
                    class="text-xs px-3 py-1.5 rounded-lg bg-white/[0.04] border border-white/[0.08] text-slate-300 outline-none focus:border-blue-500/50 cursor-pointer"
                    aria-label="Urutkan berdasarkan">
                <option value="latest">Terbaru</option>
                <option value="most_viewed">Terpopuler (30 hari)</option>
                <option value="trending">Trending (7 hari)</option>
            </select>
        </div>
    </div>

    {{-- NEWS GRID --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5" aria-label="Daftar artikel">
        @forelse($articles as $article)
        <article
            class="group flex flex-col bg-white/[0.04] border border-white/[0.07] rounded-xl overflow-hidden
                   hover:border-blue-500/30 hover:-translate-y-1 hover:shadow-card transition-all duration-250 animate-fade-up">

            {{-- Image --}}
            <div class="relative h-44 overflow-hidden flex-shrink-0">
                @if($article->image_url)
                <img src="{{ $article->image_url }}"
                     alt="{{ $article->title }}"
                     class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-450"
                     loading="lazy" />
                @else
                <div class="w-full h-full bg-gradient-to-br from-surface-300 to-surface-400 flex items-center justify-center text-5xl opacity-20">
                    {{ $article->category?->icon ?? '📰' }}
                </div>
                @endif
                <div class="absolute inset-0 bg-gradient-to-t from-surface/80 to-transparent" aria-hidden="true"></div>

                {{-- Category badge --}}
                @if($article->category)
                <div class="absolute top-3 left-3">
                    <span class="inline-flex px-2 py-0.5 rounded-full text-[10px] font-bold border {{ $article->category->color_class }}">
                        {{ $article->category->icon }} {{ $article->category->name }}
                    </span>
                </div>
                @endif

                {{-- AI badge --}}
                @if($article->is_ai)
                <div class="absolute top-3 right-3">
                    <span class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded-md text-[10px] font-bold bg-purple-500/25 text-purple-300 border border-purple-500/30 backdrop-blur-sm">
                        🤖 AI
                    </span>
                </div>
                @endif
            </div>

            {{-- Body --}}
            <div class="flex flex-col flex-1 p-4 pb-5">
                <h3 class="text-sm font-bold leading-snug text-white line-clamp-3 mb-2.5 group-hover:text-blue-200 transition-colors">
                    <a href="{{ route('articles.show', $article->slug) }}">{{ $article->title }}</a>
                </h3>
                <p class="text-xs text-slate-500 leading-relaxed line-clamp-2 flex-1 mb-3.5">{{ $article->excerpt }}</p>

                {{-- Footer --}}
                <div class="flex items-center justify-between pt-3 border-t border-white/[0.07] text-[11px] text-slate-600">
                    <div class="flex items-center gap-3">
                        <span class="flex items-center gap-1">⏱ {{ $article->read_time_minutes }}m</span>
                        <span class="flex items-center gap-1">🕐 {{ $article->formatted_date }}</span>
                        <span class="flex items-center gap-1">👁 {{ number_format($article->views_count) }}</span>
                    </div>
                    <div class="flex gap-1.5">
                        <button class="w-7 h-7 rounded-md bg-white/[0.03] border border-white/[0.07] flex items-center justify-center hover:bg-white/[0.08] hover:text-blue-400 transition-all text-xs"
                                aria-label="Bagikan" title="Bagikan">📤</button>
                        <button class="w-7 h-7 rounded-md bg-white/[0.03] border border-white/[0.07] flex items-center justify-center hover:bg-white/[0.08] hover:text-amber-400 transition-all text-xs"
                                aria-label="Simpan" title="Simpan">🔖</button>
                    </div>
                </div>
            </div>
        </article>
        @empty
        <div class="col-span-3 py-20 text-center">
            <div class="text-5xl mb-4 opacity-30">📭</div>
            <div class="text-slate-500 font-medium">Tidak ada artikel ditemukan.</div>
            <button wire:click="setCategory('semua')" class="mt-4 text-sm text-blue-400 hover:underline">
                Tampilkan semua artikel
            </button>
        </div>
        @endforelse
    </div>

    {{-- PAGINATION --}}
    <div class="mt-8">
        {{ $articles->links() }}
    </div>

    {{-- Livewire loading indicator --}}
    <div wire:loading class="fixed inset-0 bg-surface/60 backdrop-blur-sm z-50 flex items-center justify-center">
        <div class="flex items-center gap-3 px-5 py-3.5 rounded-xl bg-surface-100 border border-white/[0.08] shadow-card-hover">
            <svg class="animate-spin w-5 h-5 text-blue-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
            </svg>
            <span class="text-sm font-medium text-slate-300">Memuat berita...</span>
        </div>
    </div>
</div>
