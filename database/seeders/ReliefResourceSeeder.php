<?php

namespace Database\Seeders;

use App\Models\ReliefResource;
use Illuminate\Database\Seeder;

class ReliefResourceSeeder extends Seeder
{
    public function run(): void
    {
        $hall = 'Barangay Hall Relief Warehouse';
        $pharmacy = 'Barangay Health Station Pharmacy';

        // Sample/mock data for demonstration only.
        $rows = [
            ['DSWD Standard Family Food Packs (6kg Rice + Canned Goods)', $hall, 'Food Supplies', 'boxes', 500, 450, '2026-09-23'],
            ['Purified Drinking Water (5-Gallon Sealed Containers)', $hall, 'Food Supplies', 'boxes', 400, 400, '2026-09-23'],
            ['Ready-to-Eat Meal Packs (Canned Goods, Biscuits, Coffee)', $hall, 'Food Supplies', 'boxes', 350, 300, '2026-09-23'],
            ['Powdered Milk & Nutribun Packs (Infant & Child Feeding)', $hall, 'Food Supplies', 'packs', 200, 180, '2026-09-23'],
            ['Family Hygiene & Dignity Kits (Soap, Blankets, Mats)', $hall, 'Emergency Supplies', 'kits', 300, 290, '2026-09-23'],
            ['Motorized Inflatable Flood Rescue Boat (8-Person Capacity)', 'Purok 2 Riverside Staging Point', 'Rescue Equipment', 'boats', 4, 4, '2025-05-14'],
            ['Barangay Emergency Medical Ambulance (ALS Equipped)', 'Barangay Hall Emergency Bay', 'Rescue Equipment', 'vehicle', 1, 1, '2025-05-14'],
            ['Maintenance Medicine Packs (Anti-Hypertensive, Insulin, Paracetamol)', $pharmacy, 'Medical Supplies', 'packs', 80, 80, '2026-09-23'],
            ['First Aid Kits (Standard, 50-Item Set)', $pharmacy, 'Medical Supplies', 'kits', 60, 55, '2026-09-23'],
            ['Oral Rehydration Salts & IV Fluids (Dehydration Treatment)', $pharmacy, 'Medical Supplies', 'packs', 120, 110, '2026-09-23'],
            ['Emergency Shelter Tents (6-Person Family Tents)', $hall, 'Shelter', 'units', 150, 130, '2026-09-23'],
            ['Two-Way Radio Handsets (VHF, Rechargeable)', 'Barangay Operations Center', 'Communication Equipment', 'units', 25, 20, '2026-09-23'],
        ];

        foreach ($rows as [$name, $location, $category, $unit, $total, $available, $date]) {
            ReliefResource::create(compact('name', 'location', 'category', 'unit', 'total', 'available') + ['date_added' => $date]);
        }
    }
}
