@php
    $galleryId = 'product-image-gallery-'.str_replace(['.', '[', ']'], '-', $getStatePath());
    $selectedImages = array_values(array_unique(array_filter((array) $getState())));
@endphp

<div
    x-data="{
        selectedImages: $wire.entangle(@js($getStatePath())).live,
        mainImage: $wire.entangle(@js($mainImageStatePath)).live,
        draftImages: [],
        openGallery() {
            this.draftImages = [...(this.selectedImages ?? [])];
            document.getElementById(@js($galleryId)).showModal();
        },
        toggleDraftImage(path, checked) {
            const images = new Set(this.draftImages ?? []);
            if (checked) {
                images.add(path);
            } else {
                images.delete(path);
            }
            this.draftImages = Array.from(images);
        },
        applyGallerySelection() {
            this.selectedImages = [...(this.draftImages ?? [])];
            if (! this.selectedImages.includes(this.mainImage)) {
                this.mainImage = this.selectedImages[0] ?? null;
            }
            document.getElementById(@js($galleryId)).close();
        },
        setMainImage(path) {
            if (! (this.selectedImages ?? []).includes(path)) {
                this.selectedImages = [...(this.selectedImages ?? []), path];
            }
            this.mainImage = path;
        },
    }"
    style="width: 100%;"
>
    <div style="display: flex; align-items: center; gap: 16px;">
        <div style="display: grid; width: 112px; height: 112px; flex: 0 0 112px; place-items: center; overflow: hidden; border: 1px solid #52525b; border-radius: 10px; background: #09090b;">
            <template x-if="mainImage">
                <img :src="mainImage" alt="Главное изображение товара" style="width: 100%; height: 100%; object-fit: cover;">
            </template>
            <span x-show="!mainImage" style="padding: 8px; color: #a1a1aa; font-size: 12px; text-align: center;">Главное фото не выбрано</span>
        </div>
        <div style="display: flex; min-width: 0; flex-direction: column; align-items: flex-start; gap: 8px;">
            <span style="color: #a1a1aa; font-size: 12px;">Главное изображение</span>
            <span x-show="mainImage" x-text="mainImage?.split('/').pop()" style="max-width: 100%; overflow: hidden; color: #e4e4e7; font-size: 13px; text-overflow: ellipsis; white-space: nowrap;"></span>
            <button type="button" @click="openGallery()" @disabled($isDisabled()) style="padding: 8px 12px; border: 1px solid #52525b; border-radius: 8px; background: #27272a; color: #f4f4f5; font-size: 13px; cursor: pointer;">
                Добавить изображения
            </button>
        </div>
    </div>

    <div x-show="(selectedImages ?? []).length" style="margin-top: 16px;">
        <div style="display: flex; flex-wrap: wrap; gap: 12px;">
            <template x-for="path in (selectedImages ?? [])" :key="path">
                <div style="width: 112px; overflow: hidden; border: 1px solid #3f3f46; border-radius: 10px; background: #09090b;">
                    <img :src="path" :alt="path.split('/').pop()" loading="lazy" style="display: block; width: 100%; aspect-ratio: 1 / 1; object-fit: cover;">
                    <label style="display: flex; min-height: 36px; align-items: center; gap: 7px; padding: 7px 8px; color: #e4e4e7; font-size: 12px; cursor: pointer;">
                        <input type="radio" name="{{ $galleryId }}-main" :value="path" :checked="mainImage === path" @change="setMainImage(path)" @disabled($isDisabled()) style="accent-color: #fbbf24;">
                        <span x-text="mainImage === path ? 'Главное' : 'Сделать главным'"></span>
                    </label>
                </div>
            </template>
        </div>
    </div>

    <dialog
        id="{{ $galleryId }}"
        aria-label="Выбор изображений товара"
        onclick="if (event.target === this) this.close()"
        style="position: fixed; inset: 0; width: min(1100px, calc(100vw - 32px)); max-width: 1100px; max-height: 88vh; margin: auto; padding: 0; overflow: hidden; border: 1px solid #3f3f46; border-radius: 16px; background: #18181b; color: #f4f4f5; box-shadow: 0 24px 80px rgba(0,0,0,.65);"
    >
        <div style="display: flex; align-items: center; justify-content: space-between; gap: 16px; padding: 18px 22px; border-bottom: 1px solid #3f3f46;">
            <div>
                <h2 style="margin: 0; font-size: 18px; font-weight: 600;">Изображения товара</h2>
                <p style="margin: 5px 0 0; color: #a1a1aa; font-size: 13px;">Выбрано: <span x-text="(draftImages ?? []).length"></span></p>
            </div>
            <button type="button" @click="applyGallerySelection()" style="padding: 8px 12px; border: 1px solid #52525b; border-radius: 8px; background: #27272a; color: #f4f4f5; cursor: pointer;">Готово</button>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(150px, 1fr)); gap: 12px; max-height: calc(88vh - 74px); overflow-y: auto; padding: 18px;">
            @forelse ($images as $image)
                <div style="width: 100%; overflow: hidden; border-radius: 10px; background: #09090b;" :style="`border: 1px solid ${(draftImages ?? []).includes(@js($image['path'])) ? '#fbbf24' : '#3f3f46'}`">
                    <img src="{{ $image['path'] }}" alt="{{ $image['name'] }}" loading="lazy" style="display: block; width: 100%; aspect-ratio: 1 / 1; object-fit: cover;">
                    <label style="display: flex; align-items: center; gap: 8px; padding: 8px; color: #e4e4e7; font-size: 12px; cursor: pointer;">
                        <input type="checkbox" value="{{ $image['path'] }}" :checked="(draftImages ?? []).includes(@js($image['path']))" @change="toggleDraftImage(@js($image['path']), $event.target.checked)" @disabled($isDisabled()) style="width: 16px; height: 16px; accent-color: #fbbf24;">
                        <span style="overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">{{ $image['name'] }}</span>
                    </label>
                </div>
            @empty
                <p style="color: #a1a1aa;">В галерее пока нет изображений.</p>
            @endforelse
        </div>
    </dialog>

    <style>
        #{{ $galleryId }}::backdrop { background: rgba(0, 0, 0, .72); }
    </style>
</div>
