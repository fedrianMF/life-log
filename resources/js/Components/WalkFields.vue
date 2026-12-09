<script>
export function serializeWalk({ distance_km, steps }) {
    return { distance_km: distance_km || null, steps: steps || null };
}
</script>

<script setup>
defineProps({ errors: { type: Object, required: true } });
const emit = defineEmits(['clear-error']);

const distanceKm = defineModel('distanceKm', { type: [String, Number], required: true });
const steps = defineModel('steps', { type: [String, Number], required: true });
</script>

<template>
    <div class="row g-3 mb-3">
        <div class="col-6">
            <label
                for="distance"
                class="form-label"
            >
                Distance (km)
            </label>
            <input
                id="distance"
                v-model="distanceKm"
                type="number"
                inputmode="decimal"
                min="0"
                max="100"
                step="0.1"
                class="form-control"
                :class="{ 'is-invalid': errors['data.distance_km'] }"
                :aria-invalid="errors['data.distance_km'] ? true : undefined"
                :aria-describedby="
                    errors['data.distance_km'] ? 'data-distance_km-error' : undefined
                "
                @input="emit('clear-error', 'data.distance_km')"
            />
            <div
                v-if="errors['data.distance_km']"
                id="data-distance_km-error"
                class="invalid-feedback"
            >
                {{ errors['data.distance_km'] }}
            </div>
        </div>
        <div class="col-6">
            <label
                for="steps"
                class="form-label"
            >
                Steps
            </label>
            <input
                id="steps"
                v-model="steps"
                type="number"
                inputmode="numeric"
                min="0"
                max="200000"
                class="form-control"
                :class="{ 'is-invalid': errors['data.steps'] }"
                :aria-invalid="errors['data.steps'] ? true : undefined"
                :aria-describedby="errors['data.steps'] ? 'data-steps-error' : undefined"
                @input="emit('clear-error', 'data.steps')"
            />
            <div
                v-if="errors['data.steps']"
                id="data-steps-error"
                class="invalid-feedback"
            >
                {{ errors['data.steps'] }}
            </div>
        </div>
    </div>
</template>
