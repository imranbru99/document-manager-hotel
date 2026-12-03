<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\DocumentManagerHotelRecord;
use App\Models\DocumentManagerHotelParty;
use App\Models\DocumentManagerHotelCash;
use App\Models\DocumentManagerHotelCrew;
use App\Models\DocumentManagerHotelSupply;
use App\Models\DocumentManagerHotelDiary;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['admin', 'manager', 'staff'] as $role) {
            Role::findOrCreate($role);
        }

        $owner = User::query()->updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Boldmill Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+35300000566',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@document-manager-hotel.test'],
            [
                'name' => 'Elena Rossi Boldmill',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+353000005661',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@document-manager-hotel.test'],
            [
                'name' => 'Jonas Berg Boldmill',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+353000005662',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Boldmill',
            'legal_name' => 'Boldmill Document Manager Hotel',
            'tagline' => 'Document Manager Hotel in Dublin',
            'brand_color' => '#14532d',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Ireland',
            'city' => 'Dublin',
            'currency' => 'EUR',
            'address' => '666 Grafton Street, Dublin, Ireland',
            'timezone' => 'Europe/Dublin',
            'locale' => 'en_IE',
            'company_phone' => '+35300000566',
            'company_email' => 'hello@document-manager-hotel.test',
            'whatsapp' => '35300000566',
            'service_area' => 'Dublin, Ireland',
            'tax_name' => 'VAT',
            'tax_rate' => '23',
            'invoice_prefix' => 'BOLD-0566',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                DocumentManagerHotelRecord::query()->updateOrCreate(
            ['folio_no' => 'Document Manager Hotel record 1 · Elena Rossi Boldmill · Boldmill'],
            [
                'folio_no' => 'Document Manager Hotel record 1 · Elena Rossi Boldmill · Boldmill',
                'room_code' => 'Dublin Room 1',
                'checked_in' => true,
                'due_on' => '2026-12-27',
                'quantity_count' => 28,
                'condition_note' => 'Document Manager Hotel record 1 · Elena Rossi Boldmill · Boldmill is a hospitality row for Boldmill in Dublin, Ireland. The amount on this row is 1194.00 EUR. It belongs on the Document Manager Hotel book and is not reused by another application.'
            ]
        );
        DocumentManagerHotelRecord::query()->updateOrCreate(
            ['folio_no' => 'Document Manager Hotel record 2 · Jonas Berg Boldmill · Boldmill'],
            [
                'folio_no' => 'Document Manager Hotel record 2 · Jonas Berg Boldmill · Boldmill',
                'room_code' => 'Dublin Room 2',
                'checked_in' => false,
                'due_on' => '2026-12-01',
                'quantity_count' => 33,
                'condition_note' => 'Document Manager Hotel record 2 · Jonas Berg Boldmill · Boldmill is a hospitality row for Boldmill in Dublin, Ireland. The amount on this row is 1218.00 EUR. It belongs on the Document Manager Hotel book and is not reused by another application.'
            ]
        );
        DocumentManagerHotelRecord::query()->updateOrCreate(
            ['folio_no' => 'Document Manager Hotel record 3 · Ines Rossi Boldmill · Boldmill'],
            [
                'folio_no' => 'Document Manager Hotel record 3 · Ines Rossi Boldmill · Boldmill',
                'room_code' => 'Dublin Room 3',
                'checked_in' => true,
                'due_on' => '2026-12-02',
                'quantity_count' => 38,
                'condition_note' => 'Document Manager Hotel record 3 · Ines Rossi Boldmill · Boldmill is a hospitality row for Boldmill in Dublin, Ireland. The amount on this row is 1242.00 EUR. It belongs on the Document Manager Hotel book and is not reused by another application.'
            ]
        );
        DocumentManagerHotelRecord::query()->updateOrCreate(
            ['folio_no' => 'Document Manager Hotel record 4 · Hugo Berg Boldmill · Boldmill'],
            [
                'folio_no' => 'Document Manager Hotel record 4 · Hugo Berg Boldmill · Boldmill',
                'room_code' => 'Dublin Room 4',
                'checked_in' => false,
                'due_on' => '2026-12-03',
                'quantity_count' => 43,
                'condition_note' => 'Document Manager Hotel record 4 · Hugo Berg Boldmill · Boldmill is a hospitality row for Boldmill in Dublin, Ireland. The amount on this row is 1266.00 EUR. It belongs on the Document Manager Hotel book and is not reused by another application.'
            ]
        );
        DocumentManagerHotelParty::query()->updateOrCreate(
            ['guest_name' => 'Document Manager Hotel party 1 · Greta Rossi Boldmill · Boldmill'],
            [
                'guest_name' => 'Document Manager Hotel party 1 · Greta Rossi Boldmill · Boldmill',
                'folio_no' => 'Dublin Folio 1',
                'nights' => 28,
                'due_on' => '2026-12-27',
                'priority_band' => 'low',
                'channel_name' => 'Greta Rossi Boldmill'
            ]
        );
        DocumentManagerHotelParty::query()->updateOrCreate(
            ['guest_name' => 'Document Manager Hotel party 2 · Luca Berg Boldmill · Boldmill'],
            [
                'guest_name' => 'Document Manager Hotel party 2 · Luca Berg Boldmill · Boldmill',
                'folio_no' => 'Dublin Folio 2',
                'nights' => 33,
                'due_on' => '2026-12-01',
                'priority_band' => 'normal',
                'channel_name' => 'Luca Berg Boldmill'
            ]
        );
        DocumentManagerHotelParty::query()->updateOrCreate(
            ['guest_name' => 'Document Manager Hotel party 3 · Freya Rossi Boldmill · Boldmill'],
            [
                'guest_name' => 'Document Manager Hotel party 3 · Freya Rossi Boldmill · Boldmill',
                'folio_no' => 'Dublin Folio 3',
                'nights' => 38,
                'due_on' => '2026-12-02',
                'priority_band' => 'high',
                'channel_name' => 'Freya Rossi Boldmill'
            ]
        );
        DocumentManagerHotelParty::query()->updateOrCreate(
            ['guest_name' => 'Document Manager Hotel party 4 · Mateo Berg Boldmill · Boldmill'],
            [
                'guest_name' => 'Document Manager Hotel party 4 · Mateo Berg Boldmill · Boldmill',
                'folio_no' => 'Dublin Folio 4',
                'nights' => 43,
                'due_on' => '2026-12-03',
                'priority_band' => 'urgent',
                'channel_name' => 'Mateo Berg Boldmill'
            ]
        );
        DocumentManagerHotelCash::query()->updateOrCreate(
            ['money_title' => 'Document Manager Hotel cash 1 · Clara Rossi Boldmill · Boldmill'],
            [
                'money_title' => 'Document Manager Hotel cash 1 · Clara Rossi Boldmill · Boldmill',
                'due_on' => '2026-12-27',
                'net_amount' => 1216.00,
                'reference_code' => 'Dublin Reference 1',
                'late_fee' => 1216.00,
                'money_note' => 'Document Manager Hotel cash 1 · Clara Rossi Boldmill · Boldmill is a hospitality row for Boldmill in Dublin, Ireland. The amount on this row is 1216.00 EUR. It belongs on the Money · Boldmill book and is not reused by another application.'
            ]
        );
        DocumentManagerHotelCash::query()->updateOrCreate(
            ['money_title' => 'Document Manager Hotel cash 2 · Soren Berg Boldmill · Boldmill'],
            [
                'money_title' => 'Document Manager Hotel cash 2 · Soren Berg Boldmill · Boldmill',
                'due_on' => '2026-12-01',
                'net_amount' => 1240.00,
                'reference_code' => 'Dublin Reference 2',
                'late_fee' => 1240.00,
                'money_note' => 'Document Manager Hotel cash 2 · Soren Berg Boldmill · Boldmill is a hospitality row for Boldmill in Dublin, Ireland. The amount on this row is 1240.00 EUR. It belongs on the Money · Boldmill book and is not reused by another application.'
            ]
        );
        DocumentManagerHotelCash::query()->updateOrCreate(
            ['money_title' => 'Document Manager Hotel cash 3 · Petra Rossi Boldmill · Boldmill'],
            [
                'money_title' => 'Document Manager Hotel cash 3 · Petra Rossi Boldmill · Boldmill',
                'due_on' => '2026-12-02',
                'net_amount' => 1264.00,
                'reference_code' => 'Dublin Reference 3',
                'late_fee' => 1264.00,
                'money_note' => 'Document Manager Hotel cash 3 · Petra Rossi Boldmill · Boldmill is a hospitality row for Boldmill in Dublin, Ireland. The amount on this row is 1264.00 EUR. It belongs on the Money · Boldmill book and is not reused by another application.'
            ]
        );
        DocumentManagerHotelCash::query()->updateOrCreate(
            ['money_title' => 'Document Manager Hotel cash 4 · Nolan Berg Boldmill · Boldmill'],
            [
                'money_title' => 'Document Manager Hotel cash 4 · Nolan Berg Boldmill · Boldmill',
                'due_on' => '2026-12-03',
                'net_amount' => 1288.00,
                'reference_code' => 'Dublin Reference 4',
                'late_fee' => 1288.00,
                'money_note' => 'Document Manager Hotel cash 4 · Nolan Berg Boldmill · Boldmill is a hospitality row for Boldmill in Dublin, Ireland. The amount on this row is 1288.00 EUR. It belongs on the Money · Boldmill book and is not reused by another application.'
            ]
        );
        DocumentManagerHotelCrew::query()->updateOrCreate(
            ['crew_name' => 'Document Manager Hotel crew 1 · Elena Rossi Boldmill · Boldmill'],
            [
                'crew_name' => 'Document Manager Hotel crew 1 · Elena Rossi Boldmill · Boldmill',
                'hourly_rate' => 1227.00,
                'hired_on' => '2026-12-27',
                'review_on' => '2026-12-27',
                'emergency_name' => 'Elena Rossi Boldmill',
                'language_name' => 'Elena Rossi Boldmill'
            ]
        );
        DocumentManagerHotelCrew::query()->updateOrCreate(
            ['crew_name' => 'Document Manager Hotel crew 2 · Jonas Berg Boldmill · Boldmill'],
            [
                'crew_name' => 'Document Manager Hotel crew 2 · Jonas Berg Boldmill · Boldmill',
                'hourly_rate' => 1251.00,
                'hired_on' => '2026-12-01',
                'review_on' => '2026-12-01',
                'emergency_name' => 'Jonas Berg Boldmill',
                'language_name' => 'Jonas Berg Boldmill'
            ]
        );
        DocumentManagerHotelCrew::query()->updateOrCreate(
            ['crew_name' => 'Document Manager Hotel crew 3 · Ines Rossi Boldmill · Boldmill'],
            [
                'crew_name' => 'Document Manager Hotel crew 3 · Ines Rossi Boldmill · Boldmill',
                'hourly_rate' => 1275.00,
                'hired_on' => '2026-12-02',
                'review_on' => '2026-12-02',
                'emergency_name' => 'Ines Rossi Boldmill',
                'language_name' => 'Ines Rossi Boldmill'
            ]
        );
        DocumentManagerHotelCrew::query()->updateOrCreate(
            ['crew_name' => 'Document Manager Hotel crew 4 · Hugo Berg Boldmill · Boldmill'],
            [
                'crew_name' => 'Document Manager Hotel crew 4 · Hugo Berg Boldmill · Boldmill',
                'hourly_rate' => 1299.00,
                'hired_on' => '2026-12-03',
                'review_on' => '2026-12-03',
                'emergency_name' => 'Hugo Berg Boldmill',
                'language_name' => 'Hugo Berg Boldmill'
            ]
        );
        DocumentManagerHotelSupply::query()->updateOrCreate(
            ['supplier_name' => 'Document Manager Hotel supply 1 · Greta Rossi Boldmill · Boldmill'],
            [
                'supplier_name' => 'Document Manager Hotel supply 1 · Greta Rossi Boldmill · Boldmill',
                'pack_qty' => 28,
                'preferred' => true,
                'contract_until' => '2026-12-27',
                'quality_ok' => true,
                'warehouse_name' => 'Greta Rossi Boldmill'
            ]
        );
        DocumentManagerHotelSupply::query()->updateOrCreate(
            ['supplier_name' => 'Document Manager Hotel supply 2 · Luca Berg Boldmill · Boldmill'],
            [
                'supplier_name' => 'Document Manager Hotel supply 2 · Luca Berg Boldmill · Boldmill',
                'pack_qty' => 33,
                'preferred' => false,
                'contract_until' => '2026-12-01',
                'quality_ok' => false,
                'warehouse_name' => 'Luca Berg Boldmill'
            ]
        );
        DocumentManagerHotelSupply::query()->updateOrCreate(
            ['supplier_name' => 'Document Manager Hotel supply 3 · Freya Rossi Boldmill · Boldmill'],
            [
                'supplier_name' => 'Document Manager Hotel supply 3 · Freya Rossi Boldmill · Boldmill',
                'pack_qty' => 38,
                'preferred' => true,
                'contract_until' => '2026-12-02',
                'quality_ok' => true,
                'warehouse_name' => 'Freya Rossi Boldmill'
            ]
        );
        DocumentManagerHotelSupply::query()->updateOrCreate(
            ['supplier_name' => 'Document Manager Hotel supply 4 · Mateo Berg Boldmill · Boldmill'],
            [
                'supplier_name' => 'Document Manager Hotel supply 4 · Mateo Berg Boldmill · Boldmill',
                'pack_qty' => 43,
                'preferred' => false,
                'contract_until' => '2026-12-03',
                'quality_ok' => false,
                'warehouse_name' => 'Mateo Berg Boldmill'
            ]
        );
        DocumentManagerHotelDiary::query()->updateOrCreate(
            ['entry_title' => 'Document Manager Hotel diary 1 · Clara Rossi Boldmill · Boldmill'],
            [
                'entry_title' => 'Document Manager Hotel diary 1 · Clara Rossi Boldmill · Boldmill',
                'location_name' => 'Clara Rossi Boldmill',
                'follow_up_on' => '2026-12-27',
                'entry_body' => 'Document Manager Hotel diary 1 · Clara Rossi Boldmill · Boldmill is a hospitality row for Boldmill in Dublin, Ireland. The amount on this row is 1249.00 EUR. It belongs on the Diary · Boldmill book and is not reused by another application.',
                'severity' => 'info',
                'next_step' => 'Dublin Next step 1'
            ]
        );
        DocumentManagerHotelDiary::query()->updateOrCreate(
            ['entry_title' => 'Document Manager Hotel diary 2 · Soren Berg Boldmill · Boldmill'],
            [
                'entry_title' => 'Document Manager Hotel diary 2 · Soren Berg Boldmill · Boldmill',
                'location_name' => 'Soren Berg Boldmill',
                'follow_up_on' => '2026-12-01',
                'entry_body' => 'Document Manager Hotel diary 2 · Soren Berg Boldmill · Boldmill is a hospitality row for Boldmill in Dublin, Ireland. The amount on this row is 1273.00 EUR. It belongs on the Diary · Boldmill book and is not reused by another application.',
                'severity' => 'watch',
                'next_step' => 'Dublin Next step 2'
            ]
        );
        DocumentManagerHotelDiary::query()->updateOrCreate(
            ['entry_title' => 'Document Manager Hotel diary 3 · Petra Rossi Boldmill · Boldmill'],
            [
                'entry_title' => 'Document Manager Hotel diary 3 · Petra Rossi Boldmill · Boldmill',
                'location_name' => 'Petra Rossi Boldmill',
                'follow_up_on' => '2026-12-02',
                'entry_body' => 'Document Manager Hotel diary 3 · Petra Rossi Boldmill · Boldmill is a hospitality row for Boldmill in Dublin, Ireland. The amount on this row is 1297.00 EUR. It belongs on the Diary · Boldmill book and is not reused by another application.',
                'severity' => 'act',
                'next_step' => 'Dublin Next step 3'
            ]
        );
        DocumentManagerHotelDiary::query()->updateOrCreate(
            ['entry_title' => 'Document Manager Hotel diary 4 · Nolan Berg Boldmill · Boldmill'],
            [
                'entry_title' => 'Document Manager Hotel diary 4 · Nolan Berg Boldmill · Boldmill',
                'location_name' => 'Nolan Berg Boldmill',
                'follow_up_on' => '2026-12-03',
                'entry_body' => 'Document Manager Hotel diary 4 · Nolan Berg Boldmill · Boldmill is a hospitality row for Boldmill in Dublin, Ireland. The amount on this row is 1321.00 EUR. It belongs on the Diary · Boldmill book and is not reused by another application.',
                'severity' => 'stop',
                'next_step' => 'Dublin Next step 4'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'document-manager-hotel-open'],
            [
                'title' => 'How Boldmill opens Document Manager Hotel',
                'excerpt' => 'Dublin is where Boldmill put Document Manager Hotel. The desk covers the sale, the work, the stock, and the staff rota.',
                'body' => 'Boldmill in Dublin runs Document Manager Hotel from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'document-manager-hotel-monday'],
            [
                'title' => 'Document Manager Hotel Monday checklist',
                'category' => 'hospitality',
                'body' => 'Open Document Manager Hotel, then Money · Boldmill, then Diary · Boldmill. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
