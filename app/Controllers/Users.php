<?php

namespace App\Controllers;

class Users extends BaseController
{
    // User Accounts page: /users
    public function index(): string
    {
        // Temporary static data source (no database yet).
        $users = [
            ['username' => 'admin',    'full_name' => 'Angelo Mendoza',  'role' => 'Administrator'],
            ['username' => 'manager1', 'full_name' => 'Liza Villanueva', 'role' => 'Manager'],
            ['username' => 'cashier1', 'full_name' => 'Mark Bautista',   'role' => 'Cashier'],
            ['username' => 'cashier2', 'full_name' => 'Joy Navarro',     'role' => 'Cashier'],
            ['username' => 'stock1',   'full_name' => 'Ramon Cruz',      'role' => 'Inventory Staff'],
        ];

        return view('users/index', [
            'title' => 'User Accounts',
            'users' => $users,
        ]);
    }
}
