<script setup>
import Icon from './Icon.vue';
import { ref } from 'vue';

defineProps({ eventTypes: { type: Array, required: true } });
const emit = defineEmits(['select']);
const firstTypeButton = ref(null);

defineExpose({ focusFirstType: () => firstTypeButton.value?.focus() });

const typeDescriptions = {
    expense: 'Amount and category',
    meal: 'What and when',
    walk: 'Distance and duration',
    exercise: 'Activity and intensity',
};
</script>

<template>
    <div
        class="capture-type-picker"
        aria-labelledby="type-heading"
    >
        <div class="mb-4">
            <h2
                id="type-heading"
                class="h4 mb-1"
            >
                What are you logging?
            </h2>
            <p class="text-body-secondary mb-0">One tap, then only the essentials.</p>
        </div>

        <div class="capture-type-grid">
            <button
                v-for="eventType in eventTypes"
                :key="eventType.id"
                :ref="
                    (element) => {
                        if (element && eventType === eventTypes[0]) firstTypeButton = element;
                    }
                "
                type="button"
                class="capture-type-button card"
                @click="emit('select', eventType)"
            >
                <span
                    class="event-type-icon"
                    :class="`event-type-${eventType.slug}`"
                >
                    <Icon
                        :name="eventType.slug"
                        :size="30"
                    />
                </span>
                <span>
                    <strong class="d-block">{{ eventType.name }}</strong>
                    <small class="capture-type-description">
                        {{ typeDescriptions[eventType.slug] }}
                    </small>
                </span>
            </button>
        </div>
    </div>
</template>
