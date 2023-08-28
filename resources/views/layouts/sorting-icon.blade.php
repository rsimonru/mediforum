<span class="inline-block w-full cursor-pointer {{ $sortBy == $vcField[1] ? 'bg-blue-100 rounded py-2 px-3' : '' }}">
    {{ $vcField[0] }}
    @if ($sortBy == $vcField[1])
        @if ($sortDirection == 'asc')
            <i class="las la-angle-up ml-1"></i>
        @else
            <i class="las la-angle-down ml-1"></i>
        @endif
    @else
        <i class="las la-sort ml-1"></i>
    @endif
</span>
