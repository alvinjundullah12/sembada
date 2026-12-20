@props([
    'variant' => 'dark',
])

@php
    $initialTimestamp = \Carbon\Carbon::now('Asia/Jakarta')->locale('id')->translatedFormat('l, d M Y • H.i.s') . ' WIB';
    $textClass = $variant === 'light'
        ? 'text-zinc-600 bg-zinc-50 border border-zinc-200/80 px-2.5 py-1 rounded-lg'
        : 'text-zinc-300';
@endphp

<div
    x-data="{
        teks: @js($initialTimestamp),
        perbarui() {
            const now = new Date();
            const tanggal = new Intl.DateTimeFormat('id-ID', {
                timeZone: 'Asia/Jakarta',
                weekday: 'long',
                day: '2-digit',
                month: 'short',
                year: 'numeric',
            }).format(now);
            const waktu = new Intl.DateTimeFormat('id-ID', {
                timeZone: 'Asia/Jakarta',
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit',
                hour12: false,
            }).format(now).replace(/:/g, '.');
            this.teks = `${tanggal} • ${waktu} WIB`;
        },
        init() {
            this.perbarui();
            this._timer = setInterval(() => this.perbarui(), 1000);
        },
        destroy() {
            if (this._timer) clearInterval(this._timer);
        }
    }"
    {{ $attributes->merge(['class' => 'hidden md:inline-flex items-center text-xs font-medium tabular-nums whitespace-nowrap ' . $textClass]) }}
    title="Waktu Server / Operasional (WIB)"
>
    <span x-text="teks">{{ $initialTimestamp }}</span>
</div>
