<script setup>
import Icon from './Icon.vue';
import { computed, nextTick, onBeforeUnmount, ref } from 'vue';

const props = defineProps({
    attachments: { type: Array, default: () => [] },
    errors: { type: Object, required: true },
});
const emit = defineEmits(['clear-errors', 'photo-error']);

const photos = defineModel('photos', { type: Array, required: true });
const removedAttachmentIds = defineModel('removedAttachmentIds', { type: Array, required: true });
const isPreparingPhotos = defineModel('isPreparingPhotos', { type: Boolean, required: true });
const existingPhotos = computed(() =>
    props.attachments.map((photo) => ({
        ...photo,
        url: `/attachments/${photo.id}`,
    })),
);
const newPhotoPreviews = ref([]);
const photoInputElement = ref(null);
const photoHeading = ref(null);
const addPhotoButton = ref(null);
let isMounted = true;

const visibleExistingPhotos = computed(() =>
    existingPhotos.value.filter((photo) => !removedAttachmentIds.value.includes(photo.id)),
);
const availablePhotoSlots = computed(
    () => 4 - visibleExistingPhotos.value.length - photos.value.length,
);
const photoError = computed(() => {
    const errorKey = Object.keys(props.errors).find((key) =>
        /^(photos|removed_attachment_ids)(\.|$)/.test(key),
    );

    return errorKey ? props.errors[errorKey] : null;
});

async function resizePhoto(file) {
    const sourcePhotoUrl = URL.createObjectURL(file);

    try {
        const sourceImage = await new Promise((resolve, reject) => {
            const candidateImage = new Image();
            candidateImage.onload = () => resolve(candidateImage);
            candidateImage.onerror = () => reject(new Error('Photo decode failed.'));
            candidateImage.src = sourcePhotoUrl;
        });
        const resizeScale = Math.min(
            1,
            1600 / Math.max(sourceImage.naturalWidth, sourceImage.naturalHeight),
        );
        const resizeCanvas = document.createElement('canvas');
        resizeCanvas.width = Math.round(sourceImage.naturalWidth * resizeScale);
        resizeCanvas.height = Math.round(sourceImage.naturalHeight * resizeScale);
        resizeCanvas
            .getContext('2d')
            .drawImage(sourceImage, 0, 0, resizeCanvas.width, resizeCanvas.height);

        const resizedPhotoBlob = await new Promise((resolve, reject) => {
            resizeCanvas.toBlob(
                (result) => (result ? resolve(result) : reject(new Error('Photo resize failed.'))),
                'image/jpeg',
                0.8,
            );
        });

        return new File([resizedPhotoBlob], `${file.name.replace(/\.[^.]+$/, '')}.jpg`, {
            type: 'image/jpeg',
        });
    } finally {
        URL.revokeObjectURL(sourcePhotoUrl);
    }
}

async function prepareSelectedPhotos(changeEvent) {
    const selectedPhotoFiles = Array.from(changeEvent.target.files ?? []);
    emit('clear-errors');

    if (selectedPhotoFiles.length > availablePhotoSlots.value) {
        emit(
            'photo-error',
            `Choose at most ${availablePhotoSlots.value} more ${availablePhotoSlots.value === 1 ? 'photo' : 'photos'}.`,
        );
        changeEvent.target.value = '';
        return;
    }

    isPreparingPhotos.value = true;

    try {
        for (const selectedPhotoFile of selectedPhotoFiles) {
            const resizedPhoto = await resizePhoto(selectedPhotoFile);
            if (!isMounted) return;

            photos.value = [...photos.value, resizedPhoto];
            newPhotoPreviews.value.push(URL.createObjectURL(resizedPhoto));
        }
    } catch {
        if (isMounted)
            emit('photo-error', 'One of the photos could not be prepared. Choose another image.');
    } finally {
        if (isMounted) isPreparingPhotos.value = false;
        changeEvent.target.value = '';
    }
}

