<x-layouts.admin :title="$title ?? null">
    {{ $slot ?? '' }}
    @hasSection('content')
        @yield('content')
    @endif
</x-layouts.admin>
