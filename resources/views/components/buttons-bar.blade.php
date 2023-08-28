@props([
    'buttonsWidth', 'breadcrumbsWidth'
])
@php
    $buttonsWidth = $buttonsWidth ?? 'lg:w-2/3';
    $breadcrumbsWidth = $breadcrumbsWidth ?? 'lg:w-2/3';
@endphp
<div class="flex md:flex-row flex-col md:flex-nowrap flex-wrap w-full">
    <div class="flex {{ $breadcrumbsWidth }} w-full md:mb-0 mb-2">
        <ul class="flex flex-row w-full items-center justify-start text-sm font-medium">
            <li class="flex"><x-button type="breadcrumb" href="/" icon="home"><i class="fa fa-home"></i></x-button></li>
            <li class="flex las la-braille"></li>
            @yield('breadcrumbs')
        </ul>
    </div>
    <div class="flex {{ $buttonsWidth }} gap-x-2 items-center justify-end w-full">
        @yield('buttons')
    </div>
</div>
