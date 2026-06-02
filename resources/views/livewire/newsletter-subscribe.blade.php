<div>
    @if($subscribed)
    <div class="p-3 rounded-lg bg-emerald-500/15 border border-emerald-500/25 text-emerald-400 text-xs text-center">
        ✅ {{ $message }}
    </div>
    @else
    <form wire:submit="subscribe" class="flex gap-2">
        <input wire:model="email" type="email" placeholder="email@kamu.com"
               class="flex-1 px-3 py-2 bg-white/[0.04] border border-white/[0.08] rounded-lg text-sm text-white placeholder:text-slate-500 outline-none focus:border-blue-500/50" />
        <button type="submit" class="px-3 py-2 rounded-lg bg-blue-600 text-white text-sm font-semibold hover:bg-blue-500 transition-colors">
            Daftar
        </button>
    </form>
    @error('email') <p class="text-xs text-red-400 mt-1">{{ $message }}</p> @enderror
    @endif
</div>
