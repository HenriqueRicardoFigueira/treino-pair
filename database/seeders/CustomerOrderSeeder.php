<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\Order;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CustomerOrderSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Limpar dados existentes
        DB::table('orders')->delete();
        DB::table('customers')->delete();

        // Criar clientes
        $customers = [
            [
                'name' => 'Maria Silva',
                'email' => 'maria.silva@example.com',
            ],
            [
                'name' => 'João Santos',
                'email' => 'joao.santos@example.com',
            ],
            [
                'name' => 'Ana Costa',
                'email' => 'ana.costa@example.com',
            ],
            [
                'name' => 'Pedro Oliveira',
                'email' => 'pedro.oliveira@example.com',
            ],
            [
                'name' => 'Carla Ferreira',
                'email' => 'carla.ferreira@example.com',
            ],
        ];

        $createdCustomers = [];
        foreach ($customers as $customerData) {
            $createdCustomers[] = Customer::create($customerData);
        }

        // Criar pedidos para cada cliente
        $statuses = ['pending', 'processing', 'completed', 'cancelled'];
        
        // Cliente 1 - Maria Silva (vários pedidos normais)
        $orders = [
            [
                'customer_id' => $createdCustomers[0]->id,
                'status' => 'pending',
                'value' => 150.00,
                'notes' => 'Pedido de roupas',
            ],
            [
                'customer_id' => $createdCustomers[0]->id,
                'status' => 'completed',
                'value' => 299.90,
                'notes' => 'Pedido de eletrônicos',
            ],
            [
                'customer_id' => $createdCustomers[0]->id,
                'status' => 'processing',
                'value' => 89.50,
                'notes' => null,
            ],
        ];

        // Cliente 2 - João Santos (pedidos com valores variados)
        $orders = array_merge($orders, [
            [
                'customer_id' => $createdCustomers[1]->id,
                'status' => 'completed',
                'value' => 450.00,
                'notes' => 'Pedido grande',
            ],
            [
                'customer_id' => $createdCustomers[1]->id,
                'status' => 'pending',
                'value' => 25.99,
                'notes' => 'Pedido pequeno',
            ],
        ]);

        // Cliente 3 - Ana Costa (pedido com valor negativo - bug intencional)
        $orders = array_merge($orders, [
            [
                'customer_id' => $createdCustomers[2]->id,
                'status' => 'pending',
                'value' => -50.00, // TODO: corrigir bug - valor negativo não deveria ser permitido
                'notes' => 'Pedido com valor negativo (bug)',
            ],
            [
                'customer_id' => $createdCustomers[2]->id,
                'status' => 'completed',
                'value' => 120.00,
                'notes' => 'Pedido normal',
            ],
        ]);

        // Cliente 4 - Pedro Oliveira (pedidos com status inválido - problema intencional)
        $orders = array_merge($orders, [
            [
                'customer_id' => $createdCustomers[3]->id,
                'status' => 'invalid_status', // TODO: usar Enum - status inválido não deveria ser permitido
                'value' => 200.00,
                'notes' => 'Status inválido',
            ],
            [
                'customer_id' => $createdCustomers[3]->id,
                'status' => 'processing',
                'value' => 75.50,
                'notes' => null,
            ],
            [
                'customer_id' => $createdCustomers[3]->id,
                'status' => 'completed',
                'value' => 350.00,
                'notes' => 'Pedido finalizado',
            ],
        ]);

        // Cliente 5 - Carla Ferreira (vários pedidos para testar N+1)
        $orders = array_merge($orders, [
            [
                'customer_id' => $createdCustomers[4]->id,
                'status' => 'pending',
                'value' => 99.99,
                'notes' => 'Pedido 1',
            ],
            [
                'customer_id' => $createdCustomers[4]->id,
                'status' => 'processing',
                'value' => 199.99,
                'notes' => 'Pedido 2',
            ],
            [
                'customer_id' => $createdCustomers[4]->id,
                'status' => 'completed',
                'value' => 299.99,
                'notes' => 'Pedido 3',
            ],
            [
                'customer_id' => $createdCustomers[4]->id,
                'status' => 'cancelled',
                'value' => 49.99,
                'notes' => 'Pedido 4',
            ],
            [
                'customer_id' => $createdCustomers[4]->id,
                'status' => 'pending',
                'value' => 399.99,
                'notes' => 'Pedido 5',
            ],
        ]);

        // Criar todos os pedidos
        foreach ($orders as $orderData) {
            Order::create($orderData);
        }

        $this->command->info('Seeders criados com sucesso!');
        $this->command->info('Clientes criados: ' . count($createdCustomers));
        $this->command->info('Pedidos criados: ' . count($orders));
        $this->command->warn('⚠️  Alguns pedidos contêm problemas intencionais (valores negativos, status inválidos) para testes.');
    }
}
