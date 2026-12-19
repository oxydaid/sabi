@props(['judul'])

{{-- Pengganti papan bergambar di HP mendatar: tulisan di dalam gambar ikut mengecil sampai tak terbaca. --}}
<section {{ $attributes->class("max-h-full min-h-0 overflow-y-auto rounded-2xl border-4 border-[#3B2A24] bg-[#5D4632] px-4 py-3 text-[#FFF8D6] font-['Jua']") }}>
    <h2 class="mb-1.5 text-center text-lg leading-tight">{{ $judul }}</h2>
    <div class="text-base leading-snug">{{ $slot }}</div>
</section>
