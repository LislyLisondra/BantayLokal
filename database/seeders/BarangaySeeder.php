<?php

namespace Database\Seeders;

use App\Models\Advisory;
use App\Models\HazardZone;
use App\Models\Household;
use App\Models\Incident;
use Illuminate\Database\Seeder;


class BarangaySeeder extends Seeder
{
    public function run(): void
    {
        $this->zones();
        $this->households();
        $this->advisories();
        $this->incidents();
    }

    private function zones(): void
    {
        
                $zones = [
            ['Sabang Riverside Dike', 'Purok 4', 'High', 'Critical Inundation Zone (within 15 meters of river dike). Historical flood reaches up to 1.9 meters during Typhoon Carina / Ondoy.', 9.79688, 125.47212],
            ['Surigao River Bank', 'Purok 2', 'High', 'Riverbank flood zone exposed to rising river levels during heavy rain and high tide.', 9.79662, 125.47442],
            ['Sabang Coastal Edge', 'Purok 1', 'High', 'Low-lying coastal area exposed to storm surge and high tide flooding.', 9.79892, 125.46778],
            ['Sabang-Lipata Road Lowland', 'Purok 2', 'Moderate', 'Low-lying area with occasional flooding during prolonged heavy rain.', 9.79811, 125.47070],
            ['Sabang Elementary School Area', 'Purok 3', 'Moderate', 'Flood-prone during typhoons; roads may become impassable for short periods.', 9.79743, 125.47130],
            ['Eastern Residential Cluster', 'Purok 5', 'Moderate', 'Occasional ponding and slow drainage after heavy rainfall.', 9.79676, 125.47602],
            ['Inner Residential Area', 'Purok 4', 'Low', 'Elevated ground with no recorded flooding or landslide events.', 9.79400, 125.47825],
            ['Upland Residential Area', 'Purok 5', 'Low', 'Stable, elevated ground with good drainage.', 9.79333, 125.48022],
        ];

        foreach ($zones as [$name, $purok, $risk, $details, $lat, $lng]) {
            HazardZone::create([
                'name' => $name, 'purok' => $purok, 'risk_level' => $risk,
                'hazard_details' => $details, 'latitude' => $lat, 'longitude' => $lng,
            ]);
        }
    }

    private function households(): void
    {
        
        $data = [
            ['01335', 'Mendoza', '0917-555-0101', 'High', 'Purok 4', 'Bolluzos Sabang', [
                ['Ramon Mendoza', 45, 'Male', 'Fisherman', 'None'],
                ['Luz Mendoza', 42, 'Female', 'Market vendor', 'None'],
                ['Jomar Mendoza', 17, 'Male', 'Student', 'None'],
                ['Aira Mendoza', 9, 'Female', 'Student', 'Child'],
                ['Pacita Mendoza', 71, 'Female', 'Retired', 'Senior citizen'],
            ]],
            ['01336', 'Ocampo', '0917-555-0102', 'High', 'Purok 4', 'Bolluzos Sabang', [
                ['Eduardo Ocampo', 52, 'Male', 'Tricycle driver', 'None'],
                ['Marites Ocampo', 49, 'Female', 'Housewife', 'None'],
                ['Kevin Ocampo', 22, 'Male', 'Construction worker', 'None'],
                ['Bea Ocampo', 14, 'Female', 'Student', 'None'],
            ]],
            ['01337', 'Villanueva', '0917-555-0103', 'High', 'Purok 4', 'Bolluzos Sabang', [
                ['Alfredo Villanueva', 63, 'Male', 'Retired', 'Senior citizen'],
                ['Remedios Villanueva', 60, 'Female', 'Housewife', 'Senior citizen'],
                ['Dennis Villanueva', 35, 'Male', 'Fisherman', 'None'],
            ]],
            ['01338', 'San Marino', '0917-555-0104', 'High', 'Purok 1', 'Sabang-Lipata Road', [
                ['Rosa San Marino', 72, 'Female', 'Retired', 'Senior citizen'],
                ['Teodoro San Marino', 75, 'Male', 'Retired', 'Senior citizen'],
                ['Gloria San Marino', 48, 'Female', 'Sari-sari store owner', 'None'],
                ['Ernesto San Marino', 50, 'Male', 'Fisherman', 'None'],
                ['Jessa San Marino', 25, 'Female', 'Cashier', 'Pregnant'],
                ['Mark San Marino', 23, 'Male', 'Welder', 'None'],
                ['Lea San Marino', 12, 'Female', 'Student', 'Child'],
                ['Rico San Marino', 6, 'Male', null, 'Child'],
                ['Nina San Marino', 1, 'Female', null, 'Infant'],
            ]],
            ['01339', 'Edradan', '0917-555-0105', 'High', 'Purok 2', 'Sabang-Lipata Road', [
                ['Jose Edradan', 46, 'Male', 'Carpenter', 'Mobility impairment'],
                ['Cynthia Edradan', 44, 'Female', 'Teacher', 'None'],
                ['Paolo Edradan', 19, 'Male', 'Student', 'None'],
                ['Joy Edradan', 16, 'Female', 'Student', 'None'],
                ['Mario Edradan', 8, 'Male', 'Student', 'Child'],
            ]],
            ['01340', 'De Leon', '0917-555-0106', 'Low', 'Purok 2', 'Sabang-Lipata Road', [
                ['Maria De Leon', 34, 'Female', 'Nurse', 'Pregnant'],
                ['Antonio De Leon', 36, 'Male', 'Electrician', 'None'],
                ['Sofia De Leon', 7, 'Female', 'Student', 'Child'],
                ['Lorna De Leon', 66, 'Female', 'Retired', 'Senior citizen'],
            ]],
            ['01341', 'Reyes', '0917-555-0107', 'Moderate', 'Purok 2', 'Sabang-Lipata Road', [
                ['Benjamin Reyes', 41, 'Male', 'Driver', 'None'],
                ['Carmela Reyes', 39, 'Female', 'Housewife', 'None'],
                ['Daniel Reyes', 11, 'Male', 'Student', 'Child'],
            ]],
            ['01342', 'Santos', '0917-555-0108', 'Moderate', 'Purok 3', 'Sabang Elementary Road', [
                ['Miguel Santos', 31, 'Male', 'Security guard', 'None'],
                ['Angelica Santos', 29, 'Female', 'Call center agent', 'None'],
                ['Lucas Santos', 3, 'Male', null, 'Child'],
                ['Nena Santos', 68, 'Female', 'Retired', 'Senior citizen'],
            ]],
            ['01343', 'Dalisay', '0917-555-0109', 'Low', 'Purok 5', 'Sabang East Road', [
                ['Carlo Dalisay', 27, 'Male', 'Mechanic', 'None'],
                ['Rowena Dalisay', 54, 'Female', 'Seamstress', 'None'],
                ['Felix Dalisay', 58, 'Male', 'Fisherman', 'None'],
                ['Trisha Dalisay', 24, 'Female', 'Nursing aide', 'None'],
                ['Joel Dalisay', 20, 'Male', 'Student', 'None'],
                ['Mikaela Dalisay', 10, 'Female', 'Student', 'Child'],
            ]],
            ['01344', 'Lacson', '0917-555-0110', 'Moderate', 'Purok 5', 'Sabang East Road', [
                ['Gerardo Lacson', 55, 'Male', 'Farmer', 'None'],
                ['Imelda Lacson', 53, 'Female', 'Vendor', 'None'],
                ['Harvey Lacson', 26, 'Male', 'Delivery rider', 'None'],
            ]],
            ['01345', 'Mejes', '0917-555-0111', 'Low', 'Purok 4', 'Sabang Inner Road', [
                ['Ana Mejes', 8, 'Female', 'Student', 'Child'],
                ['Rolando Mejes', 38, 'Male', 'Boatman', 'None'],
                ['Shirley Mejes', 36, 'Female', 'Housewife', 'None'],
            ]],
            ['01346', 'Abella', '0917-555-0112', 'Moderate', 'Purok 3', 'Sabang Elementary Road', [
                ['Nestor Abella', 47, 'Male', 'Barangay tanod', 'None'],
                ['Cora Abella', 45, 'Female', 'Market vendor', 'None'],
                ['Ian Abella', 13, 'Male', 'Student', 'None'],
            ]],
        ];

        foreach ($data as [$no, $family, $contact, $risk, $purok, $street, $members]) {
            $household = Household::create([
                'household_no' => $no, 'family_name' => $family, 'contact_number' => $contact,
                'risk_level' => $risk, 'purok' => $purok, 'street_address' => $street,
            ]);

            foreach ($members as [$name, $age, $gender, $occupation, $vulnerability]) {
                $household->residents()->create([
                    'full_name' => $name, 'age' => $age, 'gender' => $gender,
                    'occupation' => $occupation, 'special_vulnerability' => $vulnerability,
                ]);
            }
        }
    }

