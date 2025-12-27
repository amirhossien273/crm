{{-- Modules/Dashboard/Resources/views/partials/shortcuts.blade.php --}}

<div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8"
     id="shortcut-list">

    @forelse($shortcuts as $shortcut)
        <div class="panel cursor-move select-none"
             data-id="{{ $shortcut->id }}">

            <a href="{{ route($shortcut->route) }}"
               class="flex items-center gap-4">

                <div class="w-12 h-12 rounded-full bg-primary/10
                            flex items-center justify-center text-primary text-xl">
                    <i class="{{ $shortcut->icon }}"></i>
                </div>

                <div class="flex-1">
                    <h5 class="font-semibold">{{ $shortcut->title }}</h5>
                    <p class="text-xs text-gray-500">
                        Shortcut
                    </p>
                </div>

            </a>
        </div>
    @empty
        <div class="col-span-full panel text-gray-500 text-sm">
            No shortcuts available
        </div>
    @endforelse
</div>

{{-- Drag & Drop --}}
@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>

    <script>
        new Sortable(document.getElementById('shortcut-list'), {
            animation: 150,
            ghostClass: 'opacity-50',
            onEnd() {
                let order = [];

                document
                    .querySelectorAll('#shortcut-list [data-id]')
                    .forEach(el => order.push(el.dataset.id));

                fetch('{{ route("dashboard.shortcuts.order") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    },
                    body: JSON.stringify({ order })
                });
            }
        });
    </script>
@endpush
