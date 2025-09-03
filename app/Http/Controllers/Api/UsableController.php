<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Company;

class UsableController extends Controller
{
    public function insertData()
    {
        $company = Company::create(['name' => 'TechCorp', 'location' => 'Kolkata']);

        #$user1 = $company->users()->create([
            #'name' => 'Pritha',
           # 'email' => 'pritha@example.com'
       #]);

        #$user1->products()->create(['name' => 'Laptop', 'price' => 55000]);
       # $user1->products()->create(['name' => 'Smartphone', 'price' => 25000]);

        $user2 = $company->users()->create([
    'name' => 'Amit',
    'email' => 'amit@example.com'
]);

$user3 = $company->users()->create([
    'name' => 'Sneha',
    'email' => 'sneha@example.com'
]);

$user2->products()->create(['name' => 'Keyboard', 'price' => 1500]);
$user2->products()->create(['name' => 'Mouse', 'price' => 800]);

$user3->products()->create(['name' => 'Tablet', 'price' => 12000]);

        return "Data inserted successfully!";
    }
}
