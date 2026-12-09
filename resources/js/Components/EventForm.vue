<script setup>
import ExpenseFields, { serializeExpense } from './ExpenseFields.vue';
import MealFields, { serializeMeal } from './MealFields.vue';
import WalkFields, { serializeWalk } from './WalkFields.vue';
import ExerciseFields, { serializeExercise } from './ExerciseFields.vue';
import EventPhotos from './EventPhotos.vue';
import EventTypePicker from './EventTypePicker.vue';
import Icon from './Icon.vue';
import { formatDateTimeLocalInput } from '../dateTime';
import { useForm, usePage } from '@inertiajs/vue3';
import { computed, nextTick, ref } from 'vue';

const props = defineProps({
    selectedTypeSlug: { type: String, default: '' },
    event: { type: Object, default: null },
});

const serializeEventData = {
    expense: serializeExpense,
    meal: serializeMeal,
    walk: serializeWalk,
    exercise: serializeExercise,
};

const page = usePage();
const eventTypes = computed(() => page.props.catalogs.eventTypes);
const userTimezone = computed(() => page.props.app.userTimezone);
const selectedType = computed(() =>
    eventTypes.value.find((eventType) => eventType.slug === props.selectedTypeSlug),
);

const activeEventType = ref(
    eventTypes.value.find((eventType) => eventType.id === props.event?.event_type_id) ??
        selectedType.value,
);
const formElement = ref(null);
const formHeading = ref(null);
const typePicker = ref(null);
const expenseFields = ref(null);
const isPreparingPhotos = ref(false);

const form = useForm({
    event_type_id: activeEventType.value?.id ?? '',
    started_at: formatDateTimeLocalInput(props.event?.started_at ?? new Date(), userTimezone.value),
    ended_at: props.event?.ended_at
        ? formatDateTimeLocalInput(props.event.ended_at, userTimezone.value)
        : '',
    notes: props.event?.notes ?? '',
    event_data: {
        amount: props.event?.data?.amount_cents
            ? (props.event.data.amount_cents / 100).toFixed(2)
            : '',
        category: props.event?.data?.category ?? '',
        description: props.event?.data?.description ?? '',
        meal: props.event?.data?.meal ?? '',
        distance_km: props.event?.data?.distance_km ?? '',
        steps: props.event?.data?.steps ?? '',
        kind: props.event?.data?.kind ?? '',
        intensity: props.event?.data?.intensity ?? '',
    },
    photos: [],
    removed_attachment_ids: [],
});

const canChangeType = computed(() => !props.event && !selectedType.value);

async function selectEventType(eventType) {
    activeEventType.value = eventType;
    form.event_type_id = eventType.id;
    form.ended_at = eventType.has_duration ? form.ended_at : '';
    form.clearErrors();
    await nextTick();
    if (eventType.slug === 'expense') {
        expenseFields.value?.focusAmount();
    } else {
        formHeading.value?.focus();
    }
}

async function changeEventType() {
    activeEventType.value = null;
    await nextTick();
    typePicker.value?.focusFirstType();
}

function clearPhotoErrors() {
    const photoFields = Object.keys(form.errors).filter((field) =>
        /^(photos|removed_attachment_ids)(\.|$)/.test(field),
    );
    if (photoFields.length) form.clearErrors(...photoFields);
}

async function focusValidationError() {
    await nextTick();
    formElement.value
        ?.querySelector('[aria-invalid="true"]:not(:disabled), [data-form-error]')
        ?.focus();
}

function submitEvent() {
    if (!activeEventType.value || form.processing || isPreparingPhotos.value) return;

    form.transform((values) => {
        const { event_data, ...payload } = values;

        return {
            ...payload,
            ...(props.event ? { _method: 'put' } : {}),
            ended_at: activeEventType.value.has_duration ? values.ended_at || null : null,
            notes: values.notes || null,
            data: serializeEventData[activeEventType.value.slug](event_data),
        };
    }).post(props.event ? `/events/${props.event.id}` : '/events', {
        forceFormData: form.photos.length > 0,
        preserveScroll: 'errors',
        onError: focusValidationError,
    });
}
</script>

