<?php

namespace App\Http\Controllers;

use App\Models\Client;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class ClientController extends Controller
{
    /**
     * Lookup d'un client par NCC (pour l'auto-complétion B2B).
     */
    public function lookup(Request $request): JsonResponse
    {
        $ncc = $request->query('ncc', '');

        if (strlen($ncc) < 3) {
            return response()->json(null);
        }

        $client = Client::where('user_id', auth()->id())
            ->where('ncc_client', $ncc)
            ->first(['id', 'ncc_client', 'nom', 'telephone', 'email', 'type']);

        return response()->json($client);
    }

    /**
     * Recherche de clients par nom ou NCC (suggestions).
     */
    public function search(Request $request): JsonResponse
    {
        $q = $request->query('q', '');

        if (strlen($q) < 2) {
            return response()->json([]);
        }

        $clients = Client::where('user_id', auth()->id())
            ->where(function ($query) use ($q) {
                $query->where('nom', 'like', "%{$q}%")
                      ->orWhere('ncc_client', 'like', "%{$q}%");
            })
            ->limit(10)
            ->get(['id', 'ncc_client', 'nom', 'telephone', 'email', 'type']);

        return response()->json($clients);
    }

    /**
     * Crée ou met à jour un client depuis le formulaire de facture.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'ncc_client' => 'nullable|string|max:20',
            'nom'        => 'required|string|max:255',
            'telephone'  => 'nullable|string|max:50',
            'email'      => 'nullable|email|max:255',
            'type'       => 'required|in:B2B,B2C,B2F,B2G',
        ]);

        $client = Client::updateOrCreate(
            ['user_id' => auth()->id(), 'ncc_client' => $validated['ncc_client'] ?? null],
            array_merge($validated, ['user_id' => auth()->id()])
        );

        return response()->json($client);
    }
}
