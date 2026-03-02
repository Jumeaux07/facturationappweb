import { ref } from 'vue';
import { router } from '@inertiajs/vue3';

export function useClientLookup() {
  const clientTrouve = ref(null);
  const chargement   = ref(false);
  let debounceTimer  = null;

  /**
   * Recherche un client par NCC (debounce 400ms).
   * @param {string}   ncc
   * @param {Function} onSuccess  Callback(client|null)
   */
  function rechercherParNcc(ncc, onSuccess) {
    clearTimeout(debounceTimer);
    if (!ncc || ncc.length < 3) {
      clientTrouve.value = null;
      return;
    }
    debounceTimer = setTimeout(async () => {
      chargement.value = true;
      try {
        const response = await fetch(route('clients.lookup') + `?ncc=${encodeURIComponent(ncc)}`, {
          headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
        });
        const data = await response.json();
        clientTrouve.value = data;
        onSuccess?.(data);
      } catch {
        clientTrouve.value = null;
      } finally {
        chargement.value = false;
      }
    }, 400);
  }

  /**
   * Suggestions de clients par nom ou NCC.
   * @param {string}   q
   * @param {Function} onResult  Callback(clients[])
   */
  function rechercher(q, onResult) {
    clearTimeout(debounceTimer);
    if (!q || q.length < 2) { onResult?.([]); return; }

    debounceTimer = setTimeout(async () => {
      chargement.value = true;
      try {
        const response = await fetch(route('clients.search') + `?q=${encodeURIComponent(q)}`, {
          headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
        });
        const data = await response.json();
        onResult?.(data);
      } catch {
        onResult?.([]);
      } finally {
        chargement.value = false;
      }
    }, 400);
  }

  return { clientTrouve, chargement, rechercherParNcc, rechercher };
}
