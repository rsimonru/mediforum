@props([
    'pagination', 'buttonsWidth', 'breadcrumbsWidth'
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

    @if(isset($pagination))
        <div class="flex-shrink-0 flex gap-4 mb-1 mt-auto">
            <div class="flex-grow">
                @if($pagination)
                    {{ $pagination }}
                @endif
            </div>
        </div>
    @endif
</div>
