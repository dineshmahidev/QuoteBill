<?php

namespace Database\Seeders;

use App\Models\Bill;
use App\Models\CompanySetting;
use App\Models\Product;
use App\Models\Quotation;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $seedProducts = [
            ['name' => 'Executive Desk Unit', 'price' => 8500, 'scope' => 'Quotation'],
            ['name' => 'Ergonomic Mesh Chair', 'price' => 4200, 'scope' => 'Quotation'],
            ['name' => 'UI/UX Design Package', 'price' => 18000, 'scope' => 'Both'],
            ['name' => 'React Frontend Setup', 'price' => 24000, 'scope' => 'Both'],
            ['name' => 'Thermal Receipt Printer', 'price' => 4500, 'scope' => 'Quotation'],
            ['name' => 'Barcode Scanner Pro', 'price' => 2800, 'scope' => 'Quotation'],
            ['name' => 'Monthly Maintenance Retainer', 'price' => 12000, 'scope' => 'Billing'],
            ['name' => 'Warehouse Rack Installation', 'price' => 34200, 'scope' => 'Billing'],
            ['name' => 'Annual Display Maintenance', 'price' => 18500, 'scope' => 'Billing'],
            ['name' => 'Packaging Label Print Run', 'price' => 12800, 'scope' => 'Both'],
        ];

        foreach ($seedProducts as $p) {
            Product::firstOrCreate(['name' => $p['name']], $p);
        }
        $seedUsers = [
            [
                'name' => 'Jacob',
                'email' => 'jacob@quotebill.in',
                'role' => 'Admin',
                'password' => 'password123',
            ],
            [
                'name' => 'Priya Nair',
                'email' => 'priya@quotebill.in',
                'role' => 'Staff',
                'password' => 'password123',
            ],
            [
                'name' => 'Arjun Kumar',
                'email' => 'arjun@quotebill.in',
                'role' => 'Viewer',
                'password' => 'password123',
            ],
        ];

        foreach ($seedUsers as $u) {
            User::firstOrCreate(['email' => $u['email']], $u);
        }
        CompanySetting::firstOrCreate(
            ['id' => 1],
            [
                'company_name' => 'QuoteBill Studio Pvt. Ltd.',
                'company_logo' => '',
                'gst_number' => '33AABCU9603R1ZM',
                'gst_percentage' => 18,
                'address' => '42, Anna Salai, Teynampet, Chennai - 600018, Tamil Nadu',
                'phone' => '+91 98400 12345',
                'email' => 'accounts@quotebill.in',
                'website' => 'www.quotebill.in',
                'footer_note' => 'Thank you for your business! Subject to local jurisdiction.',
                'quotation_template' => 'qt-indigo',
                'billing_template' => 'inv-periwinkle',
            ]
        );

        $quotes = [
            [
                'quote_code' => 'QT-1041',
                'customer_name' => 'Apex Interiors',
                'customer_email' => 'billing@apexinteriors.com',
                'customer_phone' => '+91 98401 22310',
                'title' => 'Modular Office Workstations',
                'date' => '2026-12-03',
                'valid_until' => '2026-12-18',
                'status' => 'Sent',
                'tax_rate' => 18,
                'discount' => 1500,
                'notes' => 'Includes delivery & on-site installation.',
                'items' => [
                    ['id' => 1, 'name' => 'Executive Desk Unit', 'qty' => 4, 'price' => 8500],
                    ['id' => 2, 'name' => 'Ergonomic Mesh Chair', 'qty' => 4, 'price' => 4200],
                ],
            ],
            [
                'quote_code' => 'QT-1040',
                'customer_name' => 'GreenLeaf Studio',
                'customer_email' => 'accounts@greenleaf.io',
                'customer_phone' => '+91 97890 45120',
                'title' => 'Brand Website & Portal',
                'date' => '2026-12-01',
                'valid_until' => '2026-12-15',
                'status' => 'Approved',
                'tax_rate' => 18,
                'discount' => 0,
                'notes' => '50% advance on approval.',
                'items' => [
                    ['id' => 1, 'name' => 'UI/UX Design Package', 'qty' => 1, 'price' => 18000],
                    ['id' => 2, 'name' => 'React Frontend Setup', 'qty' => 1, 'price' => 24000],
                ],
            ],
            [
                'quote_code' => 'QT-1039',
                'customer_name' => 'Horizon Traders',
                'customer_email' => 'orders@horizontraders.in',
                'customer_phone' => '+91 94431 77890',
                'title' => 'POS Hardware Bundle',
                'date' => '2026-11-28',
                'valid_until' => '2026-12-12',
                'status' => 'Draft',
                'tax_rate' => 12,
                'discount' => 500,
                'notes' => '1-year onsite warranty included.',
                'items' => [
                    ['id' => 1, 'name' => 'Thermal Receipt Printer', 'qty' => 3, 'price' => 4500],
                    ['id' => 2, 'name' => 'Barcode Scanner Pro', 'qty' => 3, 'price' => 2800],
                ],
            ],
        ];

        foreach ($quotes as $q) {
            Quotation::firstOrCreate(['quote_code' => $q['quote_code']], $q);
        }

        $bills = [
            [
                'bill_code' => 'INV-2085',
                'customer_name' => 'GreenLeaf Studio',
                'customer_email' => 'accounts@greenleaf.io',
                'quotation_id' => 'QT-1040',
                'title' => 'Brand Website & Portal (Phase 1)',
                'date' => '2026-12-02',
                'due_date' => '2026-12-10',
                'amount' => 49560,
                'paid_amount' => 49560,
                'status' => 'Paid',
                'method' => 'UPI / Bank Transfer',
            ],
            [
                'bill_code' => 'INV-2084',
                'customer_name' => 'Metro Logistics',
                'customer_email' => 'finance@metrologistics.com',
                'quotation_id' => 'QT-1035',
                'title' => 'Warehouse Rack Installation',
                'date' => '2026-11-29',
                'due_date' => '2026-12-06',
                'amount' => 34200,
                'paid_amount' => 15000,
                'status' => 'Pending',
                'method' => 'Bank Transfer',
            ],
            [
                'bill_code' => 'INV-2083',
                'customer_name' => 'Vanguard Retail',
                'customer_email' => 'pay@vanguardretail.in',
                'quotation_id' => 'QT-1031',
                'title' => 'Annual Display Maintenance',
                'date' => '2026-11-20',
                'due_date' => '2026-11-30',
                'amount' => 18500,
                'paid_amount' => 0,
                'status' => 'Overdue',
                'method' => 'Pending',
            ],
            [
                'bill_code' => 'INV-2082',
                'customer_name' => 'Kaveri Foods',
                'customer_email' => 'info@kaverifoods.com',
                'quotation_id' => 'QT-1028',
                'title' => 'Packaging Label Print Run',
                'date' => '2026-11-18',
                'due_date' => '2026-11-25',
                'amount' => 12800,
                'paid_amount' => 12800,
                'status' => 'Paid',
                'method' => 'Card',
            ],
        ];

        foreach ($bills as $b) {
            Bill::firstOrCreate(['bill_code' => $b['bill_code']], $b);
        }
    }
}
