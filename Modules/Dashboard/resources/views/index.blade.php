<x-layout.default>

    {{-- Page Header --}}
{{--    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">--}}
{{--        <h2 class="text-xl font-semibold">Dashboard</h2>--}}
{{--    </div>--}}



    {{-- Tasks --}}
    <div class="lg:col-span-2">
       <x-dashboard::tasks :tasks="$tasks" />
    </div>
    {{-- Shortcuts --}}
{{--    <div class="lg:col-span-2">--}}
{{--        @include('dashboard::partials.shortcuts')--}}
{{--    </div>--}}
{{--    --}}
</x-layout.default>