async function focusAddPhotoButton() {
    await nextTick();
    (addPhotoButton.value ?? photoHeading.value)?.focus();
}

function removeNewPhoto(index) {
    URL.revokeObjectURL(newPhotoPreviews.value[index]);
    newPhotoPreviews.value.splice(index, 1);
    photos.value = photos.value.filter((_, photoIndex) => photoIndex !== index);
    emit('clear-errors');
    focusAddPhotoButton();
}

function removeExistingPhoto(id) {
    removedAttachmentIds.value = [...removedAttachmentIds.value, id];
    emit('clear-errors');
    focusAddPhotoButton();
}

onBeforeUnmount(() => {
    isMounted = false;
    newPhotoPreviews.value.forEach((previewUrl) => URL.revokeObjectURL(previewUrl));
});
</script>

<template>
    <div class="event-photos mb-4">
        <span
            ref="photoHeading"
            class="form-label d-block"
            tabindex="-1"
        >
            Photos
        </span>
        <div
            v-if="visibleExistingPhotos.length || newPhotoPreviews.length"
            class="photo-preview-grid mb-2"
        >
            <div
                v-for="(photo, index) in visibleExistingPhotos"
                :key="photo.id"
                class="photo-preview"
            >
                <img
                    class="event-photo"
                    :src="photo.url"
                    alt="Event attachment"
                />
                <button
                    type="button"
                    class="photo-preview__remove app-tap-target"
                    :aria-label="`Remove existing photo ${index + 1}`"
                    @click="removeExistingPhoto(photo.id)"
                >
                    <span
                        class="photo-preview__remove-icon"
                        aria-hidden="true"
                    >
                        ×
                    </span>
                </button>
            </div>
            <div
                v-for="(previewUrl, index) in newPhotoPreviews"
                :key="previewUrl"
                class="photo-preview"
            >
                <img
                    class="event-photo"
                    :src="previewUrl"
                    alt="New attachment preview"
                />
                <button
                    type="button"
                    class="photo-preview__remove app-tap-target"
                    :aria-label="`Remove new photo ${index + 1}`"
                    @click="removeNewPhoto(index)"
                >
                    <span
                        class="photo-preview__remove-icon"
                        aria-hidden="true"
                    >
                        ×
                    </span>
                </button>
            </div>
        </div>
        <input
            ref="photoInputElement"
            type="file"
            accept="image/*"
            capture="environment"
            multiple
            hidden
            @change="prepareSelectedPhotos"
        />
        <button
            v-if="availablePhotoSlots > 0"
            ref="addPhotoButton"
            type="button"
            class="btn btn-outline-secondary app-tap-target event-photos__add-button"
            :aria-invalid="photoError ? true : undefined"
            :aria-describedby="photoError ? 'photo-error' : undefined"
            :disabled="isPreparingPhotos"
            @click="photoInputElement.click()"
        >
            <Icon
                name="camera"
                :size="20"
            />
            Add photo
        </button>
        <div
            v-if="photoError"
            id="photo-error"
            role="alert"
            tabindex="-1"
            data-form-error
            class="text-danger small mt-1"
        >
            {{ photoError }}
        </div>
    </div>
</template>

<style scoped>
.event-photos__add-button {
    gap: var(--ll-space-2);
}

.photo-preview {
    position: relative;
}

.photo-preview__remove {
    position: absolute;
    inset-block-start: calc(-1 * var(--ll-space-2));
    inset-inline-end: calc(-1 * var(--ll-space-2));
    padding: 0;
    background: transparent;
    border: 0;
}

.photo-preview__remove-icon {
    display: grid;
    place-items: center;
    inline-size: 2rem;
    block-size: 2rem;
    font-size: 1.25rem;
    line-height: 1;
    color: var(--cui-white);
    background: var(--cui-danger);
    border: calc(3 * var(--cui-border-width)) solid var(--cui-body-bg);
    border-radius: var(--cui-border-radius-pill);
}
</style>
