<?php

namespace Tests\Feature;

use App\Models\AgentProfile;
use App\Models\Application;
use App\Models\Country;
use App\Models\Document;
use App\Models\Program;
use App\Models\Setting;
use App\Models\StudentProfile;
use App\Models\University;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class CountryApplicationFeeTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $agent;
    private User $student;
    private StudentProfile $managedStudentProfile;

    protected function setUp(): void
    {
        parent::setUp();

        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        $adminRole = Role::firstOrCreate(['name' => 'admin']);
        $agentRole = Role::firstOrCreate(['name' => 'agent']);
        $studentRole = Role::firstOrCreate(['name' => 'student']);

        $this->admin = User::factory()->create(['role' => 'admin', 'status' => 'active']);
        $this->admin->assignRole($adminRole);

        $this->agent = User::factory()->create(['role' => 'agent', 'status' => 'active']);
        $this->agent->assignRole($agentRole);
        AgentProfile::create([
            'user_id' => $this->agent->id,
            'company_name' => 'Test Agency',
            'approval_status' => 'approved',
        ]);

        $this->student = User::factory()->create(['role' => 'student', 'status' => 'active']);
        $this->student->assignRole($studentRole);
        StudentProfile::create([
            'user_id' => $this->student->id,
            'first_name' => 'Jane',
            'last_name' => 'Doe',
            'gender' => 'female',
            'nationality' => 'Nigeria',
            'date_of_birth' => '2000-01-01',
            'passport_number' => 'A12345678',
            'address' => '123 Main St',
            'profile_completion' => 100,
        ]);
        foreach (['passport', 'certificate', 'transcript'] as $docType) {
            Document::create([
                'user_id' => $this->student->id,
                'type' => $docType,
                'name' => $docType . '.pdf',
                'file_path' => 'documents/test/' . $docType . '.pdf',
                'status' => 'verified',
            ]);
        }

        $managedStudentUser = User::factory()->create(['role' => 'student', 'status' => 'active']);
        $managedStudentUser->assignRole($studentRole);
        $this->managedStudentProfile = StudentProfile::create([
            'user_id' => $managedStudentUser->id,
            'agent_id' => $this->agent->id,
            'first_name' => 'Managed',
            'last_name' => 'Student',
            'country' => 'Ghana',
        ]);

        Setting::set('bank_transfer_enabled', true);
        Setting::set('paystack_enabled', true);
        Setting::set('paystack_secret_key', 'sk_test_123456');
    }

    public function test_admin_can_create_update_and_protect_country_with_application_fee(): void
    {
        $response = $this->actingAs($this->admin)->post(route('admin.countries.store'), [
            'name' => 'United Kingdom',
            'code' => 'gb',
            'application_fee_amount' => '150.00',
            'application_fee_currency' => 'gbp',
            'application_fee_instructions' => 'Pay UK application fee.',
            'is_active' => '1',
        ]);

        $response->assertRedirect(route('admin.countries.index'));

        $uk = Country::where('name', 'United Kingdom')->firstOrFail();
        $this->assertSame('GB', $uk->code);
        $this->assertSame('150.00', $uk->application_fee_amount);
        $this->assertSame('GBP', $uk->application_fee_currency);

        $university = University::create([
            'name' => 'Oxford Test University',
            'slug' => 'oxford-test-university',
            'city' => 'Oxford',
            'province' => 'Oxfordshire',
            'country' => $uk->name,
            'country_id' => $uk->id,
            'type' => 'public',
            'description' => 'Test university',
            'is_active' => true,
        ]);

        // Cannot delete a country that has universities
        $deleteBlocked = $this->actingAs($this->admin)->delete(route('admin.countries.destroy', $uk->id));
        $deleteBlocked->assertSessionHas('error');
        $this->assertDatabaseHas('countries', ['id' => $uk->id]);

        // Updating country name & fee syncs university country name
        $updateResponse = $this->actingAs($this->admin)->put(route('admin.countries.update', $uk->id), [
            'name' => 'UK',
            'code' => 'GB',
            'application_fee_amount' => '175.50',
            'application_fee_currency' => 'GBP',
            'application_fee_instructions' => 'Updated UK instructions.',
            'is_active' => '1',
        ]);

        $updateResponse->assertRedirect(route('admin.countries.index'));
        $this->assertSame('UK', $university->fresh()->country);
        $this->assertSame('175.50', $uk->fresh()->application_fee_amount);

        // Unused country can be deleted
        $unused = Country::create([
            'name' => 'Malaysia',
            'application_fee_amount' => 50,
            'application_fee_currency' => 'USD',
            'is_active' => true,
        ]);

        $deleteAllowed = $this->actingAs($this->admin)->delete(route('admin.countries.destroy', $unused->id));
        $deleteAllowed->assertSessionHas('success');
        $this->assertDatabaseMissing('countries', ['id' => $unused->id]);
    }

    public function test_admin_must_choose_existing_country_when_creating_university(): void
    {
        $invalid = $this->actingAs($this->admin)->post(route('admin.universities.store'), [
            'name' => 'No Country Uni',
            'city' => 'Kuala Lumpur',
            'province' => 'KL',
            'type' => 'public',
            'description' => 'Missing country',
        ]);
        $invalid->assertSessionHasErrors('country_id');

        $malaysia = Country::create([
            'name' => 'Malaysia',
            'code' => 'MY',
            'application_fee_amount' => 85,
            'application_fee_currency' => 'USD',
            'is_active' => true,
        ]);

        $valid = $this->actingAs($this->admin)->post(route('admin.universities.store'), [
            'name' => 'Malaya Test University',
            'country_id' => $malaysia->id,
            'city' => 'Kuala Lumpur',
            'province' => 'Federal Territory',
            'type' => 'public',
            'description' => 'Top Malaysian university',
            'is_active' => '1',
        ]);

        $valid->assertRedirect(route('admin.universities.index'));
        $uni = University::where('name', 'Malaya Test University')->firstOrFail();
        $this->assertSame($malaysia->id, $uni->country_id);
        $this->assertSame('Malaysia', $uni->country);
    }

    public function test_student_sees_and_pays_country_specific_application_fee(): void
    {
        $canada = Country::create([
            'name' => 'Canada',
            'code' => 'CA',
            'application_fee_amount' => 145.00,
            'application_fee_currency' => 'CAD',
            'application_fee_instructions' => 'Canada specific instructions',
            'is_active' => true,
        ]);

        $university = University::create([
            'name' => 'Toronto Test University',
            'slug' => 'toronto-test-university',
            'city' => 'Toronto',
            'province' => 'Ontario',
            'country' => $canada->name,
            'country_id' => $canada->id,
            'type' => 'public',
            'description' => 'Canadian university',
            'is_active' => true,
        ]);

        $program = Program::create([
            'university_id' => $university->id,
            'name' => 'BSc Computer Science',
            'slug' => 'bsc-cs-toronto',
            'degree_level' => 'bachelor',
            'field_of_study' => 'Computer Science',
            'description' => 'CS program',
            'duration_years' => 4,
            'tuition_fee_usd' => 15000,
            'service_charge_usd' => 500,
            'language' => 'English',
            'is_active' => true,
        ]);

        // Program search displays country and its fee
        $searchResponse = $this->actingAs($this->student)->get(route('student.programs.search'));
        $searchResponse->assertOk();
        $searchResponse->assertSee('Canada');
        $searchResponse->assertSee('CAD 145');

        // Student application create shows program's country & fee
        $createResponse = $this->actingAs($this->student)->get(route('student.applications.create', ['program_id' => $program->id]));
        $createResponse->assertOk();
        $createResponse->assertSee('Canada');
        $createResponse->assertSee('145.00');

        // Submit application form -> redirects to fee payment showing CAD 145.00
        $storeResponse = $this->actingAs($this->student)->post(route('student.applications.store'), [
            'program_id' => $program->id,
            'intake_year' => 2026,
            'intake_semester' => 'fall',
            'cover_letter' => 'Interested in CS.',
        ]);
        $storeResponse->assertRedirect(route('student.applications.payment'));

        $paymentPage = $this->actingAs($this->student)->get(route('student.applications.payment'));
        $paymentPage->assertOk();
        $paymentPage->assertSee('CAD');
        $paymentPage->assertSee('145.00');
        $paymentPage->assertSee('Canada specific instructions');

        // Complete bank transfer -> saves country fee amount & currency on Application
        $completeResponse = $this->actingAs($this->student)->post(route('student.applications.payment.complete'), [
            'payment_gateway' => 'bank_transfer',
            'payment_reference' => 'REF-CA-001',
            'payment_notes' => 'Paid CAD fee',
        ]);
        $completeResponse->assertRedirect(route('student.applications.index'));

        $application = Application::where('program_id', $program->id)->firstOrFail();
        $this->assertSame('145.00', $application->application_fee_amount);
        $this->assertSame('CAD', $application->application_fee_currency);
        $this->assertSame('unpaid', $application->application_fee_status);
    }

    public function test_agent_application_and_paystack_initiate_use_country_fee_and_free_country_waives_fee(): void
    {
        $germany = Country::create([
            'name' => 'Germany',
            'code' => 'DE',
            'application_fee_amount' => 0.00,
            'application_fee_currency' => 'EUR',
            'is_active' => true,
        ]);

        $germanUni = University::create([
            'name' => 'Berlin Tech University',
            'slug' => 'berlin-tech-university',
            'city' => 'Berlin',
            'province' => 'Berlin',
            'country' => $germany->name,
            'country_id' => $germany->id,
            'type' => 'public',
            'description' => 'German uni',
            'is_active' => true,
        ]);

        $freeProgram = Program::create([
            'university_id' => $germanUni->id,
            'name' => 'MSc Robotics',
            'slug' => 'msc-robotics-berlin',
            'degree_level' => 'master',
            'field_of_study' => 'Engineering',
            'description' => 'Robotics program',
            'duration_years' => 2,
            'tuition_fee_usd' => 0,
            'service_charge_usd' => 300,
            'language' => 'English',
            'is_active' => true,
        ]);

        $this->actingAs($this->agent)->post(route('agent.applications.store'), [
            'student_profile_id' => $this->managedStudentProfile->id,
            'program_id' => $freeProgram->id,
            'intake_year' => 2026,
            'intake_semester' => 'spring',
        ])->assertRedirect(route('agent.applications.payment'));

        $freePaymentPage = $this->actingAs($this->agent)->get(route('agent.applications.payment'));
        $freePaymentPage->assertOk();
        $freePaymentPage->assertSee('No Application Fee Required for Germany');

        $this->actingAs($this->agent)->post(route('agent.applications.payment.complete'), [
            'payment_notes' => 'Direct submission',
        ])->assertRedirect(route('agent.applications.index'));

        $freeApp = Application::where('program_id', $freeProgram->id)->firstOrFail();
        $this->assertSame('0.00', $freeApp->application_fee_amount);
        $this->assertSame('EUR', $freeApp->application_fee_currency);
        $this->assertSame('waived', $freeApp->application_fee_status);

        // Paid country via Paystack initiation verifies country amount/currency is sent
        $uk = Country::create([
            'name' => 'United Kingdom',
            'code' => 'GB',
            'application_fee_amount' => 95.00,
            'application_fee_currency' => 'GBP',
            'is_active' => true,
        ]);

        $ukUni = University::create([
            'name' => 'Manchester Test University',
            'slug' => 'manchester-test-university',
            'city' => 'Manchester',
            'province' => 'Greater Manchester',
            'country' => $uk->name,
            'country_id' => $uk->id,
            'type' => 'public',
            'description' => 'UK uni',
            'is_active' => true,
        ]);

        $paidProgram = Program::create([
            'university_id' => $ukUni->id,
            'name' => 'MBA Global',
            'slug' => 'mba-global-manchester',
            'degree_level' => 'master',
            'field_of_study' => 'Business',
            'description' => 'MBA program',
            'duration_years' => 1,
            'tuition_fee_usd' => 22000,
            'service_charge_usd' => 400,
            'language' => 'English',
            'is_active' => true,
        ]);

        Http::fake([
            'https://api.paystack.co/transaction/initialize' => Http::response([
                'status' => true,
                'data' => ['authorization_url' => 'https://checkout.paystack.com/test-uk'],
            ], 200),
        ]);

        $this->actingAs($this->agent)->post(route('agent.applications.store'), [
            'student_profile_id' => $this->managedStudentProfile->id,
            'program_id' => $paidProgram->id,
            'intake_year' => 2026,
            'intake_semester' => 'fall',
        ]);

        $paystackResponse = $this->actingAs($this->agent)->post(route('payment.app_fee.initiate'), [
            'payment_gateway' => 'paystack',
        ]);

        $paystackResponse->assertRedirect('https://checkout.paystack.com/test-uk');

        Http::assertSent(function ($request) {
            return $request->url() === 'https://api.paystack.co/transaction/initialize'
                && $request['amount'] === 9500
                && $request['currency'] === 'GBP';
        });
    }

    public function test_public_university_and_program_pages_render_country_and_application_fee(): void
    {
        $country = Country::create([
            'name' => 'Ireland',
            'code' => 'IE',
            'application_fee_amount' => 110.00,
            'application_fee_currency' => 'EUR',
            'is_active' => true,
        ]);

        $university = University::create([
            'name' => 'Dublin Test University',
            'slug' => 'dublin-test-university',
            'city' => 'Dublin',
            'province' => 'Leinster',
            'country' => $country->name,
            'country_id' => $country->id,
            'type' => 'public',
            'description' => 'Irish uni',
            'is_active' => true,
        ]);

        $program = Program::create([
            'university_id' => $university->id,
            'name' => 'BA Data Science',
            'slug' => 'ba-data-science-dublin',
            'degree_level' => 'bachelor',
            'field_of_study' => 'Data Science',
            'description' => 'Data Science',
            'duration_years' => 3,
            'tuition_fee_usd' => 14000,
            'service_charge_usd' => 350,
            'language' => 'English',
            'is_active' => true,
        ]);

        $this->get(route('universities.index'))
            ->assertOk()
            ->assertSee('Ireland')
            ->assertSee('EUR 110');

        $this->get(route('universities.show', $university->id))
            ->assertOk()
            ->assertSee('Ireland')
            ->assertSee('EUR 110.00');

        $this->get(route('programs.index'))
            ->assertOk()
            ->assertSee('Ireland')
            ->assertSee('EUR 110');

        $this->get(route('programs.show', $program->id))
            ->assertOk()
            ->assertSee('Ireland')
            ->assertSee('EUR 110.00');
    }

    public function test_admin_pages_for_countries_application_fees_and_universities_render_and_update(): void
    {
        $france = Country::create([
            'name' => 'France',
            'code' => 'FR',
            'application_fee_amount' => 130.00,
            'application_fee_currency' => 'EUR',
            'is_active' => true,
        ]);

        $university = University::create([
            'name' => 'Paris Test University',
            'slug' => 'paris-test-university',
            'city' => 'Paris',
            'province' => 'Ile-de-France',
            'country' => $france->name,
            'country_id' => $france->id,
            'type' => 'public',
            'description' => 'French uni',
            'is_active' => true,
        ]);

        $this->actingAs($this->admin)->get(route('admin.countries.index'))
            ->assertOk()
            ->assertSee('France')
            ->assertSee('EUR 130.00');

        $this->actingAs($this->admin)->get(route('admin.countries.create'))->assertOk();
        $this->actingAs($this->admin)->get(route('admin.countries.edit', $france->id))->assertOk();

        $this->actingAs($this->admin)->get(route('admin.application_fees.index'))
            ->assertOk()
            ->assertSee('France')
            ->assertSee('130.00');

        $this->actingAs($this->admin)->put(route('admin.application_fees.country_fee.update', $france->id), [
            'application_fee_amount' => '160.00',
            'application_fee_currency' => 'EUR',
            'application_fee_instructions' => 'Updated France fee instructions',
            'is_active' => '1',
        ])->assertRedirect();

        $this->assertSame('160.00', $france->fresh()->application_fee_amount);

        $this->actingAs($this->admin)->get(route('admin.universities.index'))
            ->assertOk()
            ->assertSee('Paris Test University')
            ->assertSee('EUR 160.00');

        $this->actingAs($this->admin)->get(route('admin.universities.create'))
            ->assertOk()
            ->assertSee('France');

        $this->actingAs($this->admin)->get(route('admin.universities.edit', $university->id))
            ->assertOk()
            ->assertSee('France');

        $spain = Country::create([
            'name' => 'Spain',
            'code' => 'ES',
            'application_fee_amount' => 75.00,
            'application_fee_currency' => 'EUR',
            'is_active' => true,
        ]);

        $this->actingAs($this->admin)->put(route('admin.universities.update', $university->id), [
            'name' => 'Paris Test University',
            'country_id' => $spain->id,
            'city' => 'Madrid',
            'province' => 'Madrid',
            'type' => 'private',
            'description' => 'Updated description',
            'is_active' => '1',
        ])->assertRedirect(route('admin.universities.index'));

        $updatedUni = $university->fresh();
        $this->assertSame($spain->id, $updatedUni->country_id);
        $this->assertSame('Spain', $updatedUni->country);
        $this->assertSame(75.0, $updatedUni->getApplicationFeeConfig()['amount']);
    }
}
