@props([
    'name',
    'title' => '',
    'description' => null,
    'width' => 'max-w-3xl',
])

<div id="{{ $name }}" class="app-modal" hidden>
    <div class="app-modal-backdrop" data-modal-close></div>

    <div class="app-modal-panel {{ $width }}" role="dialog" aria-modal="true" aria-labelledby="{{ $name }}-title">
        <div class="app-modal-head">
            <div class="min-w-0">
                <h3 id="{{ $name }}-title" class="app-modal-title">{{ $title }}</h3>
                @if($description)
                    <p class="app-modal-desc">{{ $description }}</p>
                @endif
            </div>
            <button type="button" class="app-modal-x" data-modal-close aria-label="Tutup dialog">&times;</button>
        </div>

        <div class="app-modal-body">
            {{ $slot }}
        </div>
    </div>
</div>
