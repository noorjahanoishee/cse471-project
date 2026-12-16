<?php

namespace Database\Seeders;

<<<<<<< HEAD
use App\Models\Booking;
use App\Models\PickupPoint;
use App\Models\Ride;
use App\Models\RouteDistance;
=======
use App\Models\AdminActionLog;
use App\Models\Booking;
use App\Models\Buddy;
use App\Models\CarpoolSquad;
use App\Models\CommuteSchedule;
use App\Models\Complaint;
use App\Models\PickupPoint;
use App\Models\Ride;
use App\Models\RouteDistance;
use App\Models\SquadMember;
>>>>>>> origin/main
use App\Models\SystemNotification;
use App\Models\User;
use App\Models\Vehicle;
use App\Services\FareCalculatorService;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Predefined BRACU Pickup Points & Campus Gates (No GPS required)
        $points = [
            'dhanmondi' => PickupPoint::create(['name' => 'Dhanmondi 27 (Rapa Plaza)', 'area' => 'Dhanmondi', 'landmark' => 'Opposite Rapa Plaza', 'is_campus_gate' => false]),
            'uttara'    => PickupPoint::create(['name' => 'Uttara Sector 7 (Jashimuddin)', 'area' => 'Uttara', 'landmark' => 'Jashimuddin Mor', 'is_campus_gate' => false]),
            'mirpur'    => PickupPoint::create(['name' => 'Mirpur 10 Circle', 'area' => 'Mirpur', 'landmark' => 'Metro Station Gate B', 'is_campus_gate' => false]),
            'gulshan'   => PickupPoint::create(['name' => 'Gulshan 2 Circle', 'area' => 'Gulshan', 'landmark' => 'DCC Market Corner', 'is_campus_gate' => false]),
            'banani'    => PickupPoint::create(['name' => 'Banani Road 11', 'area' => 'Banani', 'landmark' => 'Bridge Entrance', 'is_campus_gate' => false]),
            'bashundhara' => PickupPoint::create(['name' => 'Bashundhara R/A Main Gate', 'area' => 'Bashundhara', 'landmark' => 'Apollo Link Road', 'is_campus_gate' => false]),
            'mohammadpur' => PickupPoint::create(['name' => 'Mohammadpur Town Hall', 'area' => 'Mohammadpur', 'landmark' => 'Asad Avenue', 'is_campus_gate' => false]),
            'bracu_main' => PickupPoint::create(['name' => 'BRACU Merul Badda Main Gate', 'area' => 'Merul Badda', 'landmark' => 'Kha 224 Pragati Sarani', 'is_campus_gate' => true]),
            'bracu_gate2' => PickupPoint::create(['name' => 'BRACU Gate 2 (South)', 'area' => 'Merul Badda', 'landmark' => 'Hatirjheel Link Side', 'is_campus_gate' => true]),
        ];

        // 2. Predefined Distance Matrix & Standard Tolls (BDT)
        $routes = [
            ['dhanmondi', 'bracu_main', 11.4, 0],
            ['dhanmondi', 'bracu_gate2', 11.1, 0],
            ['uttara', 'bracu_main', 15.8, 80],    // Elevated Expressway optional toll
            ['uttara', 'bracu_gate2', 16.2, 80],
            ['mirpur', 'bracu_main', 13.5, 0],
            ['mirpur', 'bracu_gate2', 13.9, 0],
            ['gulshan', 'bracu_main', 4.6, 0],
            ['gulshan', 'bracu_gate2', 4.9, 0],
            ['banani', 'bracu_main', 6.2, 0],
            ['bashundhara', 'bracu_main', 7.8, 0],
            ['mohammadpur', 'bracu_main', 12.6, 0],
        ];

        foreach ($routes as [$from, $to, $km, $toll]) {
            RouteDistance::create([
                'from_point_id' => $points[$from]->id,
                'to_point_id' => $points[$to]->id,
                'distance_km' => $km,
                'default_toll_bdt' => $toll,
            ]);
        }

        // 3. Demo Users (Admin, Approved Driver, Pending Driver, Rider)
        $admin = User::create([
            'name' => 'BRACU System Admin',
            'email' => 'admin@bracu.ac.bd',
            'student_id' => 'ADMIN001',
            'phone' => '01700000001',
            'gender' => 'male',
            'home_area' => 'Merul Badda',
            'role' => 'admin',
            'driver_status' => 'not_applicable',
            'email_verified_at' => now(),
            'password' => 'password123',
        ]);

        $approvedDriver = User::create([
            'name' => 'Sazal Mondal',
            'email' => 'sazal.driver@g.bracu.ac.bd',
            'student_id' => '22201617',
            'phone' => '01711223344',
            'gender' => 'male',
            'home_area' => 'Uttara',
            'role' => 'driver',
            'license_number' => 'DL-DHK-2024-88912',
            'driver_status' => 'approved',
<<<<<<< HEAD
=======
            'emergency_contact_name' => 'Rashed Mondal',
            'emergency_contact_phone' => '01711009988',
            'emergency_contact_relation' => 'Sibling',
>>>>>>> origin/main
            'email_verified_at' => now(),
            'password' => 'password123',
        ]);

        $driverVehicle = Vehicle::create([
            'user_id' => $approvedDriver->id,
            'type' => 'Sedan',
            'model_name' => 'Toyota Corolla Axio',
            'plate_number' => 'DHAKA METRO-GA 34-8912',
            'seat_capacity' => 3,
            'color' => 'Pearl White',
            'fuel_type' => 'octane',
            'fuel_efficiency_km_per_unit' => 12.5,
            'fuel_price_per_unit' => 135.00,
        ]);

        $pendingDriver = User::create([
            'name' => 'Nafisur Rahman Nafis',
            'email' => 'nafis.driver@g.bracu.ac.bd',
            'student_id' => '23301055',
            'phone' => '01822334455',
            'gender' => 'male',
            'home_area' => 'Dhanmondi',
            'role' => 'driver',
            'license_number' => 'DL-DHK-2025-44109',
            'driver_status' => 'pending',
            'email_verified_at' => now(),
            'password' => 'password123',
        ]);

        Vehicle::create([
            'user_id' => $pendingDriver->id,
            'type' => 'Hatchback',
            'model_name' => 'Honda Fit Hybrid',
            'plate_number' => 'DHAKA METRO-GA 41-2201',
            'seat_capacity' => 3,
            'color' => 'Silver',
            'fuel_type' => 'hybrid',
            'fuel_efficiency_km_per_unit' => 18.0,
            'fuel_price_per_unit' => 135.00,
        ]);

        $rider = User::create([
            'name' => 'Lamisa Raisa Amin',
            'email' => 'lamisa.rider@g.bracu.ac.bd',
            'student_id' => '23201362',
            'phone' => '01933445566',
            'gender' => 'female',
            'home_area' => 'Uttara',
            'same_gender_only' => false,
            'role' => 'rider',
            'driver_status' => 'not_applicable',
<<<<<<< HEAD
=======
            'emergency_contact_name' => 'Farhana Amin',
            'emergency_contact_phone' => '01715556677',
            'emergency_contact_relation' => 'Parent',
            'emergency_contact_email' => 'farhana.amin@example.com',
>>>>>>> origin/main
            'email_verified_at' => now(),
            'password' => 'password123',
        ]);

        // 4. Sample Upcoming Ride & Bookings (1 Active, 1 Past Completed to demonstrate Contact Privacy)
        $calcService = new FareCalculatorService();

        $uttaraCalc = $calcService->calculate(15.8, 12.5, 135.0, 80.0, 1);
        $upcomingRide = Ride::create([
            'driver_id' => $approvedDriver->id,
            'vehicle_id' => $driverVehicle->id,
            'origin_point_id' => $points['uttara']->id,
            'destination_point_id' => $points['bracu_main']->id,
            'departure_time' => now()->addDays(1)->setTime(8, 0),
            'total_seats' => 3,
            'available_seats' => 2,
            'same_gender_only' => false,
            'distance_km' => 15.8,
            'fuel_efficiency_snapshot' => 12.5,
            'fuel_price_snapshot' => 135.0,
            'estimated_fuel_cost' => $uttaraCalc['fuel_cost_bdt'],
            'toll_cost' => 80.0,
            'total_non_profit_cost' => $uttaraCalc['total_non_profit_cost_bdt'],
            'vehicle_summary' => $driverVehicle->summary,
            'status' => 'open',
        ]);

        // Active Confirmed Booking (contact info visible)
