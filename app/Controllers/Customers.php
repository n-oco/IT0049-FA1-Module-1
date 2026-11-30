<?php

namespace App\Controllers;

class Customers extends BaseController
{
    // Customer Accounts page: /customers
    public function index(): string
    {
        // Temporary static data source (no database yet).
        $customers = [
            ['full_name' => 'Juan Dela Cruz',  'email' => 'juan.delacruz@example.com',  'phone' => '0917-123-4567'],
            ['full_name' => 'Maria Santos',    'email' => 'maria.santos@example.com',   'phone' => '0918-234-5678'],
            ['full_name' => 'Jose Reyes',      'email' => 'jose.reyes@example.com',     'phone' => '0927-345-6789'],
            ['full_name' => 'Ana Garcia',      'email' => 'ana.garcia@example.com',     'phone' => '0935-456-7890'],
            ['full_name' => 'Pedro Ramos',     'email' => 'pedro.ramos@example.com',    'phone' => '0945-567-8901'],
        ];

        return view('customers/index', [
            'title'     => 'Customer Accounts',
            'customers' => $customers,
        ]);
    }
}
