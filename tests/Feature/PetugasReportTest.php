<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PetugasReportTest extends TestCase
{
    use RefreshDatabase;

    private User $superAdmin;

    private User $petugas;

    private User $member;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolePermissionSeeder::class);

        $this->superAdmin = User::factory()->create(['is_active' => true]);
        $this->superAdmin->assignRole('Super Admin');

        $this->petugas = User::factory()->create(['is_active' => true]);
        $this->petugas->assignRole('Petugas');

        $this->member = User::factory()->create(['is_active' => true]);
        $this->member->assignRole('Member');
    }

    public function test_petugas_can_view_reports_with_charts_script_and_all_canvases(): void
    {
        $response = $this->actingAs($this->petugas)->get(route('petugas.reports.index'));

        $response->assertStatus(200);
        $response->assertSee('chart.umd.min.js', false);
        $response->assertSee('id="reportMonthlyChart"', false);
        $response->assertSee('id="reportCategoryChart"', false);
        $response->assertSee('id="reportTopArticlesChart"', false);
        $response->assertSee('id="reportApplicationStatusChart"', false);
        $response->assertSee('Belum ada data status permohonan');
        $response->assertSee('Tidak ada status permohonan yang dapat ditampilkan pada');
        $response->assertSee('new Chart(document.getElementById(\'reportMonthlyChart\')', false);
        $response->assertSee(route('petugas.reports.print'), false);
        $response->assertSee(route('petugas.reports.pdf'), false);
    }

    public function test_petugas_report_period_and_category_filter_works(): void
    {
        $response = $this->actingAs($this->petugas)->get(route('petugas.reports.index', [
            'month' => 11,
            'year' => 2026,
            'category' => 'all',
        ]));

        $response->assertStatus(200);
        $response->assertSee('November 2026');
    }

    public function test_petugas_can_access_report_print_and_pdf_export(): void
    {
        $printResponse = $this->actingAs($this->petugas)->get(route('petugas.reports.print'));
        $printResponse->assertStatus(200);
        $printResponse->assertSee('Laporan Resmi AnimalFriends');

        $pdfResponse = $this->actingAs($this->petugas)->get(route('petugas.reports.pdf'));
        $pdfResponse->assertStatus(200);
        $this->assertStringContainsString('application/pdf', (string) $pdfResponse->headers->get('content-type'));
    }

    public function test_super_admin_reports_still_work_and_member_is_forbidden(): void
    {
        $adminResponse = $this->actingAs($this->superAdmin)->get(route('super-admin.reports.index'));
        $adminResponse->assertStatus(200);
        $adminResponse->assertSee('chart.umd.min.js', false);

        $memberResponse = $this->actingAs($this->member)->get(route('petugas.reports.index'));
        $memberResponse->assertStatus(403);
    }
}
