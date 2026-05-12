<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class StatusSeeder extends Seeder
{
    public function run()
    {
        // 🚨 Clear existing statuses
        DB::table('statuses')->truncate();

        $statuses = [

            // =====================
            // WARRANTY STATUSES
            // =====================
            'warranty' => [
                'New (HOLD)',
                'New',
                'Processing',
                'Pending Approval',
                'Accepted',
                'Declined',
                'Info Required',
                'Resubmitted',
                'Work Completed',
                'Paid',
                'Cancelled',
            ],

            // =====================
            // PARTS STATUSES
            // =====================
            'parts' => [
                'Drafted',
                'Submitted',
                'Processing',
                'Pending',
                'Info Required',
                'Resubmitted',
                'Completed',
                'Completed (P)',
                'Cancelled',
            ],

            // =====================
            // PROSPECTIVE STATUSES
            // =====================
            'prospective' => [
                'Drafted',
                'Submitted',
                'Info Required',
                'Resubmitted',
                'Approved',
                'Pending Approval',
                'Denied',
            ],

            // =====================
            // PRODUCT STATUSES
            // =====================
            'product' => [
                'Drafted',
                'Ordered',
                'Ordered (A)',
                'PreProduction',
                'PreProduction (C)',
                'Production',
                'Built',
                'Shipped',
                'Received',
                'Delivered',
                'Cancelled',
            ],
        ];

        foreach ($statuses as $type => $labels) {

            $sort = 1;

            foreach ($labels as $label) {

                DB::table('statuses')->insert([
                    'type'       => $type,
                    'code'       => Str::slug($label, '_'), // keep for future use
                    'label'      => $label,
                    'is_active'  => 1,
                    'sort_order' => $sort++,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }
}
