<?php

namespace Tests\Feature;

use App\Models\M_InvestorInterest;
use App\Models\M_UmkmProfile;
use App\Models\M_User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CooperationFlowTest extends TestCase
{
    use DatabaseTransactions;

    public function test_investor_can_complete_on_progress_cooperation_and_generate_document(): void
    {
        Storage::fake('public');

        $investor = M_User::create([
            'name' => 'Investor Test',
            'email' => 'investor-test-' . uniqid() . '@example.test',
            'password' => Hash::make('password'),
            'role' => 'investor',
        ]);

        $owner = M_User::create([
            'name' => 'UMKM Test',
            'email' => 'umkm-test-' . uniqid() . '@example.test',
            'password' => Hash::make('password'),
            'role' => 'umkm',
        ]);

        $profile = M_UmkmProfile::create([
            'user_id' => $owner->id,
            'umkm_name' => 'UMKM Uji Coba',
            'category' => 'Makanan',
            'location' => 'Bandung',
            'description' => 'Deskripsi',
            'contact_info' => '08123456789',
            'status' => 'active',
        ]);

        $interest = M_InvestorInterest::create([
            'investor_id' => $investor->id,
            'umkm_id' => $profile->id,
            'message' => 'Ajuan uji coba',
            'status' => 'on_progress',
        ]);

        $this->actingAs($investor)
            ->get(route('investor.cooperation.form', $interest->id))
            ->assertOk()
            ->assertSee('Formulir Detail Kerja Sama');

        $signature = UploadedFile::fake()->image('ttd.png', 200, 100);

        $response = $this->actingAs($investor)->post(route('investor.cooperation.submit', $interest->id), [
            'start_date' => '2026-01-01',
            'end_date' => '2026-12-31',
            'cooperation_type' => 'pemberian_dana',
            'funding_amount' => 5000000,
            'signature' => $signature,
        ]);

        $response->assertRedirect(route('investor.cooperation.document', $interest->id));

        $interest->refresh();
        $this->assertSame('completed', $interest->status);
        $this->assertNotNull($interest->signature_path);
        $this->assertNotNull($interest->document_number);
        Storage::disk('public')->assertExists($interest->signature_path);

        $this->actingAs($investor)
            ->get(route('investor.cooperation.document', $interest->id))
            ->assertOk()
            ->assertSee('SURAT PERJANJIAN KERJA SAMA')
            ->assertSee('Rp 5.000.000,00')
            ->assertSee('UMKM Uji Coba');

        $pdfResponse = $this->actingAs($investor)->get(route('investor.cooperation.pdf', $interest->id));
        $pdfResponse->assertOk();
        $this->assertStringContainsString('application/pdf', $pdfResponse->headers->get('content-type'));
    }

    public function test_admin_can_view_user_billboard_and_cooperation_pages_read_only(): void
    {
        $admin = M_User::create([
            'name' => 'Admin Test',
            'email' => 'admin-test-' . uniqid() . '@example.test',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        $this->actingAs($admin)->get(route('admin.dashboard'))->assertOk();
        $this->actingAs($admin)->get(route('admin.users.investor'))->assertOk()->assertSee('Pengguna Investor');
        $this->actingAs($admin)->get(route('admin.users.umkm'))->assertOk()->assertSee('Pengguna UMKM');
        $this->actingAs($admin)->get(route('admin.billboards'))->assertOk()->assertSee('Kelola Billboard');
        $this->actingAs($admin)->get(route('admin.cooperations'))->assertOk()->assertSee('Admin hanya dapat melihat')->assertSee('Print Laporan');
        $this->actingAs($admin)->get(route('admin.reports.investor'))->assertOk()->assertSee('Laporan Investor')->assertSee('Print Laporan');
        $this->actingAs($admin)->get(route('admin.reports.umkm'))->assertOk()->assertSee('Laporan UMKM')->assertSee('Print Laporan');
    }

    public function test_admin_can_add_and_delete_billboard_category(): void
    {
        $admin = M_User::create([
            'name' => 'Admin Kategori',
            'email' => 'admin-kategori-' . uniqid() . '@example.test',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        $categoryName = 'Kategori Uji ' . uniqid();

        $this->actingAs($admin)
            ->post(route('admin.categories.store'), ['name' => $categoryName])
            ->assertRedirect();

        $category = \App\Models\M_BillboardCategory::where('name', $categoryName)->firstOrFail();

        $this->actingAs($admin)
            ->get(route('admin.categories'))
            ->assertOk()
            ->assertSee($categoryName);

        $this->actingAs($admin)
            ->delete(route('admin.categories.delete', $category->id))
            ->assertRedirect();

        $this->assertDatabaseMissing('billboard_categories', ['id' => $category->id]);
    }

    public function test_form_is_not_accessible_when_status_is_pending(): void
    {
        $investor = M_User::create([
            'name' => 'Investor Test 2',
            'email' => 'investor-test2-' . uniqid() . '@example.test',
            'password' => Hash::make('password'),
            'role' => 'investor',
        ]);

        $owner = M_User::create([
            'name' => 'UMKM Test 2',
            'email' => 'umkm-test2-' . uniqid() . '@example.test',
            'password' => Hash::make('password'),
            'role' => 'umkm',
        ]);

        $profile = M_UmkmProfile::create([
            'user_id' => $owner->id,
            'umkm_name' => 'UMKM Pending',
            'category' => 'Jasa',
            'location' => 'Jakarta',
            'description' => 'Deskripsi',
            'contact_info' => '08123456789',
            'status' => 'active',
        ]);

        $interest = M_InvestorInterest::create([
            'investor_id' => $investor->id,
            'umkm_id' => $profile->id,
            'message' => 'Ajuan pending',
            'status' => 'pending',
        ]);

        $this->actingAs($investor)
            ->get(route('investor.cooperation.form', $interest->id))
            ->assertRedirect(route('investor.interests'));
    }
}
