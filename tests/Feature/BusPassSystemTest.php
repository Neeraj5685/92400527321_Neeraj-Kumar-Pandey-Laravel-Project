<?php

namespace Tests\Feature;

use App\Models\BusPass;
use App\Models\BusRoute;
use App\Models\PassApplication;
use App\Models\PassRenewal;
use App\Models\PassType;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Tests\TestCase;

class BusPassSystemTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;
    protected User $student;
    protected User $faculty;
    protected User $applicant2;
    protected BusRoute $route1;
    protected BusRoute $route2;
    protected PassType $passType30;
    protected PassType $passType90;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
        Storage::fake('local');

        $this->admin = User::create([
            'name' => 'System Admin',
            'email' => 'admin@test.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'user_type' => 'faculty',
            'phone' => '9999999999',
        ]);

        $this->student = User::create([
            'name' => 'Rahul Student',
            'email' => 'student@test.com',
            'password' => Hash::make('password123'),
            'role' => 'applicant',
            'user_type' => 'student',
            'phone' => '9876500001',
        ]);

        $this->faculty = User::create([
            'name' => 'Prof. Priya Faculty',
            'email' => 'faculty@test.com',
            'password' => Hash::make('password123'),
            'role' => 'applicant',
            'user_type' => 'faculty',
            'phone' => '9876500002',
        ]);

        $this->applicant2 = User::create([
            'name' => 'Other Commuter',
            'email' => 'other@test.com',
            'password' => Hash::make('password123'),
            'role' => 'applicant',
            'user_type' => 'student',
            'phone' => '9876500009',
        ]);

        // Route 1 is fixed from Marwadi University
        $this->route1 = BusRoute::create([
            'id' => 1,
            'route_name' => 'Route 1 - Ratanpar Express',
            'source' => 'Marwadi University',
            'destination' => 'Ratanpar',
            'fare' => 10.00,
            'is_fixed' => true,
            'is_active' => true,
        ]);

        // Route 2: Managed route from Marwadi University
        $this->route2 = BusRoute::create([
            'id' => 2,
            'route_name' => 'Route 2 - Madhapar Line',
            'source' => 'Marwadi University',
            'destination' => 'Madhapar',
            'fare' => 15.00,
            'is_fixed' => false,
            'is_active' => true,
        ]);

        $this->passType30 = PassType::create([
            'id' => 1,
            'name' => 'Monthly Pass (30 Days)',
            'user_type' => 'both',
            'duration_days' => 30,
            'discount_percentage' => 0.00,
            'price' => 300.00,
            'is_active' => true,
        ]);

        $this->passType90 = PassType::create([
            'id' => 2,
            'name' => 'Student Semester Pass (90 Days)',
            'user_type' => 'student',
            'duration_days' => 90,
            'discount_percentage' => 20.00,
            'price' => 720.00,
            'is_active' => true,
        ]);

        PassType::create([
            'id' => 3,
            'name' => 'Faculty Term Pass (90 Days)',
            'user_type' => 'faculty',
            'duration_days' => 90,
            'discount_percentage' => 10.00,
            'price' => 810.00,
            'is_active' => true,
        ]);
    }

    /** 1. Public Homepage and Pages with Rupee Symbol */
    public function test_public_pages_load_with_rupee_symbol_and_marwadi_routes(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee('Bus Pass Management System');
        $response->assertSee('₹');

        $routesResponse = $this->get('/routes-and-types');
        $routesResponse->assertStatus(200);
        $routesResponse->assertSee('Route 1 - Ratanpar Express');
        $routesResponse->assertSee('Marwadi University');
        $routesResponse->assertSee('₹10.00');
    }

    /** 2. Registration with Student or Faculty User Type */
    public function test_applicant_can_register_as_student_or_faculty(): void
    {
        $response = $this->post('/register', [
            'name' => 'Amit Sharma',
            'email' => 'amit.sharma@test.com',
            'phone' => '7777777777',
            'user_type' => 'student',
            'password' => 'secret1234',
            'password_confirmation' => 'secret1234',
            'terms' => 'on',
        ]);

        $response->assertRedirect('/applicant/dashboard');
        $this->assertDatabaseHas('users', [
            'email' => 'amit.sharma@test.com',
            'role' => 'applicant',
            'user_type' => 'student',
        ]);
    }

    /** 3. Pricing Formula Example 1: Student, 30 days @ ₹10 fare -> Base ₹300, Discount 0%, Final ₹300 */
    public function test_pricing_calculation_example_1_student_30_days(): void
    {
        $pricing = PassApplication::calculatePricing(10.00, 30, 'student');

        $this->assertEquals(10.00, $pricing['one_day_fare']);
        $this->assertEquals(30, $pricing['duration_days']);
        $this->assertEquals(300.00, $pricing['base_price']);
        $this->assertEquals(0.00, $pricing['discount_percentage']);
        $this->assertEquals(0.00, $pricing['discount_amount']);
        $this->assertEquals(300.00, $pricing['final_amount']);
    }

    /** 4. Pricing Formula Example 2: Student, 90 days @ ₹10 fare -> Base ₹900, Discount 20%, Final ₹720 */
    public function test_pricing_calculation_example_2_student_90_days(): void
    {
        $pricing = PassApplication::calculatePricing(10.00, 90, 'student');

        $this->assertEquals(10.00, $pricing['one_day_fare']);
        $this->assertEquals(90, $pricing['duration_days']);
        $this->assertEquals(900.00, $pricing['base_price']);
        $this->assertEquals(20.00, $pricing['discount_percentage']);
        $this->assertEquals(180.00, $pricing['discount_amount']);
        $this->assertEquals(720.00, $pricing['final_amount']);
    }

    /** 5. Pricing Formula Example 3: Faculty, 90 days @ ₹10 fare -> Base ₹900, Discount 10%, Final ₹810 */
    public function test_pricing_calculation_example_3_faculty_90_days(): void
    {
        $pricing = PassApplication::calculatePricing(10.00, 90, 'faculty');

        $this->assertEquals(10.00, $pricing['one_day_fare']);
        $this->assertEquals(90, $pricing['duration_days']);
        $this->assertEquals(900.00, $pricing['base_price']);
        $this->assertEquals(10.00, $pricing['discount_percentage']);
        $this->assertEquals(90.00, $pricing['discount_amount']);
        $this->assertEquals(810.00, $pricing['final_amount']);
    }

    /** 6. Pricing Formula Example 4: Faculty, 30 days @ ₹10 fare -> Base ₹300, Discount 0%, Final ₹300 */
    public function test_pricing_calculation_example_4_faculty_30_days(): void
    {
        $pricing = PassApplication::calculatePricing(10.00, 30, 'faculty');

        $this->assertEquals(10.00, $pricing['one_day_fare']);
        $this->assertEquals(30, $pricing['duration_days']);
        $this->assertEquals(300.00, $pricing['base_price']);
        $this->assertEquals(0.00, $pricing['discount_percentage']);
        $this->assertEquals(0.00, $pricing['discount_amount']);
        $this->assertEquals(300.00, $pricing['final_amount']);
    }

    /** 7. Server Recalculates Price Securely on Application Submission */
    public function test_server_recalculates_price_from_database_fare_and_ignores_tampering(): void
    {
        $photo = UploadedFile::fake()->image('profile.jpg');
        $idCard = UploadedFile::fake()->create('student_id.pdf', 300, 'application/pdf');
        $proof = UploadedFile::fake()->create('aadhaar.pdf', 300, 'application/pdf');

        // Student applies for Route 1 (Fare ₹10) with 90 days
        $response = $this->actingAs($this->student)->post('/applicant/applications', [
            'bus_route_id' => $this->route1->id,
            'duration_days' => 90,
            'full_name' => 'Rahul Student',
            'phone' => '9876500001',
            'address' => 'Marwadi University Hostel Block B',
            'purpose' => 'Computer Engineering Commute',
            'valid_from' => Carbon::today()->format('Y-m-d'),
            'photograph' => $photo,
            'id_card' => $idCard,
            'identity_proof' => $proof,
            // Attacker attempts to forge price
            'final_amount' => 50.00,
            'discount_percentage' => 99.00,
        ]);

        $response->assertRedirect();

        $app = PassApplication::where('user_id', $this->student->id)->latest()->first();
        $this->assertNotNull($app);
        $this->assertEquals('student', $app->user_category);
        $this->assertEquals(10.00, $app->one_day_fare);
        $this->assertEquals(90, $app->duration_days);
        $this->assertEquals(900.00, $app->base_price);
        $this->assertEquals(20.00, $app->discount_percentage);
        $this->assertEquals(180.00, $app->discount_amount);
        $this->assertEquals(720.00, $app->final_amount);
        $this->assertEquals('pending', $app->status);
        $this->assertNotNull($app->identity_proof_path);
        $this->assertNotNull($app->id_card_path);
    }

    /** 8. Route 1 Is Fixed and Cannot Be Deleted */
    public function test_route_1_is_fixed_and_cannot_be_deleted(): void
    {
        $response = $this->actingAs($this->admin)->delete("/admin/routes/{$this->route1->id}");

        $response->assertRedirect();
        $response->assertSessionHas('error');
        $this->assertDatabaseHas('bus_routes', [
            'id' => 1,
            'source' => 'Marwadi University',
        ]);
    }

    /** 9. Admin Can Add New Routes Strictly Starting from Marwadi University */
    public function test_admin_can_add_new_route_originating_from_marwadi_university(): void
    {
        $response = $this->actingAs($this->admin)->post('/admin/routes', [
            'route_name' => 'Route 3 - Bedi Connector',
            'source' => 'Marwadi University',
            'destination' => 'Bedi',
            'fare' => 20.00,
            'description' => 'Direct connector line to Bedi.',
            'is_active' => '1',
        ]);

        $response->assertRedirect('/admin/routes');
        $this->assertDatabaseHas('bus_routes', [
            'route_name' => 'Route 3 - Bedi Connector',
            'source' => 'Marwadi University',
            'destination' => 'Bedi',
            'fare' => 20.00,
        ]);
    }

    /** 10. Admin Can View and Download Uploaded Documents Securely */
    public function test_admin_can_view_and_download_documents_securely(): void
    {
        // Store sample fake documents in local disk
        Storage::put('documents/test_id_card.pdf', 'Sample ID Card Content');
        Storage::put('documents/test_proof.pdf', 'Sample Govt Proof Content');

        $app = PassApplication::create([
            'application_number' => 'APP-2026-DOCS',
            'user_id' => $this->student->id,
            'bus_route_id' => $this->route1->id,
            'pass_type_id' => $this->passType30->id,
            'user_category' => 'student',
            'duration_days' => 30,
            'one_day_fare' => 10.00,
            'base_price' => 300.00,
            'discount_percentage' => 0.00,
            'discount_amount' => 0.00,
            'final_amount' => 300.00,
            'full_name' => 'Rahul Student',
            'phone' => '9876500001',
            'address' => 'Campus Hostel',
            'identity_proof_path' => 'documents/test_proof.pdf',
            'id_card_path' => 'documents/test_id_card.pdf',
            'applied_at' => now(),
            'valid_from' => Carbon::today(),
            'valid_until' => Carbon::today()->addDays(30),
            'status' => 'pending',
        ]);

        // Admin views ID card
        $idCardView = $this->actingAs($this->admin)->get("/documents/{$app->id}/id-card");
        $idCardView->assertStatus(200);

        // Admin downloads ID card
        $idCardDownload = $this->actingAs($this->admin)->get("/documents/{$app->id}/id-card/download");
        $idCardDownload->assertStatus(200);
        $this->assertTrue($idCardDownload->headers->has('content-disposition'));

        // Admin views Identity proof
        $proofView = $this->actingAs($this->admin)->get("/documents/{$app->id}/identity-proof");
        $proofView->assertStatus(200);

        // Admin downloads Identity proof
        $proofDownload = $this->actingAs($this->admin)->get("/documents/{$app->id}/identity-proof/download");
        $proofDownload->assertStatus(200);

        // Other applicant is forbidden from viewing applicant 1's documents
        $forbiddenView = $this->actingAs($this->applicant2)->get("/documents/{$app->id}/id-card");
        $forbiddenView->assertStatus(403);
    }

    /** 11. Admin Approval Generates Active Bus Pass */
    public function test_admin_approval_generates_active_bus_pass(): void
    {
        $app = PassApplication::create([
            'application_number' => 'APP-2026-APPROVE-TEST',
            'user_id' => $this->student->id,
            'bus_route_id' => $this->route1->id,
            'pass_type_id' => $this->passType90->id,
            'user_category' => 'student',
            'duration_days' => 90,
            'one_day_fare' => 10.00,
            'base_price' => 900.00,
            'discount_percentage' => 20.00,
            'discount_amount' => 180.00,
            'final_amount' => 720.00,
            'full_name' => 'Rahul Student',
            'phone' => '9876500001',
            'address' => 'Marwadi University',
            'applied_at' => now(),
            'valid_from' => Carbon::today(),
            'status' => 'pending',
        ]);

        $response = $this->actingAs($this->admin)->post("/admin/applications/{$app->id}/approve", [
            'valid_from' => Carbon::today()->format('Y-m-d'),
        ]);

        $response->assertRedirect("/admin/applications/{$app->id}");

        $app->refresh();
        $this->assertEquals('approved', $app->status);
        $this->assertNotNull($app->busPass);
        $this->assertEquals('active', $app->busPass->status);
        $this->assertEquals(Carbon::today()->addDays(90)->format('Y-m-d'), $app->valid_until->format('Y-m-d'));
    }

    /** 12. Admin Rejection with Optional Reason */
    public function test_admin_rejection_with_optional_reason(): void
    {
        $app = PassApplication::create([
            'application_number' => 'APP-2026-REJECT-TEST',
            'user_id' => $this->faculty->id,
            'bus_route_id' => $this->route1->id,
            'pass_type_id' => $this->passType30->id,
            'user_category' => 'faculty',
            'duration_days' => 30,
            'one_day_fare' => 10.00,
            'base_price' => 300.00,
            'discount_percentage' => 0.00,
            'discount_amount' => 0.00,
            'final_amount' => 300.00,
            'full_name' => 'Prof. Priya',
            'phone' => '9876500002',
            'address' => 'Staff Quarters',
            'applied_at' => now(),
            'status' => 'pending',
        ]);

        // Rejection without explicit reason uses standard message
        $response = $this->actingAs($this->admin)->post("/admin/applications/{$app->id}/reject", []);

        $response->assertRedirect("/admin/applications/{$app->id}");

        $app->refresh();
        $this->assertEquals('rejected', $app->status);
        $this->assertNotNull($app->rejection_reason);
    }

    /** 13. Pass Verification Page Verification */
    public function test_pass_verification_page_displays_pass_details(): void
    {
        $app = PassApplication::create([
            'application_number' => 'APP-2026-QR-TEST',
            'user_id' => $this->student->id,
            'bus_route_id' => $this->route1->id,
            'pass_type_id' => $this->passType30->id,
            'user_category' => 'student',
            'duration_days' => 30,
            'one_day_fare' => 10.00,
            'base_price' => 300.00,
            'discount_percentage' => 0.00,
            'discount_amount' => 0.00,
            'final_amount' => 300.00,
            'full_name' => 'Rahul Student',
            'phone' => '9876500001',
            'address' => 'Hostel Block A',
            'applied_at' => now(),
            'valid_from' => Carbon::today(),
            'valid_until' => Carbon::today()->addDays(30),
            'status' => 'approved',
        ]);

        $pass = BusPass::create([
            'pass_number' => 'BP-2026-7777',
            'pass_application_id' => $app->id,
            'issued_at' => now(),
            'valid_from' => Carbon::today(),
            'valid_until' => Carbon::today()->addDays(30),
            'qr_token' => 'sample-qr-token-test-verification',
            'status' => 'active',
        ]);

        $response = $this->get("/verify-pass/{$pass->qr_token}");
        $response->assertStatus(200);
        $response->assertSee('BP-2026-7777');
        $response->assertSee('Rahul Student');
        $response->assertSee('PASS IS CURRENTLY VALID');
    }

    /** Requirement 6 Test 1: Create 1-day pass with 50% discount */
    public function test_admin_can_create_one_day_pass_with_fifty_percent_discount(): void
    {
        $response = $this->actingAs($this->admin)->post('/admin/pass-types', [
            'name' => 'Single Day Transit Pass',
            'user_type' => 'student',
            'duration_days' => 1,
            'discount_percentage' => 50.00,
            'price' => 5.00,
            'description' => '1 day pass with 50% discount',
            'is_active' => '1',
        ]);

        $response->assertRedirect('/admin/pass-types');
        $this->assertDatabaseHas('pass_types', [
            'name' => 'Single Day Transit Pass',
            'duration_days' => 1,
            'discount_percentage' => 50.00,
            'user_type' => 'student',
            'is_active' => true,
        ]);

        $pt = PassType::where('name', 'Single Day Transit Pass')->first();
        $pricing = PassApplication::calculatePricing(10.00, 1, 'student', $pt->id);
        $this->assertEquals(10.00, $pricing['base_price']);
        $this->assertEquals(50.00, $pricing['discount_percentage']);
        $this->assertEquals(5.00, $pricing['discount_amount']);
        $this->assertEquals(5.00, $pricing['final_amount']);
    }

    /** Requirement 6 Test 2: Create 30-day pass with 0% discount */
    public function test_admin_can_create_thirty_day_pass_with_zero_percent_discount(): void
    {
        $response = $this->actingAs($this->admin)->post('/admin/pass-types', [
            'name' => 'Standard Monthly Pass',
            'user_type' => 'student',
            'duration_days' => 30,
            'discount_percentage' => 0.00,
            'price' => 300.00,
            'description' => 'Standard monthly 30 days',
            'is_active' => '1',
        ]);

        $response->assertRedirect('/admin/pass-types');
        $pt = PassType::where('name', 'Standard Monthly Pass')->first();
        $this->assertNotNull($pt);

        $pricing = PassApplication::calculatePricing(10.00, 30, 'student', $pt->id);
        $this->assertEquals(300.00, $pricing['base_price']);
        $this->assertEquals(0.00, $pricing['discount_percentage']);
        $this->assertEquals(0.00, $pricing['discount_amount']);
        $this->assertEquals(300.00, $pricing['final_amount']);
    }

    /** Requirement 6 Test 3: Create 60-day pass with 30% discount */
    public function test_admin_can_create_sixty_day_pass_with_thirty_percent_discount(): void
    {
        $response = $this->actingAs($this->admin)->post('/admin/pass-types', [
            'name' => 'Faculty Bi-Monthly Pass',
            'user_type' => 'faculty',
            'duration_days' => 60,
            'discount_percentage' => 30.00,
            'price' => 420.00,
            'description' => 'Faculty 60 days pass with 30% discount',
            'is_active' => '1',
        ]);

        $response->assertRedirect('/admin/pass-types');
        $pt = PassType::where('name', 'Faculty Bi-Monthly Pass')->first();
        $this->assertNotNull($pt);

        $pricing = PassApplication::calculatePricing(10.00, 60, 'faculty', $pt->id);
        $this->assertEquals(600.00, $pricing['base_price']);
        $this->assertEquals(30.00, $pricing['discount_percentage']);
        $this->assertEquals(180.00, $pricing['discount_amount']);
        $this->assertEquals(420.00, $pricing['final_amount']);
    }

    /** Requirement 6 Test 4: Create 90-day student pass with 20% discount */
    public function test_admin_can_create_ninety_day_student_pass_with_twenty_percent_discount(): void
    {
        $response = $this->actingAs($this->admin)->post('/admin/pass-types', [
            'name' => 'New Student Semester Pass',
            'user_type' => 'student',
            'duration_days' => 90,
            'discount_percentage' => 20.00,
            'price' => 720.00,
            'description' => 'Student 90 days pass with 20% discount',
            'is_active' => '1',
        ]);

        $response->assertRedirect('/admin/pass-types');
        $pt = PassType::where('name', 'New Student Semester Pass')->first();
        $this->assertNotNull($pt);

        $pricing = PassApplication::calculatePricing(10.00, 90, 'student', $pt->id);
        $this->assertEquals(900.00, $pricing['base_price']);
        $this->assertEquals(20.00, $pricing['discount_percentage']);
        $this->assertEquals(180.00, $pricing['discount_amount']);
        $this->assertEquals(720.00, $pricing['final_amount']);
    }

    /** Requirement 6 Test 5: Create 90-day faculty pass with 10% discount */
    public function test_admin_can_create_ninety_day_faculty_pass_with_ten_percent_discount(): void
    {
        $response = $this->actingAs($this->admin)->post('/admin/pass-types', [
            'name' => 'New Faculty Quarterly Pass',
            'user_type' => 'faculty',
            'duration_days' => 90,
            'discount_percentage' => 10.00,
            'price' => 810.00,
            'description' => 'Faculty 90 days pass with 10% discount',
            'is_active' => '1',
        ]);

        $response->assertRedirect('/admin/pass-types');
        $pt = PassType::where('name', 'New Faculty Quarterly Pass')->first();
        $this->assertNotNull($pt);

        $pricing = PassApplication::calculatePricing(10.00, 90, 'faculty', $pt->id);
        $this->assertEquals(900.00, $pricing['base_price']);
        $this->assertEquals(10.00, $pricing['discount_percentage']);
        $this->assertEquals(90.00, $pricing['discount_amount']);
        $this->assertEquals(810.00, $pricing['final_amount']);
    }

    /** Requirement 6 Test 6: Edit a category and confirm public page updates */
    public function test_edit_category_and_confirm_public_page_updates(): void
    {
        $pt = PassType::create([
            'name' => 'Special Weekend Pass',
            'user_type' => 'both',
            'duration_days' => 2,
            'discount_percentage' => 10.00,
            'price' => 18.00,
            'is_active' => true,
        ]);

        $response = $this->actingAs($this->admin)->put("/admin/pass-types/{$pt->id}", [
            'name' => 'Super Weekend Pass (Updated)',
            'user_type' => 'both',
            'duration_days' => 3,
            'discount_percentage' => 25.00,
            'price' => 22.50,
            'is_active' => '1',
        ]);

        $response->assertRedirect('/admin/pass-types');

        $welcomeResponse = $this->get('/');
        $welcomeResponse->assertStatus(200);
        $welcomeResponse->assertSee('Super Weekend Pass (Updated)');
        $welcomeResponse->assertSee('25% OFF');
        $welcomeResponse->assertSee('3 Days Pass');
    }

    /** Requirement 6 Test 7: Deactivate category and confirm it is no longer available for new applications */
    public function test_deactivate_category_and_confirm_not_available_for_new_applications(): void
    {
        $pt = PassType::create([
            'name' => 'Seasonal Holiday Pass',
            'user_type' => 'student',
            'duration_days' => 15,
            'discount_percentage' => 40.00,
            'price' => 90.00,
            'is_active' => true,
        ]);

        $this->assertTrue((bool)$pt->is_active);

        $toggleResponse = $this->actingAs($this->admin)->post("/admin/pass-types/{$pt->id}/toggle");
        $toggleResponse->assertRedirect();

        $pt->refresh();
        $this->assertFalse((bool)$pt->is_active);

        $welcomeResponse = $this->get('/');
        $welcomeResponse->assertDontSee('Seasonal Holiday Pass');

        $createResponse = $this->actingAs($this->student)->get('/applicant/applications/create');
        $createResponse->assertStatus(200);
        $createResponse->assertDontSee('Seasonal Holiday Pass');
    }

    /** Requirement 6 Test 8: Operational Bus Routes and fares remain unchanged */
    public function test_operational_bus_routes_and_fares_remain_unchanged(): void
    {
        $routes = BusRoute::all();
        $this->assertGreaterThan(0, $routes->count());

        $route1 = BusRoute::find(1);
        $this->assertEquals('Marwadi University', $route1->source);
        $this->assertEquals('Ratanpar', $route1->destination);
        $this->assertEquals(10.00, $route1->fare);
        $this->assertTrue((bool)$route1->is_fixed);

        $route2 = BusRoute::find(2);
        $this->assertEquals('Marwadi University', $route2->source);
        $this->assertEquals('Madhapar', $route2->destination);
        $this->assertEquals(15.00, $route2->fare);
    }

    /** Requirement 6 Test 9: Correct final amount is calculated and stored on the server */
    public function test_correct_final_amount_calculated_and_stored_on_server(): void
    {
        $customType = PassType::create([
            'name' => 'Custom 15 Days 20% Pass',
            'user_type' => 'student',
            'duration_days' => 15,
            'discount_percentage' => 20.00,
            'price' => 120.00,
            'is_active' => true,
        ]);

        $response = $this->actingAs($this->student)->post('/applicant/applications', [
            'bus_route_id' => $this->route2->id,
            'pass_type_id' => $customType->id,
            'full_name' => 'Rahul Sharma',
            'phone' => '9876500001',
            'address' => 'Student Hostel A',
            'purpose' => 'Education',
            'valid_from' => Carbon::tomorrow()->format('Y-m-d'),
            'final_amount' => 1.00,
            'discount_amount' => 999.00,
        ]);

        $response->assertSessionHasNoErrors();
        $application = PassApplication::where('user_id', $this->student->id)->latest('id')->first();
        $this->assertNotNull($application);
        $response->assertRedirect("/applicant/applications/{$application->id}");

        $this->assertDatabaseHas('pass_applications', [
            'user_id' => $this->student->id,
            'bus_route_id' => $this->route2->id,
            'pass_type_id' => $customType->id,
            'duration_days' => 15,
            'one_day_fare' => 15.00,
            'base_price' => 225.00,
            'discount_percentage' => 20.00,
            'discount_amount' => 45.00,
            'final_amount' => 180.00,
        ]);
    }

    /** Requirement 6 Test 10: Existing login, registration, application, and approval still works */
    public function test_existing_login_registration_application_and_approval_still_works(): void
    {
        $loginRes = $this->post('/login', [
            'email' => 'student@test.com',
            'password' => 'password123',
        ]);
        $loginRes->assertRedirect('/applicant/dashboard');

        $regRes = $this->post('/register', [
            'name' => 'New User',
            'email' => 'newuser@test.com',
            'phone' => '9111111111',
            'user_type' => 'student',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'terms' => 'on',
        ]);
        $regRes->assertRedirect('/applicant/dashboard');
        $newUser = User::where('email', 'newuser@test.com')->first();
        $this->assertNotNull($newUser);

        $appRes = $this->actingAs($newUser)->post('/applicant/applications', [
            'bus_route_id' => $this->route1->id,
            'pass_type_id' => $this->passType30->id,
            'full_name' => 'New User',
            'phone' => '9111111111',
            'address' => 'City Center',
            'purpose' => 'Commute',
            'valid_from' => Carbon::tomorrow()->format('Y-m-d'),
        ]);
        $appRes->assertSessionHasNoErrors();
        $application = PassApplication::where('user_id', $newUser->id)->latest('id')->first();
        $this->assertNotNull($application);
        $appRes->assertRedirect("/applicant/applications/{$application->id}");
        $this->assertEquals('pending', $application->status);

        $approveRes = $this->actingAs($this->admin)->post("/admin/applications/{$application->id}/approve");
        $approveRes->assertRedirect("/admin/applications/{$application->id}");

        $application->refresh();
        $this->assertEquals('approved', $application->status);
        $this->assertNotNull($application->busPass);
        $this->assertEquals('active', $application->busPass->status);
    }

    public function test_admin_login_logout_cache_headers_and_back_protection(): void
    {
        // 1. Admin login
        $loginRes = $this->post('/login', [
            'email' => $this->admin->email,
            'password' => 'password123',
        ]);
        $loginRes->assertRedirect('/admin/dashboard');

        // 2. Protected admin dashboard returns strict anti-cache headers
        $dashRes = $this->actingAs($this->admin)->get('/admin/dashboard');
        $dashRes->assertOk();
        $this->assertStringContainsString('no-store', (string) $dashRes->headers->get('Cache-Control'));
        $this->assertStringContainsString('no-cache', (string) $dashRes->headers->get('Cache-Control'));
        $this->assertStringContainsString('must-revalidate', (string) $dashRes->headers->get('Cache-Control'));
        $dashRes->assertHeader('Pragma', 'no-cache');
        $dashRes->assertHeader('Expires', 'Sun, 02 Jan 1990 00:00:00 GMT');
        $dashRes->assertSee('window.addEventListener(\'pageshow\'', false);

        // 3. Admin logout destroys session and redirects to login with anti-cache headers
        $logoutRes = $this->actingAs($this->admin)->post('/logout');
        $logoutRes->assertRedirect('/login');
        $this->assertGuest();

        // 4. Manual direct URL access or browser back button replay without session is blocked
        $blockedRes = $this->get('/admin/dashboard');
        $blockedRes->assertRedirect('/login');
    }

    public function test_faculty_login_logout_cache_headers_and_back_protection(): void
    {
        // 1. Faculty login
        $loginRes = $this->post('/login', [
            'email' => $this->faculty->email,
            'password' => 'password123',
        ]);
        $loginRes->assertRedirect('/applicant/dashboard');

        // 2. Faculty dashboard returns strict anti-cache headers and faculty portal content
        $dashRes = $this->actingAs($this->faculty)->get('/applicant/dashboard');
        $dashRes->assertOk();
        $this->assertStringContainsString('no-store', (string) $dashRes->headers->get('Cache-Control'));
        $this->assertStringContainsString('no-cache', (string) $dashRes->headers->get('Cache-Control'));
        $this->assertStringContainsString('must-revalidate', (string) $dashRes->headers->get('Cache-Control'));
        $dashRes->assertHeader('Pragma', 'no-cache');
        $dashRes->assertHeader('Expires', 'Sun, 02 Jan 1990 00:00:00 GMT');
        $dashRes->assertSee('Faculty Portal');
        $dashRes->assertSee('window.addEventListener(\'pageshow\'', false);

        // 3. Faculty cannot access unauthorized Admin pages (403 Forbidden)
        $adminAccessRes = $this->actingAs($this->faculty)->get('/admin/dashboard');
        $adminAccessRes->assertForbidden();

        // 4. Faculty logout destroys session and redirects to login
        $logoutRes = $this->actingAs($this->faculty)->post('/logout');
        $logoutRes->assertRedirect('/login');
        $this->assertGuest();

        // 5. Back navigation/direct URL access to applicant dashboard redirects to login
        $blockedRes = $this->get('/applicant/dashboard');
        $blockedRes->assertRedirect('/login');
    }

    public function test_student_login_logout_cache_headers_and_back_protection(): void
    {
        // 1. Student login
        $loginRes = $this->post('/login', [
            'email' => $this->student->email,
            'password' => 'password123',
        ]);
        $loginRes->assertRedirect('/applicant/dashboard');

        // 2. Student dashboard returns strict anti-cache headers and student portal content
        $dashRes = $this->actingAs($this->student)->get('/applicant/dashboard');
        $dashRes->assertOk();
        $this->assertStringContainsString('no-store', (string) $dashRes->headers->get('Cache-Control'));
        $this->assertStringContainsString('no-cache', (string) $dashRes->headers->get('Cache-Control'));
        $this->assertStringContainsString('must-revalidate', (string) $dashRes->headers->get('Cache-Control'));
        $dashRes->assertHeader('Pragma', 'no-cache');
        $dashRes->assertHeader('Expires', 'Sun, 02 Jan 1990 00:00:00 GMT');
        $dashRes->assertSee('Student Portal');
        $dashRes->assertSee('window.addEventListener(\'pageshow\'', false);

        // 3. Student cannot access unauthorized Admin pages (403 Forbidden)
        $adminAccessRes = $this->actingAs($this->student)->get('/admin/dashboard');
        $adminAccessRes->assertForbidden();

        // 4. Student logout destroys session and redirects to login
        $logoutRes = $this->actingAs($this->student)->post('/logout');
        $logoutRes->assertRedirect('/login');
        $this->assertGuest();

        // 5. Back navigation/direct URL access to applicant dashboard redirects to login
        $blockedRes = $this->get('/applicant/dashboard');
        $blockedRes->assertRedirect('/login');
    }

    public function test_public_pages_do_not_have_no_store_headers(): void
    {
        $homeRes = $this->get('/');
        $homeRes->assertOk();
        $cacheControl = $homeRes->headers->get('Cache-Control');
        $this->assertStringNotContainsString('no-store', (string) $cacheControl);

        $aboutRes = $this->get('/about');
        $aboutRes->assertOk();
        $aboutCache = $aboutRes->headers->get('Cache-Control');
        $this->assertStringNotContainsString('no-store', (string) $aboutCache);

        $routesRes = $this->get('/routes-and-types');
        $routesRes->assertOk();
        $routesCache = $routesRes->headers->get('Cache-Control');
        $this->assertStringNotContainsString('no-store', (string) $routesCache);
    }

    public function test_document_routes_anti_cache_and_authorization(): void
    {
        // 1. Create an application with documents for student
        $fakeDoc = UploadedFile::fake()->create('id_card.pdf', 100, 'application/pdf');
        $storedPath = $fakeDoc->store('documents/id_cards', 'local');

        $application = PassApplication::create([
            'application_number' => 'APP-TEST-DOC',
            'user_id' => $this->student->id,
            'bus_route_id' => $this->route1->id,
            'pass_type_id' => $this->passType30->id,
            'full_name' => 'Rahul Student',
            'email' => 'student@test.com',
            'phone' => '9876543210',
            'address' => 'Rajkot',
            'purpose' => 'Study',
            'valid_from' => Carbon::tomorrow(),
            'valid_until' => Carbon::tomorrow()->addDays(30),
            'id_card_path' => $storedPath,
            'status' => 'pending',
            'fare_amount' => 600,
            'final_amount' => 600,
            'payment_status' => 'paid',
        ]);

        // 2. Unauthenticated user accessing document redirects to login
        $guestRes = $this->get("/documents/{$application->id}/id_card");
        $guestRes->assertRedirect('/login');

        // 3. Unauthorized applicant (applicant2) cannot view student's document (403 Forbidden)
        $unauthRes = $this->actingAs($this->applicant2)->get("/documents/{$application->id}/id_card");
        $unauthRes->assertForbidden();

        // 4. Owner (student) can access document and response has no-store anti-cache headers
        $ownerRes = $this->actingAs($this->student)->get("/documents/{$application->id}/id_card");
        $ownerRes->assertOk();
        $this->assertStringContainsString('no-store', (string) $ownerRes->headers->get('Cache-Control'));
        $this->assertStringContainsString('no-cache', (string) $ownerRes->headers->get('Cache-Control'));
        $ownerRes->assertHeader('Pragma', 'no-cache');
        $ownerRes->assertHeader('Expires', 'Sun, 02 Jan 1990 00:00:00 GMT');

        // 5. Admin can access document and response also has no-store anti-cache headers
        $adminRes = $this->actingAs($this->admin)->get("/documents/{$application->id}/id_card");
        $adminRes->assertOk();
        $this->assertStringContainsString('no-store', (string) $adminRes->headers->get('Cache-Control'));
    }
}
