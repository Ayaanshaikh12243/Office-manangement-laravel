<?php

require __DIR__ . '/vendor/autoload.php';

use App\Models\Employee;

$emp = new Employee([
    'first_name' => 'Test',
    'last_name'  => 'User',
    'email'      => 'test@example.com',
]);

echo "Employee: "
    . $emp->first_name . ' '
    . $emp->last_name . ' <'
    . $emp->email . ">\n";
echo "Employee script ran successfully.\n";
