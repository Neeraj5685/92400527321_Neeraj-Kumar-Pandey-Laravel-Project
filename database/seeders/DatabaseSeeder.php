<?php

namespace Database\Seeders;

use App\Models\BusPass;
use App\Models\BusRoute;
use App\Models\PassApplication;
use App\Models\PassRenewal;
use App\Models\PassType;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Create Default Assets (Directories and sample files)
        if (!file_exists(public_path('images'))) {
            mkdir(public_path('images'), 0777, true);
        }
        if (!file_exists(storage_path('app/public/photos'))) {
            mkdir(storage_path('app/public/photos'), 0777, true);
        }
        if (!file_exists(storage_path('app/documents'))) {
            mkdir(storage_path('app/documents'), 0777, true);
        }

        // Generate sample avatar image if GD is available
        if (function_exists('imagecreatetruecolor')) {
            $avatarPath = public_path('images/avatar-default.png');
            if (!file_exists($avatarPath)) {
                $img = imagecreatetruecolor(200, 200);
                $bg = imagecolorallocate($img, 30, 58, 138); // Deep Navy
                $fg = imagecolorallocate($img, 240, 244, 248);
                imagefill($img, 0, 0, $bg);
                imagefilledellipse($img, 100, 75, 60, 60, $fg);
                imagefilledarc($img, 100, 185, 140, 130, 180, 360, $fg, IMG_ARC_PIE);
                imagepng($img, $avatarPath);
                imagedestroy($img);
            }

            $samplePhotoPath = storage_path('app/public/photos/sample_avatar.png');
            if (!file_exists($samplePhotoPath) && file_exists($avatarPath)) {
                copy($avatarPath, $samplePhotoPath);
            }
        }

        $dummyDoc = storage_path('app/documents/sample_document.pdf');
        if (!file_exists($dummyDoc)) {
            file_put_contents($dummyDoc, "%PDF-1.4\n% Bus Pass System Verification Document\nEOF");
        }

        $dummyIdCard = storage_path('app/documents/sample_id_card.pdf');
        if (!file_exists($dummyIdCard)) {
            file_put_contents($dummyIdCard, "%PDF-1.4\n% Marwadi University Official ID Card\nEOF");
        }

        $dummyProof = storage_path('app/documents/sample_identity_proof.pdf');
        if (!file_exists($dummyProof)) {
            file_put_contents($dummyProof, "%PDF-1.4\n% Government Issued Identity Proof\nEOF");
        }

        // 2. Administrator Account
        $admin = User::firstOrCreate(
            ['email' => 'admin@buspass.test'],
            [
                'name' => 'System Administrator',
                'password' => Hash::make('password123'),
                'role' => 'admin',
                'user_type' => 'faculty',
                'phone' => '9876543210',
            ]
        );

        // 3. Demo Applicants (Students & Faculty)
        $applicantsData = [
            ['name' => 'Neeraj Pandey', 'email' => 'neerajpandey55@gmail.com', 'user_type' => 'student', 'phone' => '9876543210'],
            ['name' => 'Vicky Singh', 'email' => 'vicky56085@gmail.com', 'user_type' => 'faculty', 'phone' => '9876543211'],
            ['name' => 'Rahul Sharma', 'email' => 'applicant@buspass.test', 'user_type' => 'student', 'phone' => '9876500001'],
            ['name' => 'Rahul Sharma (Student)', 'email' => 'student@buspass.test', 'user_type' => 'student', 'phone' => '9876500001'],
            ['name' => 'Prof. Priya Patel', 'email' => 'priya.patel@buspass.test', 'user_type' => 'faculty', 'phone' => '9876500002'],
            ['name' => 'Prof. Priya Patel (Faculty)', 'email' => 'faculty@buspass.test', 'user_type' => 'faculty', 'phone' => '9876500002'],
            ['name' => 'Amit Verma', 'email' => 'amit.verma@buspass.test', 'user_type' => 'student', 'phone' => '9876500003'],
            ['name' => 'Sneha Reddy', 'email' => 'sneha.reddy@buspass.test', 'user_type' => 'student', 'phone' => '9876500004'],
            ['name' => 'Dr. Vikram Singh', 'email' => 'vikram.singh@buspass.test', 'user_type' => 'faculty', 'phone' => '9876500005'],
            ['name' => 'Anjali Mehta', 'email' => 'anjali.mehta@buspass.test', 'user_type' => 'student', 'phone' => '9876500006'],
            ['name' => 'Rohit Kumar', 'email' => 'rohit.kumar@buspass.test', 'user_type' => 'student', 'phone' => '9876500007'],
            ['name' => 'Pooja Nair', 'email' => 'pooja.nair@buspass.test', 'user_type' => 'student', 'phone' => '9876500008'],
            ['name' => 'Sandeep Yadav', 'email' => 'sandeep.yadav@buspass.test', 'user_type' => 'faculty', 'phone' => '9876500009'],
            ['name' => 'Divya Joshi', 'email' => 'divya.joshi@buspass.test', 'user_type' => 'student', 'phone' => '9876500010'],
        ];

        $applicants = [];
        foreach ($applicantsData as $data) {
            $applicants[$data['email']] = User::updateOrCreate(
                ['email' => $data['email']],
                [
                    'name' => $data['name'],
                    'password' => Hash::make('password123'),
                    'role' => 'applicant',
                    'user_type' => $data['user_type'],
                    'phone' => $data['phone'],
                ]
            );
        }

        // 4. Bus Routes (Route 1 Fixed from Marwadi University, all routes originate at Marwadi University)
        $routesData = [
            [
                'id' => 1,
                'route_name' => 'Route 1 - Ratanpar Express',
                'source' => 'Marwadi University',
                'destination' => 'Ratanpar',
                'description' => 'Fixed University Route directly connecting Marwadi University campus to Ratanpar.',
                'fare' => 10.00,
                'is_fixed' => true,
                'is_active' => true,
            ],
            [
                'id' => 2,
                'route_name' => 'Route 2 - Madhapar Line',
                'source' => 'Marwadi University',
                'destination' => 'Madhapar',
                'description' => 'Direct connector line between Marwadi University and Madhapar junction.',
                'fare' => 15.00,
                'is_fixed' => false,
                'is_active' => true,
            ],
            [
                'id' => 3,
                'route_name' => 'Route 3 - Bedi Connector',
                'source' => 'Marwadi University',
                'destination' => 'Bedi',
                'description' => 'Serves commuters traveling between Marwadi University and Bedi area.',
                'fare' => 20.00,
                'is_fixed' => false,
                'is_active' => true,
            ],
            [
                'id' => 4,
                'route_name' => 'Route 4 - Rajkot Central Shuttle',
                'source' => 'Marwadi University',
                'destination' => 'Rajkot Central Bus Station',
                'description' => 'City center connector connecting Marwadi University to central transit hubs.',
                'fare' => 25.00,
                'is_fixed' => false,
                'is_active' => true,
            ],
            [
                'id' => 5,
                'route_name' => 'Route 5 - Gondal Chowkdi Express',
                'source' => 'Marwadi University',
                'destination' => 'Gondal Chowkdi',
                'description' => 'Express route from Marwadi University to Gondal bypass and ring road.',
                'fare' => 30.00,
                'is_fixed' => false,
                'is_active' => true,
            ],
        ];

        $routes = [];
        foreach ($routesData as $r) {
            $routes[$r['id']] = BusRoute::updateOrCreate(['id' => $r['id']], $r);
        }

        // 5. Dynamic Pass Categories (Student and Faculty with Automated Discounts)
        $passTypesData = [
            [
                'id' => 1,
                'name' => 'Student Monthly Pass (30 Days)',
                'user_type' => 'student',
                'duration_days' => 30,
                'discount_percentage' => 0.00,
                'price' => 300.00,
                'description' => 'Standard 30-day student transit pass for daily commute on designated route.',
                'is_active' => true,
            ],
            [
                'id' => 2,
                'name' => 'Student Semester Pass (90 Days)',
                'user_type' => 'student',
                'duration_days' => 90,
                'discount_percentage' => 20.00,
                'price' => 720.00,
                'description' => 'Comprehensive 90-day academic term pass with 20% student discount.',
                'is_active' => true,
            ],
            [
                'id' => 3,
                'name' => 'Faculty Monthly Pass (30 Days)',
                'user_type' => 'faculty',
                'duration_days' => 30,
                'discount_percentage' => 0.00,
                'price' => 300.00,
                'description' => 'Standard 30-day faculty transit pass for daily commute on designated route.',
                'is_active' => true,
            ],
            [
                'id' => 4,
                'name' => 'Faculty Term Pass (90 Days)',
                'user_type' => 'faculty',
                'duration_days' => 90,
                'discount_percentage' => 10.00,
                'price' => 810.00,
                'description' => 'Comprehensive 90-day academic term pass with 10% faculty discount.',
                'is_active' => true,
            ],
        ];

        $passTypes = [];
        foreach ($passTypesData as $pt) {
            $passTypes[$pt['id']] = PassType::updateOrCreate(['id' => $pt['id']], $pt);
        }

        // 6. Demo Applications & Issued Passes
        $today = Carbon::today();

        // A. Approved & Active: Rahul Sharma (Student, 90-day pass, Route 1 @ ₹10)
        // Pricing: ₹10 * 90 = ₹900, 20% discount = ₹180, final = ₹720
        $p1 = PassApplication::calculatePricing(10.00, 90, 'student');
        $app1 = PassApplication::updateOrCreate(
            ['application_number' => 'APP-2026-0001'],
            [
                'user_id' => $applicants['applicant@buspass.test']->id,
                'bus_route_id' => 1,
                'pass_type_id' => 2,
                'user_category' => 'student',
                'duration_days' => 90,
                'one_day_fare' => $p1['one_day_fare'],
                'base_price' => $p1['base_price'],
                'discount_percentage' => $p1['discount_percentage'],
                'discount_amount' => $p1['discount_amount'],
                'final_amount' => $p1['final_amount'],
                'full_name' => 'Rahul Sharma',
                'date_of_birth' => '2004-05-14',
                'gender' => 'Male',
                'phone' => '9876500001',
                'address' => 'Flat 402, Shanti Heights, University Road',
                'photograph_path' => 'photos/sample_avatar.png',
                'identity_proof_path' => 'documents/sample_identity_proof.pdf',
                'id_card_path' => 'documents/sample_id_card.pdf',
                'document_path' => 'documents/sample_identity_proof.pdf',
                'purpose' => 'College Education Commute',
                'applied_at' => $today->copy()->subDays(15),
                'valid_from' => $today->copy()->subDays(10),
                'valid_until' => $today->copy()->addDays(80),
                'status' => 'approved',
                'reviewed_by' => $admin->id,
                'reviewed_at' => $today->copy()->subDays(10),
            ]
        );

        BusPass::updateOrCreate(
            ['pass_application_id' => $app1->id],
            [
                'pass_number' => 'BP-2026-0001',
                'issued_at' => $today->copy()->subDays(10),
                'valid_from' => $today->copy()->subDays(10),
                'valid_until' => $today->copy()->addDays(80),
                'qr_token' => Str::random(32),
                'status' => 'active',
            ]
        );

        // B. Approved & Active: Prof. Priya Patel (Faculty, 90-day pass, Route 1 @ ₹10)
        // Pricing: ₹10 * 90 = ₹900, 10% discount = ₹90, final = ₹810
        $p2 = PassApplication::calculatePricing(10.00, 90, 'faculty');
        $app2 = PassApplication::updateOrCreate(
            ['application_number' => 'APP-2026-0002'],
            [
                'user_id' => $applicants['priya.patel@buspass.test']->id,
                'bus_route_id' => 1,
                'pass_type_id' => 2,
                'user_category' => 'faculty',
                'duration_days' => 90,
                'one_day_fare' => $p2['one_day_fare'],
                'base_price' => $p2['base_price'],
                'discount_percentage' => $p2['discount_percentage'],
                'discount_amount' => $p2['discount_amount'],
                'final_amount' => $p2['final_amount'],
                'full_name' => 'Prof. Priya Patel',
                'date_of_birth' => '1988-11-23',
                'gender' => 'Female',
                'phone' => '9876500002',
                'address' => '12, Faculty Enclave, Marwadi University Campus',
                'photograph_path' => 'photos/sample_avatar.png',
                'identity_proof_path' => 'documents/sample_identity_proof.pdf',
                'id_card_path' => 'documents/sample_id_card.pdf',
                'document_path' => 'documents/sample_identity_proof.pdf',
                'purpose' => 'Faculty Teaching & Department Commute',
                'applied_at' => $today->copy()->subDays(6),
                'valid_from' => $today->copy()->subDays(5),
                'valid_until' => $today->copy()->addDays(85),
                'status' => 'approved',
                'reviewed_by' => $admin->id,
                'reviewed_at' => $today->copy()->subDays(5),
            ]
        );

        BusPass::updateOrCreate(
            ['pass_application_id' => $app2->id],
            [
                'pass_number' => 'BP-2026-0002',
                'issued_at' => $today->copy()->subDays(5),
                'valid_from' => $today->copy()->subDays(5),
                'valid_until' => $today->copy()->addDays(85),
                'qr_token' => Str::random(32),
                'status' => 'active',
            ]
        );

        // C. Pending Application: Amit Verma (Student, 30 days, Route 1 @ ₹10 -> ₹300)
        $p3 = PassApplication::calculatePricing(10.00, 30, 'student');
        PassApplication::updateOrCreate(
            ['application_number' => 'APP-2026-0003'],
            [
                'user_id' => $applicants['amit.verma@buspass.test']->id,
                'bus_route_id' => 1,
                'pass_type_id' => 1,
                'user_category' => 'student',
                'duration_days' => 30,
                'one_day_fare' => $p3['one_day_fare'],
                'base_price' => $p3['base_price'],
                'discount_percentage' => $p3['discount_percentage'],
                'discount_amount' => $p3['discount_amount'],
                'final_amount' => $p3['final_amount'],
                'full_name' => 'Amit Verma',
                'date_of_birth' => '2003-09-12',
                'gender' => 'Male',
                'phone' => '9876500003',
                'address' => '77, Crystal Tower, Ring Road',
                'photograph_path' => 'photos/sample_avatar.png',
                'identity_proof_path' => 'documents/sample_identity_proof.pdf',
                'id_card_path' => 'documents/sample_id_card.pdf',
                'document_path' => 'documents/sample_identity_proof.pdf',
                'purpose' => 'Daily Commute to Computer Science Department',
                'applied_at' => $today->copy()->subHours(8),
                'valid_from' => $today->copy()->addDay(),
                'valid_until' => $today->copy()->addDays(31),
                'status' => 'pending',
            ]
        );

        // D. Pending Application: Dr. Vikram Singh (Faculty, 30 days, Route 1 @ ₹10 -> ₹300)
        $p4 = PassApplication::calculatePricing(10.00, 30, 'faculty');
        PassApplication::updateOrCreate(
            ['application_number' => 'APP-2026-0004'],
            [
                'user_id' => $applicants['vikram.singh@buspass.test']->id,
                'bus_route_id' => 1,
                'pass_type_id' => 1,
                'user_category' => 'faculty',
                'duration_days' => 30,
                'one_day_fare' => $p4['one_day_fare'],
                'base_price' => $p4['base_price'],
                'discount_percentage' => $p4['discount_percentage'],
                'discount_amount' => $p4['discount_amount'],
                'final_amount' => $p4['final_amount'],
                'full_name' => 'Dr. Vikram Singh',
                'date_of_birth' => '1982-03-08',
                'gender' => 'Male',
                'phone' => '9876500005',
                'address' => 'B-304, Green Park Society',
                'photograph_path' => 'photos/sample_avatar.png',
                'identity_proof_path' => 'documents/sample_identity_proof.pdf',
                'id_card_path' => 'documents/sample_id_card.pdf',
                'document_path' => 'documents/sample_identity_proof.pdf',
                'purpose' => 'Faculty Research & Lectures',
                'applied_at' => $today->copy()->subHours(5),
                'valid_from' => $today->copy()->addDay(),
                'valid_until' => $today->copy()->addDays(31),
                'status' => 'pending',
            ]
        );

        // E. Expired Pass: Anjali Mehta
        $p5 = PassApplication::calculatePricing(15.00, 30, 'student');
        $app5 = PassApplication::updateOrCreate(
            ['application_number' => 'APP-2026-0005'],
            [
                'user_id' => $applicants['anjali.mehta@buspass.test']->id,
                'bus_route_id' => 2,
                'pass_type_id' => 1,
                'user_category' => 'student',
                'duration_days' => 30,
                'one_day_fare' => $p5['one_day_fare'],
                'base_price' => $p5['base_price'],
                'discount_percentage' => $p5['discount_percentage'],
                'discount_amount' => $p5['discount_amount'],
                'final_amount' => $p5['final_amount'],
                'full_name' => 'Anjali Mehta',
                'date_of_birth' => '2004-07-19',
                'gender' => 'Female',
                'phone' => '9876500006',
                'address' => '45, Industrial Colony, Sector 9',
                'photograph_path' => 'photos/sample_avatar.png',
                'identity_proof_path' => 'documents/sample_identity_proof.pdf',
                'id_card_path' => 'documents/sample_id_card.pdf',
                'document_path' => 'documents/sample_identity_proof.pdf',
                'purpose' => 'College Studies Commute',
                'applied_at' => $today->copy()->subDays(50),
                'valid_from' => $today->copy()->subDays(45),
                'valid_until' => $today->copy()->subDays(15),
                'status' => 'expired',
                'reviewed_by' => $admin->id,
                'reviewed_at' => $today->copy()->subDays(45),
            ]
        );

        BusPass::updateOrCreate(
            ['pass_application_id' => $app5->id],
            [
                'pass_number' => 'BP-2026-0005',
                'issued_at' => $today->copy()->subDays(45),
                'valid_from' => $today->copy()->subDays(45),
                'valid_until' => $today->copy()->subDays(15),
                'qr_token' => Str::random(32),
                'status' => 'expired',
            ]
        );

        // F. Rejected Application: Pooja Nair
        $p6 = PassApplication::calculatePricing(20.00, 30, 'student');
        PassApplication::updateOrCreate(
            ['application_number' => 'APP-2026-0006'],
            [
                'user_id' => $applicants['pooja.nair@buspass.test']->id,
                'bus_route_id' => 3,
                'pass_type_id' => 1,
                'user_category' => 'student',
                'duration_days' => 30,
                'one_day_fare' => $p6['one_day_fare'],
                'base_price' => $p6['base_price'],
                'discount_percentage' => $p6['discount_percentage'],
                'discount_amount' => $p6['discount_amount'],
                'final_amount' => $p6['final_amount'],
                'full_name' => 'Pooja Nair',
                'date_of_birth' => '2002-08-30',
                'gender' => 'Female',
                'phone' => '9876500008',
                'address' => '89, Ocean View Apartments',
                'photograph_path' => 'photos/sample_avatar.png',
                'identity_proof_path' => 'documents/sample_identity_proof.pdf',
                'id_card_path' => 'documents/sample_id_card.pdf',
                'document_path' => 'documents/sample_identity_proof.pdf',
                'purpose' => 'Vocational Training Course',
                'applied_at' => $today->copy()->subDays(3),
                'status' => 'rejected',
                'rejection_reason' => 'Uploaded college ID card is expired. Please re-apply with a valid student card.',
                'reviewed_by' => $admin->id,
                'reviewed_at' => $today->copy()->subDays(2),
            ]
        );

        // G. Active Pass for Neeraj Pandey (Student)
        if (isset($applicants['neerajpandey55@gmail.com'])) {
            $pn = PassApplication::calculatePricing(15.00, 90, 'student');
            $appN = PassApplication::updateOrCreate(
                ['application_number' => 'APP-2026-ZLVAY'],
                [
                    'user_id' => $applicants['neerajpandey55@gmail.com']->id,
                    'bus_route_id' => 2,
                    'pass_type_id' => 2,
                    'user_category' => 'student',
                    'duration_days' => 90,
                    'one_day_fare' => $pn['one_day_fare'],
                    'base_price' => $pn['base_price'],
                    'discount_percentage' => $pn['discount_percentage'],
                    'discount_amount' => $pn['discount_amount'],
                    'final_amount' => $pn['final_amount'],
                    'full_name' => 'Neeraj Pandey',
                    'date_of_birth' => '2004-01-15',
                    'gender' => 'Male',
                    'phone' => '9876543210',
                    'address' => 'Gauridad Campus, Rajkot',
                    'photograph_path' => 'photos/sample_avatar.png',
                    'identity_proof_path' => 'documents/sample_identity_proof.pdf',
                    'id_card_path' => 'documents/sample_id_card.pdf',
                    'document_path' => 'documents/sample_identity_proof.pdf',
                    'purpose' => 'BCA Degree Commute',
                    'applied_at' => $today->copy()->subDays(12),
                    'valid_from' => $today->copy()->subDays(10),
                    'valid_until' => $today->copy()->addDays(80),
                    'status' => 'approved',
                    'reviewed_by' => $admin->id,
                    'reviewed_at' => $today->copy()->subDays(10),
                ]
            );

            BusPass::updateOrCreate(
                ['pass_application_id' => $appN->id],
                [
                    'pass_number' => 'BP-2026-6452',
                    'issued_at' => $today->copy()->subDays(10),
                    'valid_from' => $today->copy()->subDays(10),
                    'valid_until' => $today->copy()->addDays(80),
                    'qr_token' => Str::random(32),
                    'status' => 'active',
                ]
            );
        }

        // H. Active Pass for Vicky Singh (Faculty)
        if (isset($applicants['vicky56085@gmail.com'])) {
            $pv = PassApplication::calculatePricing(15.00, 90, 'faculty');
            $appV = PassApplication::updateOrCreate(
                ['application_number' => 'APP-2026-RXSCG'],
                [
                    'user_id' => $applicants['vicky56085@gmail.com']->id,
                    'bus_route_id' => 2,
                    'pass_type_id' => 4,
                    'user_category' => 'faculty',
                    'duration_days' => 90,
                    'one_day_fare' => $pv['one_day_fare'],
                    'base_price' => $pv['base_price'],
                    'discount_percentage' => $pv['discount_percentage'],
                    'discount_amount' => $pv['discount_amount'],
                    'final_amount' => $pv['final_amount'],
                    'full_name' => 'Vicky Singh',
                    'date_of_birth' => '1987-08-20',
                    'gender' => 'Male',
                    'phone' => '9876543211',
                    'address' => 'Faculty Quarters, Marwadi University',
                    'photograph_path' => 'photos/sample_avatar.png',
                    'identity_proof_path' => 'documents/sample_identity_proof.pdf',
                    'id_card_path' => 'documents/sample_id_card.pdf',
                    'document_path' => 'documents/sample_identity_proof.pdf',
                    'purpose' => 'Faculty Teaching & Lectures',
                    'applied_at' => $today->copy()->subDays(8),
                    'valid_from' => $today->copy()->subDays(7),
                    'valid_until' => $today->copy()->addDays(83),
                    'status' => 'approved',
                    'reviewed_by' => $admin->id,
                    'reviewed_at' => $today->copy()->subDays(7),
                ]
            );

            BusPass::updateOrCreate(
                ['pass_application_id' => $appV->id],
                [
                    'pass_number' => 'BP-2026-5646',
                    'issued_at' => $today->copy()->subDays(7),
                    'valid_from' => $today->copy()->subDays(7),
                    'valid_until' => $today->copy()->addDays(83),
                    'qr_token' => Str::random(32),
                    'status' => 'active',
                ]
            );
        }
    }
}
