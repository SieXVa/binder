<?php

namespace Tests\Feature;

use App\Models\M_KetertarikanInvestor;
use App\Models\M_ProfilUmkm;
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

        $profile = M_ProfilUmkm::create([
            'user_id' => $owner->id,
            'umkm_name' => 'UMKM Uji Coba',
            'category' => 'Makanan',
            'location' => 'Bandung',
            'description' => 'Deskripsi',
            'contact_info' => '08123456789',
            'status' => 'active',
        ]);

        $interest = M_KetertarikanInvestor::create([
            'investor_id' => $investor->id,
            'umkm_id' => $profile->id,
            'message' => 'Ajuan uji coba',
            'status' => 'on_progress',
        ]);

        $this->actingAs($investor)
            ->get(route('investor.kerja-sama.formulir', $interest->id))
            ->assertOk()
            ->assertSee('Formulir Detail Kerja Sama');

        $signature = UploadedFile::fake()->image('ttd.png', 200, 100);

        $response = $this->actingAs($investor)->post(route('investor.kerja-sama.kirim', $interest->id), [
            'start_date' => '2026-01-01',
            'end_date' => '2026-12-31',
            'cooperation_type' => 'pemberian_dana',
            'funding_amount' => 5000000,
            'signature' => $signature,
        ]);

        $response->assertRedirect(route('investor.kerja-sama.dokumen', $interest->id));

        $interest->refresh();
        $this->assertSame('completed', $interest->status);
        $this->assertNotNull($interest->signature_path);
        $this->assertNotNull($interest->document_number);
        Storage::disk('public')->assertExists($interest->signature_path);

        $this->actingAs($investor)
            ->get(route('investor.kerja-sama.dokumen', $interest->id))
            ->assertOk()
            ->assertSee('SURAT PERJANJIAN KERJA SAMA')
            ->assertSee('Rp 5.000.000,00')
            ->assertSee('UMKM Uji Coba');

        $pdfResponse = $this->actingAs($investor)->get(route('investor.kerja-sama.pdf', $interest->id));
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

        $this->actingAs($admin)->get(route('admin.dasbor'))->assertOk();
        $this->actingAs($admin)->get(route('admin.pengguna.investor'))->assertOk()->assertSee('Pengguna Investor');
        $this->actingAs($admin)->get(route('admin.pengguna.umkm'))->assertOk()->assertSee('Pengguna UMKM');
        $this->actingAs($admin)->get(route('admin.billboard'))->assertOk()->assertSee('Kelola Billboard');
        $this->actingAs($admin)->get(route('admin.kerja-sama'))->assertOk()->assertSee('Admin hanya dapat melihat')->assertSee('Print Laporan');
        $this->actingAs($admin)->get(route('admin.laporan.investor'))->assertOk()->assertSee('Laporan Investor')->assertSee('Print Laporan');
        $this->actingAs($admin)->get(route('admin.laporan.umkm'))->assertOk()->assertSee('Laporan UMKM')->assertSee('Print Laporan');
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
            ->post(route('admin.kategori.store'), ['name' => $categoryName])
            ->assertRedirect();

        $category = \App\Models\M_Kategori::where('name', $categoryName)->firstOrFail();

        $this->actingAs($admin)
            ->get(route('admin.kategori'))
            ->assertOk()
            ->assertSee($categoryName);

        $this->actingAs($admin)
            ->delete(route('admin.kategori.delete', $category->id))
            ->assertRedirect();

        $this->assertDatabaseMissing('kategori', ['id' => $category->id]);
    }

    public function test_umkm_can_deactivate_and_delete_billboard_and_admin_sees_status(): void
    {
        $owner = M_User::create([
            'name' => 'UMKM Pemilik',
            'email' => 'umkm-pemilik-' . uniqid() . '@example.test',
            'password' => Hash::make('password'),
            'role' => 'umkm',
        ]);

        $admin = M_User::create([
            'name' => 'Admin Billboard',
            'email' => 'admin-billboard-' . uniqid() . '@example.test',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        $profile = M_ProfilUmkm::create([
            'user_id' => $owner->id,
            'umkm_name' => 'UMKM Nonaktif',
            'category' => 'Makanan',
            'location' => 'Bandung',
            'description' => 'Deskripsi',
            'contact_info' => '08123456789',
            'status' => 'active',
        ]);

        $this->actingAs($owner)
            ->put(route('umkm.update', $profile->id), [
                'umkm_name' => $profile->umkm_name,
                'category' => $profile->category,
                'location' => $profile->location,
                'description' => $profile->description,
                'contact_info' => $profile->contact_info,
                'status' => 'inactive',
            ])
            ->assertRedirect(route('umkm.dasbor'));

        $this->assertSame('inactive', $profile->fresh()->status);

        $this->actingAs($admin)
            ->get(route('admin.billboard'))
            ->assertOk()
            ->assertSee('Nonaktif');

        $this->actingAs($owner)
            ->delete(route('umkm.destroy', $profile->id))
            ->assertRedirect(route('umkm.dasbor'));

        $this->assertDatabaseMissing('profil_umkm', ['id' => $profile->id]);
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

        $profile = M_ProfilUmkm::create([
            'user_id' => $owner->id,
            'umkm_name' => 'UMKM Pending',
            'category' => 'Jasa',
            'location' => 'Jakarta',
            'description' => 'Deskripsi',
            'contact_info' => '08123456789',
            'status' => 'active',
        ]);

        $interest = M_KetertarikanInvestor::create([
            'investor_id' => $investor->id,
            'umkm_id' => $profile->id,
            'message' => 'Ajuan pending',
            'status' => 'pending',
        ]);

        $this->actingAs($investor)
            ->get(route('investor.kerja-sama.formulir', $interest->id))
            ->assertRedirect(route('investor.ketertarikan'));
    }
}