<template>
    <div class="event-form">
        <div class="card event-form__card">
            <div class="card-body p-3 p-sm-4">
                <EventTypePicker
                    v-if="!activeEventType"
                    ref="typePicker"
                    :event-types="eventTypes"
                    @select="selectEventType"
                />

                <form
                    ref="formElement"
                    v-show="activeEventType"
                    class="event-form__fields"
                    @submit.prevent="submitEvent"
                >
                    <template v-if="activeEventType">
                        <p
                            v-if="form.errors.event_type_id || form.errors.data"
                            class="text-danger"
                            role="alert"
                            tabindex="-1"
                            data-form-error
                        >
                            {{ form.errors.event_type_id || form.errors.data }}
                        </p>
                        <div class="event-form__heading">
                            <span
                                class="event-type-icon"
                                :class="`event-type-${activeEventType.slug}`"
                            >
                                <Icon
                                    :name="activeEventType.slug"
                                    :size="28"
                                />
                            </span>
                            <div>
                                <h2
                                    ref="formHeading"
                                    tabindex="-1"
                                    class="h4 mb-0"
                                >
                                    {{ activeEventType.name }}
                                </h2>
                                <button
                                    v-if="canChangeType"
                                    type="button"
                                    class="btn btn-link p-0 small app-tap-target"
                                    :disabled="form.processing"
                                    @click="changeEventType"
                                >
                                    Change type
                                </button>
                            </div>
                        </div>

                        <ExpenseFields
                            v-if="activeEventType.slug === 'expense'"
                            ref="expenseFields"
                            v-model:expense-amount="form.event_data.amount"
                            v-model:category="form.event_data.category"
                            :errors="form.errors"
                            @clear-error="form.clearErrors($event)"
                        />

                        <MealFields
                            v-else-if="activeEventType.slug === 'meal'"
                            v-model:meal="form.event_data.meal"
                            v-model:description="form.event_data.description"
                            :errors="form.errors"
                            @clear-error="form.clearErrors($event)"
                        />

                        <WalkFields
                            v-else-if="activeEventType.slug === 'walk'"
                            v-model:distance-km="form.event_data.distance_km"
                            v-model:steps="form.event_data.steps"
                            :errors="form.errors"
                            @clear-error="form.clearErrors($event)"
                        />

                        <ExerciseFields
                            v-else-if="activeEventType.slug === 'exercise'"
                            v-model:kind="form.event_data.kind"
                            v-model:intensity="form.event_data.intensity"
                            :errors="form.errors"
                            @clear-error="form.clearErrors($event)"
                        />
                        <div class="row g-3 mb-3">
                            <div :class="activeEventType.has_duration ? 'col-6' : 'col-12'">
                                <label
                                    for="started-at"
                                    class="form-label"
                                >
                                    Started
                                </label>
                                <input
                                    id="started-at"
                                    v-model="form.started_at"
                                    type="datetime-local"
                                    enterkeyhint="next"
                                    class="form-control"
                                    :class="{ 'is-invalid': form.errors['started_at'] }"
                                    :aria-invalid="form.errors['started_at'] ? true : undefined"
                                    :aria-describedby="
                                        form.errors['started_at'] ? 'started_at-error' : undefined
                                    "
                                    @input="form.clearErrors('started_at')"
                                    required
                                />
                                <div
                                    v-if="form.errors['started_at']"
                                    id="started_at-error"
                                    class="invalid-feedback"
                                >
                                    {{ form.errors['started_at'] }}
                                </div>
                            </div>
                            <div
                                v-if="activeEventType.has_duration"
                                class="col-6"
                            >
                                <label
                                    for="ended-at"
                                    class="form-label"
                                >
                                    Ended
                                </label>
                                <input
                                    id="ended-at"
                                    v-model="form.ended_at"
                                    type="datetime-local"
                                    enterkeyhint="next"
                                    class="form-control"
                                    :class="{ 'is-invalid': form.errors['ended_at'] }"
                                    :aria-invalid="form.errors['ended_at'] ? true : undefined"
                                    :aria-describedby="
                                        form.errors['ended_at'] ? 'ended_at-error' : undefined
                                    "
                                    @input="form.clearErrors('ended_at')"
                                />
                                <div
                                    v-if="form.errors['ended_at']"
                                    id="ended_at-error"
                                    class="invalid-feedback"
                                >
                                    {{ form.errors['ended_at'] }}
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label
                                for="notes"
                                class="form-label"
                            >
                                Notes
                            </label>
                            <textarea
                                id="notes"
                                v-model="form.notes"
                                rows="2"
                                maxlength="2000"
                                autocapitalize="sentences"
                                enterkeyhint="done"
                                class="form-control"
                                :class="{ 'is-invalid': form.errors['notes'] }"
                                :aria-invalid="form.errors['notes'] ? true : undefined"
                                :aria-describedby="form.errors['notes'] ? 'notes-error' : undefined"
                                @input="form.clearErrors('notes')"
                                placeholder="Optional"
                            ></textarea>
                            <div
                                v-if="form.errors['notes']"
                                id="notes-error"
                                class="invalid-feedback"
                            >
                                {{ form.errors['notes'] }}
                            </div>
                        </div>
                    </template>

                    <EventPhotos
                        v-model:photos="form.photos"
                        v-model:removed-attachment-ids="form.removed_attachment_ids"
                        v-model:is-preparing-photos="isPreparingPhotos"
                        :attachments="event?.attachments"
                        :errors="form.errors"
                        @clear-errors="clearPhotoErrors"
                        @photo-error="form.setError('photos', $event)"
                    />

                    <div class="event-form__actions">
                        <p
                            v-if="form.processing && form.progress"
                            class="mb-2 text-center"
                            role="status"
                        >
                            Uploading photos: {{ form.progress.percentage }}%
                        </p>
                        <button
                            type="submit"
                            class="btn btn-primary btn-lg w-100"
                            :disabled="form.processing || isPreparingPhotos"
                        >
                            {{
                                isPreparingPhotos
                                    ? 'Preparing photos…'
                                    : form.processing
                                      ? 'Saving…'
                                      : event
                                        ? 'Save changes'
                                        : 'Save entry'
                            }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
        <slot />
    </div>
</template>

<style scoped>
.event-form {
    max-width: 38rem;
    margin: 0 auto;
}

.event-form__card {
    overflow: visible;
}

.event-form__fields {
    padding-block-end: calc(var(--ll-capture-action-clearance) + env(safe-area-inset-bottom));
}

.event-form__heading {
    display: flex;
    gap: var(--ll-space-row);
    align-items: center;
    margin-bottom: 1.5rem;
}

.event-form__actions {
    position: fixed;
    inset-block-end: 0;
    inset-inline: 0;
    z-index: 1020;
    padding: var(--ll-space-3) var(--ll-space-4);
    padding-block-end: calc(var(--ll-space-3) + env(safe-area-inset-bottom));
    background: color-mix(in srgb, var(--cui-body-bg) 94%, transparent);
    border-top: var(--cui-border-width) solid var(--cui-border-color);
    backdrop-filter: blur(0.75rem);
}

@media (width >= 992px) {
    .event-form__fields {
        padding-block-end: 0;
    }

    .event-form__actions {
        position: static;
        padding: 0;
        background: transparent;
        border: 0;
        backdrop-filter: none;
    }
}
</style>