    private function advisories(): void
    {
        Advisory::create([
            'type' => 'LPA', 'level' => 'warning', 'title' => 'Low Pressure Area monitored',
            'message' => 'A low pressure area is being monitored by weather authorities. Residents of low-lying puroks should prepare emergency kits and follow official updates.',
            'starts_at' => now()->subHour(), 'ends_at' => now()->addDays(2),
        ]);

        Advisory::create([
            'type' => 'High Tide', 'level' => 'info', 'title' => 'High tide expected this evening',
            'message' => 'High tide is expected along the Surigao River. Avoid riverbank areas and secure boats and belongings.',
            'starts_at' => now()->subHour(), 'ends_at' => now()->addDay(),
        ]);
    }

           private function incidents(): void
    {
        // [title, location, reporter, reported when, status, image (optional)]
        $items = [
            ['Flooded road near Sabang Elementary', 'Sabang, Brgy. 3', 'J. Santos', now()->subHours(2), 'Pending', 'images/incidents/flooded-road.jpg'],
            ['Nabali na poste sa kuryente', 'Sabang, near Gym', 'M. Reyes', now()->subHours(5), 'Pending', 'images/incidents/fallen-pole.jpg'],
            ['Rising water level at the river dike', 'Purok 4 Riverside Dike', 'R. Mendoza', now()->subMinutes(45), 'Pending', null],
            ['Fallen tree blocking Barangay road', 'Brgy. Apartment Road', 'A. Santos', now()->subDay(), 'Resolved', 'images/incidents/fallen-tree.jpg'],
            ['Roof blown off during strong winds', 'Purok 2, Sabang-Lipata Road', 'C. Dalisay', now()->subDays(2), 'Resolved', null],
            ['Clogged drainage causing ponding', 'Sabang-Lipata Road', 'E. Edradan', now()->subDays(3), 'Pending', null],
        ];

        foreach ($items as [$title, $location, $reporter, $when, $status, $image]) {
            Incident::create([
                'title'         => $title,
                'location'      => $location,
                'reporter_name' => $reporter,
                'status'        => $status,
                'image_path'    => $image,
                'reported_at'   => $when,
                'resolved_at'   => $status === 'Resolved' ? $when->copy()->addHours(3) : null,
            ]);
        }
    }
}
