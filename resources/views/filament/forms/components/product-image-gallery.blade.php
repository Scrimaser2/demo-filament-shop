@php
    $galleryId = 'product-image-gallery-'.str_replace(['.', '[', ']'], '-', $getStatePath());
@endphp

<div style="width: 100%;">
    @if ($isDisabled())
        @if ($getState())
            <img src="{{ $getState() }}" alt="Изображение товара" style="width: 88px; height: 88px; border-radius: 10px; object-fit: cover;">
        @else
            <span>Изображение не выбрано</span>
        @endif
    @else
    <button
        type="button"
        onclick="document.getElementById('{{ $galleryId }}').showModal()"
        aria-label="Открыть галерею изображений"
        style="display: flex; align-items: center; gap: 12px; padding: 0; border: 0; background: transparent; color: #e4e4e7; text-align: left; cursor: pointer;"
    >
        @if ($getState())
            <img src="{{ $getState() }}" alt="Выбранное изображение товара" style="width: 88px; height: 88px; border: 1px solid #fbbf24; border-radius: 10px; object-fit: cover;">
            <span style="font-size: 13px;">{{ basename($getState()) }} · нажмите, чтобы изменить</span>
        @else
            <span style="display: flex; width: 88px; height: 88px; align-items: center; justify-content: center; border: 1px dashed #71717a; border-radius: 10px; color: #fbbf24; font-size: 12px;">Выбрать фото</span>
            <span style="font-size: 13px;">Нажмите, чтобы открыть галерею</span>
        @endif
    </button>

    <dialog
        id="{{ $galleryId }}"
        aria-label="Галерея изображений товаров"
        onclick="if (event.target === this) this.close()"
        style="position: fixed; inset: 0; width: min(1100px, calc(100vw - 32px)); max-width: 1100px; max-height: 88vh; margin: auto; padding: 0; overflow: hidden; border: 1px solid #3f3f46; border-radius: 16px; background: #18181b; color: #f4f4f5; box-shadow: 0 24px 80px rgba(0,0,0,.65);"
    >
        <div style="display: flex; align-items: center; justify-content: space-between; gap: 16px; padding: 18px 22px; border-bottom: 1px solid #3f3f46;">
            <div>
                <h2 style="margin: 0; font-size: 18px; font-weight: 600;">Галерея изображений</h2>
                <p style="margin: 5px 0 0; color: #a1a1aa; font-size: 13px;">Нажмите на изображение, чтобы выбрать его.</p>
            </div>
            <button type="button" onclick="this.closest('dialog').close()" style="padding: 8px 12px; border: 1px solid #52525b; border-radius: 8px; background: #27272a; color: #f4f4f5; cursor: pointer;">Закрыть</button>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(150px, 1fr)); gap: 12px; max-height: calc(88vh - 90px); overflow-y: auto; padding: 18px;">
            @forelse ($images as $image)
                <label style="position: relative; display: block; cursor: pointer; overflow: hidden; border: 1px solid {{ $getState() === $image['path'] ? '#fbbf24' : '#3f3f46' }}; border-radius: 10px; background: #09090b;">
                    <input
                        type="radio"
                        name="{{ $getStatePath() }}"
                        value="{{ $image['path'] }}"
                        wire:model.live="{{ $getStatePath() }}"
                        @checked($getState() === $image['path'])
                        onchange="this.closest('dialog').close()"
                        style="position: absolute; z-index: 1; top: 8px; left: 8px; width: 18px; height: 18px; accent-color: #fbbf24;"
                    >
                    <img src="{{ $image['path'] }}" alt="{{ $image['name'] }}" loading="lazy" style="display: block; width: 100%; aspect-ratio: 1 / 1; object-fit: cover;">
                    <span style="display: block; overflow: hidden; padding: 8px; color: #e4e4e7; font-size: 12px; text-overflow: ellipsis; white-space: nowrap;">{{ $image['name'] }}</span>
                </label>
            @empty
                <p style="color: #a1a1aa;">В галерее пока нет изображений.</p>
            @endforelse
        </div>
    </dialog>

    <style>
        #{{ $galleryId }}::backdrop { background: rgba(0, 0, 0, .72); }
    </style>
    @endif
</div>
