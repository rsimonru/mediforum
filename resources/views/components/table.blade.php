<div class="overflow-x-auto h-full rounded-lg bg-white flex-shrink shadow">
    <div class="align-middle inline-block min-w-full">
        <div class="overflow-hidden border-b border-gray-200 sm:rounded-lg ">
            <table {{ $attributes->merge(['class' => 'table table-auto table_hoverable text-sm w-full divide-y divide-primary-200 bg-white']) }}>
                {{ $slot }}
            </table>
        </div>
    </div>
</div>
