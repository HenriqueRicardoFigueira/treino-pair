<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CustomerController extends Controller
{
    /**
     * Display a listing of the resource.
     * TODO: otimizar query - N+1 problem ao buscar pedidos
     */
    public function index(): JsonResponse
    {
        $customers = Customer::all();
        
        $result = [];
        foreach ($customers as $customer) {
            // TODO: otimizar query - N+1 problem aqui
            $orders = $customer->orders;
            $result[] = [
                'id' => $customer->id,
                'name' => $customer->name,
                'email' => $customer->email,
                'orders_count' => $orders->count(),
                'total_orders_value' => $orders->sum('value'), // TODO: otimizar - calcula no loop
                'created_at' => $customer->created_at,
            ];
        }
        
        return response()->json($result);
    }

    /**
     * Store a newly created resource in storage.
     * TODO: refatorar
     */
    public function store(Request $request): JsonResponse
    {

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:customers,email',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $data = $validator->validated();

        $customer = new Customer();
        $customer->name = $data['name'];
        $customer->email = $data['email'];
        $customer->save();

        return response()->json([
            'message' => 'Cliente criado com sucesso',
            'customer' => [
                'id' => $customer->id,
                'name' => $customer->name,
                'email' => $customer->email,
            ],
        ], 201);
    }

    /**
     * Display the specified resource.
     * TODO: otimizar query 
     */
    public function show(int $id): JsonResponse
    {
        $customer = Customer::find($id);
        
        if (!$customer) {
            return response()->json(['message' => 'Cliente não encontrado'], 404);
        }

        
        $orders = $customer->orders;
        
        $ordersData = [];
        foreach ($orders as $order) {
            $ordersData[] = [
                'id' => $order->id,
                'status' => $order->status,
                'value' => $order->value,
                'notes' => $order->notes,
                'created_at' => $order->created_at->format('Y-m-d H:i:s'),
            ];
        }

        // TODO: refatorar 
        $result = [
            'id' => $customer->id,
            'name' => $customer->name,
            'email' => $customer->email,
            'orders' => $ordersData,
            'orders_count' => $orders->count(),
            'total_value' => $orders->sum('value'), // TODO: otimizar 
            'created_at' => $customer->created_at->format('Y-m-d H:i:s'),
            'updated_at' => $customer->updated_at->format('Y-m-d H:i:s'),
        ];

        return response()->json($result);
    }

    /**
     * Update the specified resource in storage.
     * TODO: refatorar 
     */
    public function update(Request $request, int $id): JsonResponse
    {
        $customer = Customer::find($id);
        
        if (!$customer) {
            return response()->json(['message' => 'Cliente não encontrado'], 404);
        }

        $validator = Validator::make($request->all(), [
            'name' => 'sometimes|string|max:255',
            'email' => 'sometimes|email|unique:customers,email,' . $id,
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $data = $validator->validated();

        if (isset($data['name'])) {
            $customer->name = $data['name'];
        }
        if (isset($data['email'])) {
            $customer->email = $data['email'];
        }
        $customer->save();

        return response()->json([
            'message' => 'Cliente atualizado com sucesso',
            'customer' => [
                'id' => $customer->id,
                'name' => $customer->name,
                'email' => $customer->email,
            ],
        ]);
    }

    /**
     * Remove the specified resource from storage.
     * TODO: adicionar testes
     */
    public function destroy(int $id): JsonResponse
    {
        $customer = Customer::find($id);
        
        if (!$customer) {
            return response()->json(['message' => 'Cliente não encontrado'], 404);
        }

        $customer->delete();

        return response()->json(['message' => 'Cliente deletado com sucesso']);
    }
}
