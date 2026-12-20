@props(['status', 'erp' => false])

@php
    $enum = $status instanceof \App\Enums\StatusPesanan
        ? $status
        : \App\Enums\StatusPesanan::tryFrom((string) $status);

    $kelas = $enum ? $enum->warnaBadge() : 'bg-zinc-100 text-zinc-700 border-zinc-200';
    $label = $enum ? $enum->label() : ucfirst(str_replace('_', ' ', (string) $status));
@endphp

@if($erp)
    <span {{ $attributes->merge(['class' => "inline-flex items-center px-2.5 py-0.5 rounded-md text-xs font-medium border {$kelas}"]) }}>
        {{ $label }}
    </span>
@else
    <span {{ $attributes->merge(['class' => "inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider border shadow-sm {$kelas}"]) }}>
        <span class="w-1.5 h-1.5 rounded-full bg-current opacity-70"></span>
        <span>{{ $label }}</span>
    </span>
@endif
