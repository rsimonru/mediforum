@php
    $noText = (empty(trim($slot->toHtml()))) ? true:false;
    $type = $attributes->get('type');
    $type = empty($type) ? 'button' : $type;
    $icon = $attributes->get('icon');
    $hideText = isset($hideText) ? $hideText : false;

    $default_color = 'bg-primary-800 hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:ring-indigo-500';
    $common_class = 'inline-flex items-center border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest focus:outline-none focus:ring-2 focus:ring-offset-2 transition ease-in-out duration-150';
    $margin_class = ($type == "breadcrumb") ? "px-2 py-2 h-6" : "px-4 py-2 h-8";
    $color = $attributes->get('color');
    if ($color == 'success') {
        $class = $common_class . ' ' .$margin_class . ' ' . 'bg-green-800 hover:bg-green-700 focus:bg-green-700 active:bg-green-900 focus:ring-green-500';
    } elseif ($color == 'danger') {
        $class = $common_class . ' ' .$margin_class . ' ' . 'bg-red-800 hover:bg-red-700 focus:bg-red-700 active:bg-red-900 focus:ring-red-500';
    } else {
        $class = $common_class . ' ' .$margin_class . ' ' . $default_color;
    }
@endphp
@if($type == "a")
<a {{ $attributes->merge(['type' => 'submit', 'class' => $class]) }}>
    <x-icons :icon="$icon" :noText="$noText" class='fa-xl py-1'></x-icons>
    @if($hideText)
        @if (!$noText)
            <span class="hidden lg:block ml-2">{{ $slot }}</span>
        @endif
    @else
        <span class="{{ ($noText) ? '':'ml-2'}}">{{ $slot }}</span>
    @endif
</a>
@elseif($type == "breadcrumb")
<a {{ $attributes->merge(['type' => 'submit', 'class' => $class]) }}>
    <span>{{ $slot }}</span>
</a>
@else
<button {{ $attributes->merge(['type' => 'submit', 'class' => $class]) }}>
    @if($attributes->wire('click')->value())
        <div wire:loading.remove wire:target="{{ $attributes->wire('click')->value() }}">
            <x-icons :icon="$icon" :noText="$noText" class='fa-xl py-1'></x-icons>
        </div>
        <div wire:loading wire:target="{{ $attributes->wire('click')->value() }}">
            <i class="fas fa-circle-notch fa-spin mr-2"></i>
        </div>
    @else
        <x-icons :icon="$icon" :noText="$noText" class='fa-xl py-1'></x-icons>
    @endif
    @if($hideText)
        @if (!$noText)
        <span class="hidden lg:block ml-2">{{ $slot }}</span>
        @endif
    @else
        <span class="ml-2">{{ $slot }}</span>
    @endif
</button>
@endif
