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
        $roles = [
            [
                'name' => 'admin',
                'permissions' => [
                    'user.index', 'user.show', 'user.store', 'user.update', 'user.destroy', 'role.index', 'role.show', 'role.store', 'role.update', 'role.destroy', 'product.index', 'product.show', 'product.store', 'product.update', 'product.destroy', 'order.index', 'order.show', 'order.store', 'order.update', 'order.destroy',
                ],
            ],
            [
                'name' => 'customer',
                'permissions' => [
                    'role.index', 'role.show', 'role.store', 'role.update', 'role.destroy', 'product.index', 'product.show', 'product.store', 'product.update', 'product.destroy', 'order.index', 'order.show', 'order.store', 'order.update', 'order.destroy',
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
