<template>
  <div class="flex items-center gap-3 pt-4">
    <!-- Sauvegarder -->
    <button
      type="button"
      :disabled="loading"
      @click="$emit('sauvegarder')"
      class="px-5 py-2 bg-gray-600 hover:bg-gray-700 text-white rounded text-sm font-medium disabled:opacity-50"
    >
      Sauvegarder brouillon
    </button>

    <!-- Générer -->
    <button
      type="button"
      :disabled="loading"
      @click="confirmerGenerer"
      class="px-5 py-2 bg-green-600 hover:bg-green-700 text-white rounded text-sm font-medium disabled:opacity-50"
    >
      Générer la facture
    </button>

    <!-- Liens secondaires -->
    <Link v-if="factureId" :href="route('factures.show', factureId)"
      class="text-sm text-gray-500 hover:text-gray-700 ml-2">
      Aperçu
    </Link>
  </div>
</template>

<script setup>
import { ref } from 'vue';
import { Link } from '@inertiajs/vue3';

defineProps({
  loading:    { type: Boolean, default: false },
  factureId:  { type: Number, default: null },
});

const emit = defineEmits(['sauvegarder', 'generer']);

function confirmerGenerer() {
  if (confirm('Confirmer la génération ? Un numéro séquentiel sera attribué et la facture ne pourra plus être modifiée.')) {
    emit('generer');
  }
}
</script>
