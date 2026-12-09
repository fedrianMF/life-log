<script>
export function serializeExercise({ kind, intensity }) {
    return { kind, intensity: intensity || null };
}
</script>

<script setup>
defineProps({ errors: { type: Object, required: true } });
const emit = defineEmits(['clear-error']);

const kind = defineModel('kind', { type: String, required: true });
const intensity = defineModel('intensity', { type: String, required: true });
</script>

<template>
    <div class="mb-3">
        <label
            for="exercise-kind"
            class="form-label"
        >
            Activity
        </label>
        <input
            id="exercise-kind"
            v-model="kind"
            type="text"
            maxlength="100"
            class="form-control"
            :class="{ 'is-invalid': errors['data.kind'] }"
            :aria-invalid="errors['data.kind'] ? true : undefined"
            :aria-describedby="errors['data.kind'] ? 'data-kind-error' : undefined"
            @input="emit('clear-error', 'data.kind')"
            placeholder="Strength, cycling, yoga…"
            required
        />
        <div
            v-if="errors['data.kind']"
            id="data-kind-error"
            class="invalid-feedback"
        >
            {{ errors['data.kind'] }}
        </div>
    </div>
    <div class="mb-3">
        <label
            for="intensity"
            class="form-label"
        >
            Intensity
        </label>
        <select
            id="intensity"
            v-model="intensity"
            class="form-select"
            :class="{ 'is-invalid': errors['data.intensity'] }"
            :aria-invalid="errors['data.intensity'] ? true : undefined"
            :aria-describedby="errors['data.intensity'] ? 'data-intensity-error' : undefined"
            @change="emit('clear-error', 'data.intensity')"
        >
            <option value="">Not specified</option>
            <option value="low">Low</option>
            <option value="medium">Medium</option>
            <option value="high">High</option>
        </select>
        <div
            v-if="errors['data.intensity']"
            id="data-intensity-error"
            class="invalid-feedback"
        >
            {{ errors['data.intensity'] }}
        </div>
    </div>
</template>
