<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Order;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class OrderController extends Controller
{
    /**
     * Display a listing of the resource.
     * TODO: otimizar query 
     */
    public function index(): JsonResponse
    {
        $orders = Order::all();
        
        $result = [];
        foreach ($orders as $order) {
            $customer = $order->customer;
            $result[] = [
                'id' => $order->id,
                'customer_name' => $customer->name,
                'customer_email' => $customer->email,
                'status' => $order->status,
                'value' => $order->value,
                'notes' => $order->notes,
                'created_at' => $order->created_at,
            ];
        }
        
        return response()->json($result);
    }

    /**
     * Store a newly created resource in storage.
     * TODO: refatorar 
     * TODO: corrigir bug 
     */
    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'customer_id' => 'required|exists:customers,id',
            'value' => 'required|numeric',
            'status' => 'string',
            'notes' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $data = $validator->validated();

    
        if (!isset($data['status'])) {
            $data['status'] = 'pending';
        }

        $order = new Order();
        $order->customer_id = $data['customer_id'];
        $order->value = $data['value'];
        $order->status = $data['status'];
        $order->notes = $data['notes'] ?? null;
        $order->save();

        $customer = Customer::find($data['customer_id']);

        return response()->json([
            'message' => 'Pedido criado com sucesso',
            'order' => [
                'id' => $order->id,
                'customer' => [
                    'id' => $customer->id,
                    'name' => $customer->name,
                    'email' => $customer->email,
                ],
                'status' => $order->status,
                'value' => $order->value,
                'notes' => $order->notes,
            ],
        ], 201);
    }

    /**
     * Display the specified resource.
     * TODO: refatorar 
     */
    public function show(int $id): JsonResponse
    {
        $order = Order::find($id);
        
        if (!$order) {
            return response()->json(['message' => 'Pedido não encontrado'], 404);
        }

        
        $customer = $order->customer;

        $result = [
            'id' => $order->id,
            'customer' => [
                'id' => $customer->id,
                'name' => $customer->name,
                'email' => $customer->email,
            ],
            'status' => $order->status,
            'value' => $order->value,
            'notes' => $order->notes,
            'created_at' => $order->created_at->format('Y-m-d H:i:s'),
            'updated_at' => $order->updated_at->format('Y-m-d H:i:s'),
        ];

        if ($order->status === 'completed') {
            $result['completed'] = true;
        } else {
            $result['completed'] = false;
        }

        return response()->json($result);
    }

    /**
     * Update the specified resource in storage.
     * TODO: refatorar 
     */
    public function update(Request $request, int $id): JsonResponse
    {
        $order = Order::find($id);
        
        if (!$order) {
            return response()->json(['message' => 'Pedido não encontrado'], 404);
        }

      
        $validator = Validator::make($request->all(), [
            'value' => 'sometimes|numeric',
            'status' => 'sometimes|string',
            'notes' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $data = $validator->validated();

        
        if (isset($data['status'])) {
            $order->status = $data['status'];
        }

        
        if (isset($data['value'])) {
            $order->value = $data['value'];
        }
        if (isset($data['notes'])) {
            $order->notes = $data['notes'];
        }
        $order->save();

        $customer = $order->customer;

        return response()->json([
            'message' => 'Pedido atualizado com sucesso',
            'order' => [
                'id' => $order->id,
                'customer' => [
                    'id' => $customer->id,
                    'name' => $customer->name,
                    'email' => $customer->email,
                ],
                'status' => $order->status,
                'value' => $order->value,
                'notes' => $order->notes,
            ],
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(int $id): JsonResponse
    {
        $order = Order::find($id);
        
        if (!$order) {
            return response()->json(['message' => 'Pedido não encontrado'], 404);
        }

        $order->delete();

        return response()->json(['message' => 'Pedido deletado com sucesso']);
    }
}
