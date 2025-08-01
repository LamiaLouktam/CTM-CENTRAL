<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Delivery;

class SyncController extends Controller
{

    public function index()
    {
        $deliveries = Delivery::all();

        return response()->json([
            'message' => 'Liste des livraisons récupérée avec succès',
            'data' => $deliveries
        ], 200);
    }

    public function store(Request $request)
    {
        $delivery = Delivery::create($request->all());

        return response()->json([
            'message' => 'Donnée créée avec succès',
            'data' => $delivery
        ], 201);
    }

    public function updateByCode(Request $request, $code_delivery)
    {
        $delivery = Delivery::where('code_delivery', $code_delivery)->firstOrFail();

        $delivery->update($request->all());

        return response()->json([
            'message' => 'Donnée mise à jour avec succès',
            'data' => $delivery
        ], 200);
    }
}

