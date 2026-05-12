<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Field;
use Illuminate\Support\Facades\Auth;

class FieldSeeder extends Seeder
{
    public function run()
    {
        $fields = [
            'Price',
            'Part Payment Price',
            'Part Payment Date',
            'Balance Purchase Price',
            'Expected Delivery Date',
            'Item 1: Extra Goods',
            'Item 2: Delivery Address',
            'Item 3: Delivery Time',
            'Additional Details',
            'Seller Name',
            'Seller Position',
            'Seller Phone Number',
            'Seller Date',
            'Buyer Name',
            'Buyer Position',
            'Buyer Phone Number',
            'Buyer Date',
            'Currency',
            'Sum of Amount',
            'Sum of Inclusive/Exclusive',
            'Confidentiality Printed Name',
            'Consignment Period',
            'Finance Provider Name',
        ];

        foreach ($fields as $label) {
            Field::firstOrCreate([
                'label'      => $label,
                'created_by' => 1, // admin user id
            ]);
        }
    }
}
