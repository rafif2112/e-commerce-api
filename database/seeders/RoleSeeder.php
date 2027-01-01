<?php

namespace Database\Seeders;

use App\Models\role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $listPermission = [
            // User
            'user.index',
            'user.show',
            'user.store',
            'user.update',
            'user.destroy',

            // Role
            'role.index',
            'role.show',
            'role.store',
            'role.update',
            'role.destroy',

            // Product
            'product.store',
            'product.update',
            'product.destroy',

            // Order
            'order.index',
            'order.show',
            'order.store',
            'order.update',
            'order.destroy',
            'order.viewAll',
        ];

        $roles = [
            [
                'name' => 'admin',
                'permissions' => $listPermission,
            ],
            [
                'name' => 'customer',
                'permissions' => [
                    'order.index', 'order.show', 'order.store',
                ],
            ],
        ];

        foreach ($roles as $data) {
            role::updateOrCreate(
                ['name' => $data['name']],
                ['permissions' => $data['permissions']]
            );
        }
    }
}
