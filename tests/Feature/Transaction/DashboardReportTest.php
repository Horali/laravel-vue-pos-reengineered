<?php

namespace Tests\Feature\Transaction;

use App\Services\SalesStatistics;
use Carbon\CarbonImmutable;
use Illuminate\Support\Carbon;

class DashboardReportTest extends TransactionTestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        Carbon::setTestNow('2026-03-15 12:00:00');
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    public function test_dashboard_compares_this_month_with_last_month(): void
    {
        $this->order(['NIN1' => 1], at: CarbonImmutable::parse('2026-02-10'));        // last month: 27500, 1 item
        $this->order(['NIN1' => 1, 'CHO1' => 2], at: CarbonImmutable::parse('2026-03-02')); // 28460, 3 items
        $this->order(['TAB1' => 1], at: CarbonImmutable::parse('2026-03-14'));        // 16500, 1 item
        $this->order(['TAB1' => 5], at: CarbonImmutable::parse('2025-03-14'));        // same month, last year: ignored

        $this->actingAsAdmin()
            ->getJson('/api/v1/admin/home')
            ->assertOk()
            ->assertJson([
                'transaksi_bulan_ini' => 2,
                'transaksi_bulan_lalu' => 1,
                'peningkatan_transaksi' => 100,
                'pendapatan_bulan_ini' => 44960,
                'pendapatan_bulan_lalu' => 27500,
                'peningkatan_pendapatan' => 63.5,
                'product_sold' => 4,
                'product_sold_lastmo' => 1,
                'peningkatan_product_sold' => 300,
            ]);
    }

    public function test_dashboard_growth_is_zero_without_sales_and_100_when_last_month_was_empty(): void
    {
        $this->actingAsAdmin()->getJson('/api/v1/admin/home')
            ->assertJson(['transaksi_bulan_ini' => 0, 'peningkatan_transaksi' => 0, 'peningkatan_pendapatan' => 0]);

        $this->order(['TAB1' => 1], at: CarbonImmutable::parse('2026-03-01'));

        $this->getJson('/api/v1/admin/home')->assertJson(['peningkatan_transaksi' => 100, 'peningkatan_pendapatan' => 100]);
    }

    public function test_growth_is_relative_to_last_month(): void
    {
        $this->assertSame(50.0, SalesStatistics::growth(15, 10));
        $this->assertSame(-50.0, SalesStatistics::growth(5, 10));
        $this->assertSame(100.0, SalesStatistics::growth(3, 0));
        $this->assertSame(0.0, SalesStatistics::growth(0, 0));
    }

    public function test_dashboard_is_admin_only(): void
    {
        $this->actingAsKasir()->getJson('/api/v1/admin/home')->assertForbidden();
    }

    public function test_report_counts_sold_quantity_and_filters_by_year_and_month(): void
    {
        $this->order(['CHO1' => 5, 'NIN1' => 2], at: CarbonImmutable::parse('2026-03-10'));
        $this->order(['TAB1' => 3], at: CarbonImmutable::parse('2025-03-10'));

        $this->actingAsAdmin()
            ->getJson('/api/v1/report')
            ->assertOk()
            ->assertJsonPath('total.transaction', 2)
            ->assertJsonPath('total.transaction_thismo', 1)
            ->assertJsonPath('total.product_sold', 10)
            ->assertJsonPath('total.product_sold_thismo', 7)
            ->assertJsonPath('total.product', 4)
            ->assertJsonPath('total.category', 2)
            ->assertJsonPath('total.customer', 3);
    }

    public function test_report_chart_has_one_bar_per_day_for_the_last_seven_days(): void
    {
        $this->order(['TAB1' => 1], at: CarbonImmutable::parse('2026-03-15 08:00'));
        $this->order(['TAB1' => 1], at: CarbonImmutable::parse('2026-03-15 09:00'));
        $this->order(['TAB1' => 1], at: CarbonImmutable::parse('2026-03-09 09:00'));
        $this->order(['TAB1' => 1], at: CarbonImmutable::parse('2026-03-08 23:00')); // 8 days ago: outside

        $chart = $this->actingAsAdmin()->getJson('/api/v1/report')->json('transaction.chart');

        $this->assertSame([
            ['y' => '2026-03-09', 'a' => 1],
            ['y' => '2026-03-10', 'a' => 0],
            ['y' => '2026-03-11', 'a' => 0],
            ['y' => '2026-03-12', 'a' => 0],
            ['y' => '2026-03-13', 'a' => 0],
            ['y' => '2026-03-14', 'a' => 0],
            ['y' => '2026-03-15', 'a' => 2],
        ], $chart);
    }

    public function test_each_report_is_downloaded_as_a_pdf(): void
    {
        $this->order(['CHO1' => 1, 'NIN1' => 1]);
        $this->actingAsAdmin();

        foreach (['pdf_transaction' => 'laporan-transaksi', 'pdf_products' => 'daftar-produk', 'pdf_users' => 'daftar-pengguna'] as $path => $name) {
            $response = $this->get("/api/v1/report/{$path}")->assertOk();

            $this->assertSame('application/pdf', $response->headers->get('Content-Type'));
            $this->assertStringContainsString("attachment; filename={$name}-2026-03-15.pdf", $response->headers->get('Content-Disposition'));
            $this->assertStringStartsWith('%PDF', $response->getContent());
        }

        $this->assertFileDoesNotExist(public_path('pdf/transaction.pdf'));
    }

    public function test_reports_are_admin_only(): void
    {
        $this->actingAsKasir();

        $this->getJson('/api/v1/report')->assertForbidden();
        $this->getJson('/api/v1/report/pdf_users')->assertForbidden();
    }
}
