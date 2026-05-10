@php
    $types = [
        'success' => ['bg' => '#E9F2EE', 'text' => '#184D39', 'border' => '#59EEB6'],
        'error' => ['bg' => '#FEF2F2', 'text' => '#991B1B', 'border' => '#FCA5A5'],
        'warning' => ['bg' => '#FFFBEB', 'text' => '#92400E', 'border' => '#FCD34D'],
        'info' => ['bg' => '#ECFEFF', 'text' => '#155E75', 'border' => '#67E8F9'],
    ];
@endphp

<div class="fixed right-4 top-4 z-[9999] flex w-full max-w-md flex-col gap-3">
    @foreach($types as $type => $style)
        @if(session($type))
            <div
                class="flash-item rounded-2xl border px-5 py-4 shadow-xl"
                style="background: {{ $style['bg'] }}; color: {{ $style['text'] }}; border-color: {{ $style['border'] }};"
            >
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <p class="font-bold capitalize">{{ $type }}</p>
                        <p class="mt-1 text-sm leading-6">{{ session($type) }}</p>
                    </div>

                    <button type="button" class="text-lg font-bold leading-none" onclick="this.parentElement.parentElement.remove()">
                        ×
                    </button>
                </div>
            </div>
        @endif
    @endforeach
</div>

<script>
    setTimeout(() => {
        document.querySelectorAll('.flash-item').forEach(el => {
            el.style.transition = 'all .4s ease';
            el.style.opacity = '0';
            el.style.transform = 'translateY(-10px)';
            setTimeout(() => el.remove(), 400);
        });
    }, 4000);
</script>