<script>
export function serializeMeal({ meal, description }) {
    return { meal, description: description || null };
}
</script>

<script setup>
defineProps({ errors: { type: Object, required: true } });
const emit = defineEmits(['clear-error']);

const meal = defineModel('meal', { type: String, required: true });
const description = defineModel('description', { type: String, required: true });
</script>

<template>
    <div class="mb-3">
        <label
            for="meal"
            class="form-label"
        >
            Meal
        </label>
        <select
            id="meal"
            v-model="meal"
            class="form-select"
            :class="{ 'is-invalid': errors['data.meal'] }"
            :aria-invalid="errors['data.meal'] ? true : undefined"
            :aria-describedby="errors['data.meal'] ? 'data-meal-error' : undefined"
            @change="emit('clear-error', 'data.meal')"
            required
        >
            <option
                disabled
                value=""
            >
                Choose a meal
            </option>
            <option value="breakfast">Breakfast</option>
            <option value="lunch">Lunch</option>
            <option value="dinner">Dinner</option>
            <option value="snack">Snack</option>
        </select>
        <div
            v-if="errors['data.meal']"
            id="data-meal-error"
            class="invalid-feedback"
        >
            {{ errors['data.meal'] }}
        </div>
    </div>
    <div class="mb-3">
        <label
            for="meal-description"
            class="form-label"
        >
            Description
        </label>
        <input
            id="meal-description"
            v-model="description"
            type="text"
            maxlength="500"
            autocapitalize="sentences"
            enterkeyhint="next"
            class="form-control"
            :class="{ 'is-invalid': errors['data.description'] }"
            :aria-invalid="errors['data.description'] ? true : undefined"
            :aria-describedby="errors['data.description'] ? 'data-description-error' : undefined"
            @input="emit('clear-error', 'data.description')"
            placeholder="What did you eat?"
        />
        <div
            v-if="errors['data.description']"
            id="data-description-error"
            class="invalid-feedback"
        >
            {{ errors['data.description'] }}
        </div>
    </div>
</template>
