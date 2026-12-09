<script setup>
import { useId } from 'vue';

defineProps({
    modelValue: { type: String, default: '' },
    label: { type: String, required: true },
    type: { type: String, default: 'text' },
    placeholder: { type: String, required: true },
    error: { type: String, default: '' },
});

const emit = defineEmits(['update:modelValue']);
const inputId = useId();
const errorId = useId();
</script>

<template>
    <div>
        <div class="d-flex justify-content-between gap-2">
            <label
                class="form-label"
                :for="inputId"
            >
                {{ label }}
            </label>
            <slot />
        </div>
        <input
            :id="inputId"
            class="form-control"
            :type="type"
            :value="modelValue"
            :placeholder="placeholder"
            autocomplete="off"
            :aria-invalid="error ? 'true' : undefined"
            :aria-describedby="error ? errorId : undefined"
            @input="emit('update:modelValue', $event.target.value)"
        />
        <div
            v-if="error"
            :id="errorId"
            class="invalid-feedback d-block"
        >
            {{ error }}
        </div>
    </div>
</template>
