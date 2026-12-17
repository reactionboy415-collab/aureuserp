<?php

namespace Webkul\Accounting\Database\Seeders;

use Illuminate\Database\Seeder;
use Webkul\Accounting\Models\Journal;

class JournalSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $journals = [
            [
                'name'  => 'Customer Invoices',
                'code'  => 'INV',
                'type'  => 'sale',
                'color' => '#3b82f6',
            ],
            [
                'name'  => 'Vendor Bills',
                'code'  => 'BILL',
                'type'  => 'purchase',
                'color' => '#3b82f6',
            ],
            [
                'name'  => 'Miscellaneous Operations',
                'code'  => 'MISC',
                'type'  => 'general',
                'color' => null,
            ],
            [
                'name'  => 'Exchange Difference',
                'code'  => 'EXCH',
                'type'  => 'general',
                'color' => null,
            ],
            [
                'name'  => 'Cash',
                'code'  => 'CASH',
                'type'  => 'cash',
                'color' => '#3b82f6',
            ],
            [
                'name'  => 'Bank',
                'code'  => 'BNK',
                'type'  => 'bank',
                'color' => '#3b82f6',
            ],
        ];

        foreach ($journals as $journal) {
            Journal::updateOrCreate(['code' => $journal['code']], $journal);
        }
    }
}
