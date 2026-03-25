<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class GreenhouseSeeder extends Seeder
{
    public function run()
    {
        // Seed Users
        $userData = [
            [
                'name' => 'John Manager',
                'username' => 'john_manager',
                'email' => 'john@greenhouse.com',
                'phone' => '555-0101',
                'role' => 'manager',
                'password' => password_hash('password123', PASSWORD_DEFAULT),
                'created_at' => date('Y-m-d H:i:s'),
            ],
            [
                'name' => 'Sarah Admin',
                'username' => 'sarah_admin',
                'email' => 'sarah@greenhouse.com',
                'phone' => '555-0102',
                'role' => 'admin',
                'password' => password_hash('password123', PASSWORD_DEFAULT),
                'created_at' => date('Y-m-d H:i:s'),
            ],
            [
                'name' => 'Mike Staff',
                'username' => 'mike_staff',
                'email' => 'mike@greenhouse.com',
                'phone' => '555-0103',
                'role' => 'staff',
                'password' => password_hash('password123', PASSWORD_DEFAULT),
                'created_at' => date('Y-m-d H:i:s'),
            ],
            [
                'name' => 'Emma Staff',
                'username' => 'emma_staff',
                'email' => 'emma@greenhouse.com',
                'phone' => '555-0104',
                'role' => 'staff',
                'password' => password_hash('password123', PASSWORD_DEFAULT),
                'created_at' => date('Y-m-d H:i:s'),
            ],
        ];

        $this->db->table('users')->insertBatch($userData);

        // Seed Greenhouses
        $greenhouseData = [
            [
                'name' => 'Greenhouse A - Tomatoes',
                'location' => 'North Field',
                'size' => 1000.50,
                'manager_id' => 1,
            ],
            [
                'name' => 'Greenhouse B - Peppers',
                'location' => 'East Field',
                'size' => 850.75,
                'manager_id' => 1,
            ],
            [
                'name' => 'Greenhouse C - Herbs',
                'location' => 'South Field',
                'size' => 500.00,
                'manager_id' => null,
            ],
            [
                'name' => 'Greenhouse D - Seedlings',
                'location' => 'West Field',
                'size' => 1200.00,
                'manager_id' => null,
            ],
        ];

        $this->db->table('greenhouses')->insertBatch($greenhouseData);

        // Seed Crops
        $cropData = [
            [
                'crop_name' => 'Tomato',
                'variety' => 'Cherry Tomato',
                'description' => 'Small, sweet tomatoes perfect for salads',
            ],
            [
                'crop_name' => 'Bell Pepper',
                'variety' => 'Red Bell Pepper',
                'description' => 'Large, sweet peppers with thick walls',
            ],
            [
                'crop_name' => 'Basil',
                'variety' => 'Sweet Basil',
                'description' => 'Aromatic herb commonly used in Italian cuisine',
            ],
            [
                'crop_name' => 'Lettuce',
                'variety' => 'Romaine',
                'description' => 'Crisp, tender lettuce for salads',
            ],
            [
                'crop_name' => 'Cucumber',
                'variety' => 'English Cucumber',
                'description' => 'Long, smooth cucumbers for slicing',
            ],
        ];

        $this->db->table('crops')->insertBatch($cropData);

        // Seed Seed Batches
        $batchData = [
            [
                'crop_id' => 1,
                'supplier' => 'Seeds & More Inc',
                'seed_quantity' => 5000,
                'purchase_date' => date('Y-m-d', strtotime('-60 days')),
                'germination_rate' => 95.00,
            ],
            [
                'crop_id' => 2,
                'supplier' => 'Premium Seeds Co',
                'seed_quantity' => 3000,
                'purchase_date' => date('Y-m-d', strtotime('-45 days')),
                'germination_rate' => 92.50,
            ],
            [
                'crop_id' => 3,
                'supplier' => 'Herb Gardens Ltd',
                'seed_quantity' => 2000,
                'purchase_date' => date('Y-m-d', strtotime('-30 days')),
                'germination_rate' => 98.00,
            ],
            [
                'crop_id' => 4,
                'supplier' => 'Fresh Greens Supply',
                'seed_quantity' => 4000,
                'purchase_date' => date('Y-m-d', strtotime('-15 days')),
                'germination_rate' => 96.50,
            ],
        ];

        $this->db->table('seed_batches')->insertBatch($batchData);

        // Seed Seedling Trays
        $trayData = [
            [
                'batch_id' => 1,
                'greenhouse_id' => 1,
                'tray_quantity' => 50,
                'planting_date' => date('Y-m-d', strtotime('-45 days')),
                'expected_ready_date' => date('Y-m-d', strtotime('+15 days')),
                'status' => 'growing',
            ],
            [
                'batch_id' => 1,
                'greenhouse_id' => 1,
                'tray_quantity' => 35,
                'planting_date' => date('Y-m-d', strtotime('-30 days')),
                'expected_ready_date' => date('Y-m-d', strtotime('+20 days')),
                'status' => 'growing',
            ],
            [
                'batch_id' => 2,
                'greenhouse_id' => 2,
                'tray_quantity' => 40,
                'planting_date' => date('Y-m-d', strtotime('-35 days')),
                'expected_ready_date' => date('Y-m-d', strtotime('+10 days')),
                'status' => 'growing',
            ],
            [
                'batch_id' => 3,
                'greenhouse_id' => 3,
                'tray_quantity' => 25,
                'planting_date' => date('Y-m-d', strtotime('-20 days')),
                'expected_ready_date' => date('Y-m-d', strtotime('+25 days')),
                'status' => 'growing',
            ],
            [
                'batch_id' => 4,
                'greenhouse_id' => 4,
                'tray_quantity' => 60,
                'planting_date' => date('Y-m-d', strtotime('-50 days')),
                'expected_ready_date' => date('Y-m-d', strtotime('+5 days')),
                'status' => 'ready',
            ],
            [
                'batch_id' => 1,
                'greenhouse_id' => 4,
                'tray_quantity' => 30,
                'planting_date' => date('Y-m-d', strtotime('-10 days')),
                'expected_ready_date' => date('Y-m-d', strtotime('+35 days')),
                'status' => 'planted',
            ],
        ];

        $this->db->table('seedling_trays')->insertBatch($trayData);

        // Seed Inventory Items
        $inventoryData = [
            [
                'item_name' => 'Potting Soil',
                'category' => 'Supplies',
                'unit' => 'bags',
                'current_stock' => 45,
                'reorder_level' => 20,
            ],
            [
                'item_name' => 'Fertilizer (NPK 10-10-10)',
                'category' => 'Supplies',
                'unit' => 'kg',
                'current_stock' => 15,
                'reorder_level' => 10,
            ],
            [
                'item_name' => 'Plant Pots (2 inch)',
                'category' => 'Containers',
                'unit' => 'units',
                'current_stock' => 800,
                'reorder_level' => 500,
            ],
            [
                'item_name' => 'Plant Pots (4 inch)',
                'category' => 'Containers',
                'unit' => 'units',
                'current_stock' => 500,
                'reorder_level' => 300,
            ],
            [
                'item_name' => 'Insecticide',
                'category' => 'Chemicals',
                'unit' => 'liters',
                'current_stock' => 8,
                'reorder_level' => 5,
            ],
            [
                'item_name' => 'Plant Labels',
                'category' => 'Supplies',
                'unit' => 'pack',
                'current_stock' => 12,
                'reorder_level' => 5,
            ],
            [
                'item_name' => 'Watering Cans',
                'category' => 'Equipment',
                'unit' => 'units',
                'current_stock' => 3,
                'reorder_level' => 2,
            ],
            [
                'item_name' => 'Growth Medium',
                'category' => 'Supplies',
                'unit' => 'bags',
                'current_stock' => 2,
                'reorder_level' => 10,
            ],
        ];

        $this->db->table('inventory_items')->insertBatch($inventoryData);

        // Seed Customers
        $customerData = [
            [
                'name' => 'Local Market A',
                'phone' => '555-1001',
                'email' => 'market.a@local.com',
                'location' => 'Downtown',
                'created_at' => date('Y-m-d H:i:s', strtotime('-90 days')),
            ],
            [
                'name' => 'Restaurant B',
                'phone' => '555-1002',
                'email' => 'restaurant.b@food.com',
                'location' => 'Midtown',
                'created_at' => date('Y-m-d H:i:s', strtotime('-75 days')),
            ],
            [
                'name' => 'Grocery Chain C',
                'phone' => '555-1003',
                'email' => 'supply@grocer.com',
                'location' => 'Shopping Center',
                'created_at' => date('Y-m-d H:i:s', strtotime('-60 days')),
            ],
            [
                'name' => 'Organic Farm Shop',
                'phone' => '555-1004',
                'email' => 'farm@organic.com',
                'location' => 'Rural Area',
                'created_at' => date('Y-m-d H:i:s', strtotime('-45 days')),
            ],
            [
                'name' => 'Cafe & Restaurant D',
                'phone' => '555-1005',
                'email' => 'orders@cafe.com',
                'location' => 'Business District',
                'created_at' => date('Y-m-d H:i:s', strtotime('-30 days')),
            ],
        ];

        $this->db->table('customers')->insertBatch($customerData);

        // Seed Orders
        $orderData = [
            [
                'customer_id' => 1,
                'order_date' => date('Y-m-d H:i:s', strtotime('-25 days')),
                'status' => 'completed',
                'total_amount' => 450.00,
                'created_by' => 2,
            ],
            [
                'customer_id' => 2,
                'order_date' => date('Y-m-d H:i:s', strtotime('-20 days')),
                'status' => 'completed',
                'total_amount' => 680.50,
                'created_by' => 2,
            ],
            [
                'customer_id' => 3,
                'order_date' => date('Y-m-d H:i:s', strtotime('-15 days')),
                'status' => 'paid',
                'total_amount' => 920.00,
                'created_by' => 2,
            ],
            [
                'customer_id' => 1,
                'order_date' => date('Y-m-d H:i:s', strtotime('-10 days')),
                'status' => 'pending',
                'total_amount' => 350.75,
                'created_by' => 2,
            ],
            [
                'customer_id' => 4,
                'order_date' => date('Y-m-d H:i:s', strtotime('-5 days')),
                'status' => 'pending',
                'total_amount' => 560.00,
                'created_by' => 3,
            ],
            [
                'customer_id' => 5,
                'order_date' => date('Y-m-d H:i:s', strtotime('-2 days')),
                'status' => 'pending',
                'total_amount' => 420.50,
                'created_by' => 3,
            ],
        ];

        $this->db->table('orders')->insertBatch($orderData);

        // Seed Tasks
        $taskData = [
            [
                'title' => 'Water seedlings in Greenhouse A',
                'description' => 'Daily watering routine for tomato seedlings',
                'assigned_to' => 3,
                'greenhouse_id' => 1,
                'status' => 'in_progress',
                'due_date' => date('Y-m-d'),
                'created_at' => date('Y-m-d H:i:s', strtotime('-7 days')),
            ],
            [
                'title' => 'Check seedling health',
                'description' => 'Inspect for diseases and pests in Greenhouse B',
                'assigned_to' => 3,
                'greenhouse_id' => 2,
                'status' => 'pending',
                'due_date' => date('Y-m-d', strtotime('+1 day')),
                'created_at' => date('Y-m-d H:i:s', strtotime('-3 days')),
            ],
            [
                'title' => 'Harvest ready trays',
                'description' => 'Harvest seedlings that are ready to be sold',
                'assigned_to' => 4,
                'greenhouse_id' => 4,
                'status' => 'pending',
                'due_date' => date('Y-m-d', strtotime('+5 days')),
                'created_at' => date('Y-m-d H:i:s', strtotime('-1 day')),
            ],
            [
                'title' => 'Reorder potting soil',
                'description' => 'Order more potting soil, stock is running low',
                'assigned_to' => 2,
                'greenhouse_id' => null,
                'status' => 'pending',
                'due_date' => date('Y-m-d', strtotime('+2 days')),
                'created_at' => date('Y-m-d H:i:s'),
            ],
            [
                'title' => 'Maintenance - Fix drip system',
                'description' => 'Repair broken drip irrigation lines in Greenhouse C',
                'assigned_to' => 3,
                'greenhouse_id' => 3,
                'status' => 'completed',
                'due_date' => date('Y-m-d', strtotime('-5 days')),
                'created_at' => date('Y-m-d H:i:s', strtotime('-10 days')),
            ],
        ];

        $this->db->table('tasks')->insertBatch($taskData);

        // Seed Inventory Transactions
        $transactionData = [
            [
                'item_id' => 1,
                'quantity' => 20,
                'transaction_type' => 'in',
                'transaction_date' => date('Y-m-d H:i:s', strtotime('-30 days')),
                'recorded_by' => 2,
            ],
            [
                'item_id' => 1,
                'quantity' => 5,
                'transaction_type' => 'out',
                'transaction_date' => date('Y-m-d H:i:s', strtotime('-25 days')),
                'recorded_by' => 3,
            ],
            [
                'item_id' => 2,
                'quantity' => 10,
                'transaction_type' => 'in',
                'transaction_date' => date('Y-m-d H:i:s', strtotime('-20 days')),
                'recorded_by' => 2,
            ],
            [
                'item_id' => 3,
                'quantity' => 200,
                'transaction_type' => 'out',
                'transaction_date' => date('Y-m-d H:i:s', strtotime('-15 days')),
                'recorded_by' => 3,
            ],
            [
                'item_id' => 8,
                'quantity' => 15,
                'transaction_type' => 'in',
                'transaction_date' => date('Y-m-d H:i:s', strtotime('-10 days')),
                'recorded_by' => 2,
            ],
            [
                'item_id' => 8,
                'quantity' => 8,
                'transaction_type' => 'out',
                'transaction_date' => date('Y-m-d H:i:s', strtotime('-7 days')),
                'recorded_by' => 3,
            ],
            [
                'item_id' => 5,
                'quantity' => 3,
                'transaction_type' => 'out',
                'transaction_date' => date('Y-m-d H:i:s', strtotime('-3 days')),
                'recorded_by' => 4,
            ],
        ];

        $this->db->table('inventory_transactions')->insertBatch($transactionData);
    }
}
