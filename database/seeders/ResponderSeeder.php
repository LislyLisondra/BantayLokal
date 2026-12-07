<?php

namespace Database\Seeders;

use App\Models\Responder;
use Illuminate\Database\Seeder;

/** SAMPLE DATA — replace with your barangay's real, verified contacts. */
class ResponderSeeder extends Seeder
{
    public function run(): void
    {
        $rows = [
            ['Sabang Fire & Rescue', 'FR', '#B45F06', 'Brgy 3, Sabang', 'Barangay Mini-Fire Tanker (1,500L)', 'VHF Ch. 14', '0917-501-2210', true],
            ['Medical Response Team', 'MD', '#2F5C99', 'Sabang Health Center', 'Barangay Ambulance (Unit 01)', 'VHF Ch. 16', '0927-881-3349', true],
            ['Brgy Police Substation', 'PN', '#1E7B34', 'Brgy Apartment area', 'Patrol Multicab (Unit 06)', 'VHF Ch. 10', '0908-662-3901', false],
            ['Barangay Tanod Patrol', 'BT', '#B03A6F', 'Every Purok', 'Patrol Multicab (Unit 03)', 'VHF Ch. 18', '0969-774-0591', true],
            ['Water Rescue Team', 'WR', '#0F766E', 'Purok 4 Riverside Dike', 'Motorized Inflatable Rescue Boat', 'VHF Ch. 12', '0917-555-0114', true],
            ['Barangay Operations Center', 'OC', '#6D4AB5', 'Barangay Hall', 'Base radio and hotline', 'VHF Ch. 1', '0917-555-0115', true],
        ];

        foreach ($rows as [$name, $initials, $color, $area, $equipment, $vhf, $phone, $available]) {
            Responder::create([
                'name' => $name, 'initials' => $initials, 'color' => $color, 'assigned_area' => $area,
                'equipment' => $equipment, 'vhf_channel' => $vhf, 'phone' => $phone, 'available' => $available,
            ]);
        }
    }
}