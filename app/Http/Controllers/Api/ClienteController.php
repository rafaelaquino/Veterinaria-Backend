<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ClienteRequest;
use App\Models\Cliente;
use App\Models\Mascota;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class ClienteController extends Controller
{
    public function index(): JsonResponse
    {
        $clientes = Cliente::with('mascotas')
            ->where('estado', true)
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $clientes
        ]);
    }

    public function store(ClienteRequest $request): JsonResponse
    {
        $cliente = DB::transaction(function () use ($request) {
            $cliente = Cliente::create($request->only([
                'nombres',
                'apellidos',
                'dni',
                'telefono',
                'email',
                'direccion',
                'estado'
            ]));

            if ($request->has('mascotas') && is_array($request->mascotas)) {
                foreach ($request->mascotas as $mascota) {
                    $cliente->mascotas()->create($mascota);
                }
            }

            return $cliente;
        });

        return response()->json([
            'success' => true,
            'message' => 'Cliente creado exitosamente',
            'data' => $cliente->load('mascotas')
        ], 201);
    }

    public function show($id): JsonResponse
    {
        $cliente = Cliente::with('mascotas')
            ->where('estado', true)
            ->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $cliente
        ]);
    }

    public function update(ClienteRequest $request, $id): JsonResponse
    {
        $cliente = DB::transaction(function () use ($request, $id) {
            $cliente = Cliente::findOrFail($id);

            $cliente->update($request->only([
                'nombres',
                'apellidos',
                'dni',
                'telefono',
                'email',
                'direccion',
                'estado'
            ]));

            if ($request->has('mascotas') && is_array($request->mascotas)) {
                $idsFrontend = collect($request->mascotas)
                    ->pluck('id')
                    ->filter()
                    ->values();

                $cliente->mascotas()
                    ->whereNotIn('id', $idsFrontend)
                    ->delete();

                foreach ($request->mascotas as $mascota) {
                    if (isset($mascota['id'])) {
                        Mascota::where('id', $mascota['id'])
                            ->update($mascota);
                    } else {
                        $cliente->mascotas()->create($mascota);
                    }
                }
            }

            return $cliente->load('mascotas');
        });

        return response()->json([
            'success' => true,
            'message' => 'Cliente actualizado exitosamente',
            'data' => $cliente
        ]);
    }

    public function destroy($id): JsonResponse
    {
        $cliente = Cliente::findOrFail($id);
        $cliente->update(['estado' => false]);
        $cliente->mascotas()->update(['estado' => false]);

        return response()->json([
            'success' => true,
            'message' => 'Cliente eliminado exitosamente'
        ]);
    }
}
