<template>
  <div class="bg-white rounded-lg border border-gray-200 p-5">
    <h2 class="font-semibold text-gray-700 mb-4">Section 4 — Remise globale</h2>
    <div class="flex items-center gap-3">
      <label class="text-sm text-gray-600">Remise globale (%)</label>
      <input
        v-model.number="form.remise_globale_pct"
        type="number"
        min="0"
        max="100"
        step="0.01"
        class="w-28 border border-gray-300 rounded px-3 py-2 text-sm text-right focus:outline-none focus:ring-2 focus:ring-green-500"
        @input="$emit('change')"
      />
      <span class="text-sm text-gray-400">%</span>
    </div>
  </div>
</template>

<script setup>
defineProps({ form: { type: Object, required: true } });
defineEmits(['change']);
</script>
