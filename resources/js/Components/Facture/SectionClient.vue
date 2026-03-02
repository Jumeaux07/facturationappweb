<template>
  <div class="bg-white rounded-lg border border-gray-200 p-5">
    <h2 class="font-semibold text-gray-700 mb-4">Section 2 — Informations client</h2>

    <!-- B2B : recherche par NCC -->
    <div v-if="form.type_facturation === 'B2B'" class="mb-4">
      <label class="block text-sm font-medium text-gray-600 mb-1">NCC Client</label>
      <div class="flex gap-2">
        <input
          v-model="form.client_ncc"
          type="text"
          placeholder="Ex: 0123456A"
          maxlength="20"
          class="border border-gray-300 rounded px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-500 w-48"
          @input="onNccInput"
        />
        <span v-if="chargement" class="text-xs text-gray-400 self-center">Recherche...</span>
        <span v-if="clientTrouve" class="text-xs text-green-600 self-center font-medium">Client trouvé</span>
      </div>
    </div>

    <!-- Champs communs -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
      <div>
        <label class="block text-sm font-medium text-gray-600 mb-1">
          Nom {{ form.type_facturation === 'B2B' ? '/ Raison sociale' : 'du client' }}
        </label>
        <input
          v-model="form.client_nom"
          type="text"
          :readonly="form.type_facturation === 'B2B' && !!clientTrouve"
          class="w-full border border-gray-300 rounded px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-500"
          :class="{ 'bg-gray-50': form.type_facturation === 'B2B' && !!clientTrouve }"
        />
      </div>
      <div>
        <label class="block text-sm font-medium text-gray-600 mb-1">Téléphone</label>
        <input
          v-model="form.client_telephone"
          type="text"
          class="w-full border border-gray-300 rounded px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-500"
        />
      </div>
      <div>
        <label class="block text-sm font-medium text-gray-600 mb-1">Email</label>
        <input
          v-model="form.client_email"
          type="email"
          class="w-full border border-gray-300 rounded px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-500"
        />
      </div>
    </div>

    <!-- Message commercial + Pied de page -->
    <div class="mt-4 grid grid-cols-1 md:grid-cols-2 gap-4">
      <div>
        <label class="block text-sm font-medium text-gray-600 mb-1">Message commercial</label>
        <textarea
          v-model="form.message_commercial"
          rows="2"
          class="w-full border border-gray-300 rounded px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-500"
        ></textarea>
      </div>
      <div>
        <label class="block text-sm font-medium text-gray-600 mb-1">Pied de page</label>
        <textarea
          v-model="form.pied_de_page"
          rows="2"
          class="w-full border border-gray-300 rounded px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-500"
        ></textarea>
      </div>
    </div>
  </div>
</template>

<script setup>
import { useClientLookup } from '@/Composables/useClientLookup';

const props = defineProps({
  form: { type: Object, required: true },
});

const { clientTrouve, chargement, rechercherParNcc } = useClientLookup();

function onNccInput() {
  rechercherParNcc(props.form.client_ncc, (client) => {
    if (client) {
      props.form.client_nom       = client.nom;
      props.form.client_telephone = client.telephone ?? '';
      props.form.client_email     = client.email ?? '';
      props.form.client_id        = client.id;
    }
  });
}
</script>
