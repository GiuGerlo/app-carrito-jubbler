<script setup>
// Selector de cantidad cómodo: [ − ] [ valor ] [ + ].
// Reemplaza al <input type="number"> nativo (flechitas chicas, incómodas).
// Los botones respetan [min, max]; escribir a mano puede pasarse y lo clampa
// el padre (que además avisa por stock).
import { Minus, Plus } from 'lucide-vue-next'

const props = defineProps({
  modelValue: { type: Number, required: true },
  min: { type: Number, default: 1 },
  max: { type: Number, default: Infinity },
  disabled: { type: Boolean, default: false },
  block: { type: Boolean, default: false }, // ocupa todo el ancho (número al centro)
})
const emit = defineEmits(['update:modelValue'])

function step(delta) {
  const n = Math.max(props.min, Math.min(props.modelValue + delta, props.max))
  emit('update:modelValue', n)
}

function onType(e) {
  const n = parseInt(e.target.value, 10)
  emit('update:modelValue', Number.isNaN(n) ? props.min : n)
}
</script>

<template>
  <div class="stepper" :class="{ disabled, block }">
    <button
      type="button"
      class="step"
      aria-label="Restar"
      :disabled="disabled || modelValue <= min"
      @click="step(-1)"
    >
      <Minus :size="14" :stroke-width="2.5" />
    </button>
    <input
      class="val"
      type="text"
      inputmode="numeric"
      :value="modelValue"
      :disabled="disabled"
      @input="onType"
      @blur="onType"
    />
    <button
      type="button"
      class="step"
      aria-label="Sumar"
      :disabled="disabled || modelValue >= max"
      @click="step(1)"
    >
      <Plus :size="14" :stroke-width="2.5" />
    </button>
  </div>
</template>

<style scoped>
.stepper {
  display: inline-flex;
  align-items: stretch;
  height: 36px;
  border: 1px solid var(--border-strong);
  border-radius: 8px;
  overflow: hidden;
  background: var(--surface);
}
.stepper.disabled {
  opacity: 0.5;
}
.stepper.block {
  width: 100%;
}
.stepper.block .val {
  flex: 1;
  width: auto;
}
.step {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  width: 32px;
  border: none;
  background: transparent;
  color: var(--text);
  cursor: pointer;
}
.step:hover:not(:disabled) {
  background: #f0f0f0;
}
.step:disabled {
  cursor: not-allowed;
  color: var(--text-muted);
}
.val {
  width: 44px;
  border: none;
  border-left: 1px solid var(--border);
  border-right: 1px solid var(--border);
  text-align: center;
  font-size: 0.95rem;
  background: transparent;
  color: var(--text);
  -moz-appearance: textfield;
}
.val::-webkit-outer-spin-button,
.val::-webkit-inner-spin-button {
  -webkit-appearance: none;
  margin: 0;
}
.val:focus {
  outline: none;
}
</style>
