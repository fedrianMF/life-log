<script>
export function serializeExpense({ amount, category, description }) {
    return {
        amount_cents: Math.round(Number(amount) * 100),
        currency: 'BOB',
        category: category || null,
        description: description || null,
    };
}
</script>

<script setup>
import { ref } from 'vue';

defineProps({ errors: { type: Object, required: true } });
const emit = defineEmits(['clear-error']);

const expenseAmount = defineModel('expenseAmount', { type: [String, Number], required: true });
const category = defineModel('category', { type: String, required: true });
const amountInput = ref(null);

defineExpose({ focusAmount: () => amountInput.value?.focus() });
</script>

<template>
    <div class="mb-3">
        <label
            for="amount"
            class="form-label"
        >
            Amount
        </label>
        <div class="input-group input-group-lg">
            <span class="input-group-text">Bs</span>
            <input
                id="amount"
                ref="amountInput"
                v-model="expenseAmount"
                type="number"
                inputmode="decimal"
                enterkeyhint="next"
                min="0.01"
                step="0.01"
                class="form-control expense-amount"
                :class="{ 'is-invalid': errors['data.amount_cents'] }"
                :aria-invalid="errors['data.amount_cents'] ? true : undefined"
                :aria-describedby="
                    errors['data.amount_cents'] ? 'data-amount_cents-error' : undefined
                "
                @input="emit('clear-error', 'data.amount_cents')"
                placeholder="0.00"
                autofocus
                required
            />
            <div
                v-if="errors['data.amount_cents']"
                id="data-amount_cents-error"
                class="invalid-feedback"
            >
                {{ errors['data.amount_cents'] }}
            </div>
        </div>
        <label
            for="expense-category"
            class="form-label mt-3"
        >
            Category
        </label>
        <input
            id="expense-category"
            v-model="category"
            type="text"
            maxlength="100"
            class="form-control"
            :class="{ 'is-invalid': errors['data.category'] }"
            :aria-invalid="errors['data.category'] ? true : undefined"
            :aria-describedby="errors['data.category'] ? 'data-category-error' : undefined"
            @input="emit('clear-error', 'data.category')"
            placeholder="Optional"
        />
        <div
            v-if="errors['data.category']"
            id="data-category-error"
            class="invalid-feedback"
        >
            {{ errors['data.category'] }}
        </div>
    </div>
</template>

<style scoped>
.expense-amount {
    font-size: 1.5rem;
    font-variant-numeric: tabular-nums;
}
</style>
