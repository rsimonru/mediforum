@props([
    'buttonsWidth', 'breadcrumbsWidth'
])
@php
    $buttonsWidth = $buttonsWidth ?? 'lg:w-2/3';
    $breadcrumbsWidth = $breadcrumbsWidth ?? 'lg:w-2/3';
@endphp
<div class="flex flex-col gap-2 h-[calc(100vh-5.5rem)]">
    <x-buttons-bar :buttonsWidth="$buttonsWidth" :breadcrumbsWidth="$breadcrumbsWidth">
        @section('buttons')
            @yield('buttons')
        @endsection
        @section('breadcrumbs')
            @yield('breadcrumbs')
        @endsection
    </x-buttons-bar>
    {{ $slot}}
    @section('js-scripts')
        @yield('js-scripts')
    @endsection
</div>
