@props(['judul', 'nilai', 'subteks' => null, 'aksen' => 'cokelat'])

@php
    $warnaSubteks = match ($aksen) {
        'merah' => 'text-rose-600',
        'hijau' => 'text-emerald-700',
        default => 'text-zinc-500',
    };
@endphp

<div class="bg-white rounded-xl border border-zinc-200/90 p-5 shadow-[0_1px_2px_rgba(0,0,0,0.03)]">
    <p class="text-[13px] font-medium text-zinc-500 leading-snug">{{ $judul }}</p>
    <p class="text-2xl font-semibold text-zinc-900 tracking-tight tabular-nums mt-1.5">{{ $nilai }}</p>
    @if($subteks)
        <p class="text-xs font-medium {{ $warnaSubteks }} mt-2 leading-relaxed">{{ $subteks }}</p>
    @endif
</div>