<<<<<<< HEAD
        Booking::create([
=======
        $activeBooking = Booking::create([
>>>>>>> origin/main
            'ride_id' => $upcomingRide->id,
            'rider_id' => $rider->id,
            'pickup_point_id' => $points['uttara']->id,
            'seats_booked' => 1,
            'distance_km' => 15.8,
            'calculated_fare_share' => $uttaraCalc['total_non_profit_cost_bdt'],
            'status' => 'confirmed',
        ]);

        // Past Completed Ride & Booking (contact info hidden on past bookings)
        $dhanmondiCalc = $calcService->calculate(11.4, 12.5, 135.0, 0.0, 2);
        $pastRide = Ride::create([
            'driver_id' => $approvedDriver->id,
            'vehicle_id' => $driverVehicle->id,
            'origin_point_id' => $points['dhanmondi']->id,
            'destination_point_id' => $points['bracu_main']->id,
            'departure_time' => now()->subDays(3)->setTime(8, 30),
            'total_seats' => 3,
            'available_seats' => 1,
            'same_gender_only' => false,
            'distance_km' => 11.4,
            'fuel_efficiency_snapshot' => 12.5,
            'fuel_price_snapshot' => 135.0,
            'estimated_fuel_cost' => $dhanmondiCalc['fuel_cost_bdt'],
            'toll_cost' => 0.0,
            'total_non_profit_cost' => $dhanmondiCalc['total_non_profit_cost_bdt'],
            'vehicle_summary' => $driverVehicle->summary,
            'status' => 'completed',
        ]);

        Booking::create([
            'ride_id' => $pastRide->id,
            'rider_id' => $rider->id,
            'pickup_point_id' => $points['dhanmondi']->id,
            'seats_booked' => 1,
            'distance_km' => 11.4,
            'calculated_fare_share' => $dhanmondiCalc['cost_per_passenger_bdt'],
            'status' => 'completed',
        ]);

        // Second open ride (no booking yet)
        $gulshanCalc = $calcService->calculate(4.6, 12.5, 135.0, 0.0, 1);
        Ride::create([
            'driver_id' => $approvedDriver->id,
            'vehicle_id' => $driverVehicle->id,
            'origin_point_id' => $points['gulshan']->id,
            'destination_point_id' => $points['bracu_main']->id,
            'departure_time' => now()->addDays(2)->setTime(9, 15),
            'total_seats' => 3,
            'available_seats' => 3,
            'same_gender_only' => false,
            'distance_km' => 4.6,
            'fuel_efficiency_snapshot' => 12.5,
            'fuel_price_snapshot' => 135.0,
            'estimated_fuel_cost' => $gulshanCalc['fuel_cost_bdt'],
            'toll_cost' => 0.0,
            'total_non_profit_cost' => $gulshanCalc['total_non_profit_cost_bdt'],
            'vehicle_summary' => $driverVehicle->summary,
            'status' => 'open',
        ]);

        SystemNotification::notify(
            $admin->id,
            'Pending Driver Application',
            'Nafisur Rahman Nafis (ID: 23301055) is awaiting license & vehicle approval.',
<<<<<<< HEAD
            'warning'
        );
=======
            'warning',
            'admin_action'
        );

        // 5. Sample Module 1 Feature 4: Carpool Squad & Trusted Buddy Management
        $riderBuddy = Buddy::create([
            'user_id' => $rider->id,
            'buddy_user_id' => $approvedDriver->id,
            'name' => $approvedDriver->name,
            'phone' => $approvedDriver->phone,
            'pickup_area' => 'Uttara Sector 7 (Jashimuddin)',
            'neighborhood_building' => 'Sector 7, Road 12, House 18',
            'is_trusted' => true,
        ]);

        Buddy::create([
            'user_id' => $approvedDriver->id,
            'buddy_user_id' => $rider->id,
            'name' => $rider->name,
            'phone' => $rider->phone,
            'pickup_area' => 'Uttara Sector 7 (Jashimuddin)',
            'neighborhood_building' => 'Sector 7, Road 12, House 20',
            'is_trusted' => true,
        ]);

        $squad = CarpoolSquad::create([
            'creator_id' => $rider->id,
            'name' => 'Uttara Sector 7 Morning Crew',
            'neighborhood' => 'Uttara Sector 7, Road 12',
            'pickup_area' => 'Uttara Sector 7 (Jashimuddin)',
            'destination' => 'BRACU Merul Badda Main Gate',
            'description' => 'Private neighborhood squad for Sun–Thu 8:00 AM campus commutes.',
        ]);

        SquadMember::create([
            'squad_id' => $squad->id,
            'user_id' => $rider->id,
            'member_name' => $rider->name,
            'member_phone' => $rider->phone,
            'role' => 'leader',
            'status' => 'accepted',
            'invited_at' => now()->subDays(2),
        ]);

        SquadMember::create([
            'squad_id' => $squad->id,
            'buddy_id' => $riderBuddy->id,
            'user_id' => $approvedDriver->id,
            'member_name' => $approvedDriver->name,
            'member_phone' => $approvedDriver->phone,
            'role' => 'member',
            'status' => 'accepted',
            'invited_at' => now()->subDays(2),
        ]);

        CommuteSchedule::create([
            'squad_id' => $squad->id,
            'user_id' => $rider->id,
            'day_of_week' => 'Sun–Thu',
            'departure_time' => '08:00',
            'return_time' => '15:30',
            'pickup_point' => 'Uttara Sector 7 (Jashimuddin)',
            'destination' => 'BRACU Merul Badda Main Gate',
            'notes' => 'Meet near Jashimuddin Mor bus bay 5 minutes early.',
            'is_active' => true,
        ]);

        // 6. Sample Module 2 Feature 5: Disappearing In-System Notifications
        SystemNotification::notify(
            $rider->id,
            'Ride Request Accepted',
            'Sazal Mondal accepted your seat request for Uttara Sector 7 → BRACU Merul Badda Main Gate.',
            'success',
            'acceptance',
            $upcomingRide->id,
            true,
            7
        );

        // 7. Sample Module 3 Feature 5: Complaint & Logged Admin Action
        AdminActionLog::create([
            'admin_id' => $admin->id,
            'target_user_id' => $approvedDriver->id,
            'target_user_name' => $approvedDriver->name,
            'target_user_student_id' => $approvedDriver->student_id,
            'action' => 'approve_driver',
            'reason' => 'Initial driver license and Toyota Corolla Axio registration verified.',
            'acted_at' => now()->subDays(5),
        ]);

        Complaint::create([
            'reporter_id' => $rider->id,
            'reported_user_id' => $pendingDriver->id,
            'booking_id' => $activeBooking->id,
            'reason' => 'No-Show / Sudden Cancellation',
            'description' => 'Sample pending report for admin review demonstration: rider waited 15 minutes at pickup stop without prior notice.',
            'status' => 'pending',
        ]);
>>>>>>> origin/main
    }
}
