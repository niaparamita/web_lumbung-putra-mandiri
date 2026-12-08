<?php

namespace Tests\Feature;

use App\Models\Currency;
use App\Models\Service;
use App\Models\Setting;
use App\Models\User;
use App\Support\BusinessHours;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class WebsiteTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    public function test_public_pages_load(): void
    {
        foreach (['/', '/kurs', '/layanan', '/tentang-kami', '/lokasi', '/kontak'] as $url) {
            $this->get($url)->assertOk()->assertSee('LUMBUNG PUTRA MANDIRI')->assertSee('0812-3931-1012');
        }
    }

    public function test_real_rates_shown_in_single_column(): void
    {
        $this->get('/kurs')
            ->assertSee('18.075')->assertSee('11.925')->assertSee('19.850')->assertSee('112,50')
            ->assertSee('Kurs (Rp)')->assertDontSee('Kami jual')
            ->assertSee('Update: Jumat, 27/11/2026')
            // mata uang contoh (nonaktif, kurs 0) tidak tampil
            ->assertDontSee('Dolar Singapura')->assertDontSee('Baht Thailand');
    }

    public function test_buy_sell_columns_appear_when_sell_differs(): void
    {
        Currency::where('code', 'USD')->update(['sell_rate' => 18200]);
        $this->get('/kurs')->assertSee('Kami beli')->assertSee('Kami jual')->assertSee('18.200');
    }

    public function test_license_badge_only_when_number_filled(): void
    {
        $this->get('/tentang-kami')->assertSee('Berizin Bank Indonesia (KUPVA BB)')->assertSee('28/20/KEP.GBI/Dpr/2026');

        Setting::setMany(['license_number' => '']);
        $this->get('/tentang-kami')->assertDontSee('KUPVA BB');
        $this->get('/')->assertDontSee('KUPVA BB');
    }

    public function test_empty_optional_content_is_hidden(): void
    {
        // email, visi, misi belum ada dari pemilik -> tidak tampil
        $this->get('/kontak')->assertDontSee('mailto:');
        $this->get('/tentang-kami')->assertDontSee('>Visi<', false)->assertDontSee('>Misi<', false);
    }

    public function test_business_hours_status_uses_wita(): void
    {
        $tz = 'Asia/Makassar';
        $this->assertTrue(BusinessHours::status(Carbon::create(2026, 12, 8, 9, 0, 0, $tz))['open']);   // Selasa
        $this->assertFalse(BusinessHours::status(Carbon::create(2026, 12, 8, 17, 0, 0, $tz))['open']);
        $this->assertTrue(BusinessHours::status(Carbon::create(2026, 12, 12, 13, 59, 0, $tz))['open']); // Sabtu
        $this->assertFalse(BusinessHours::status(Carbon::create(2026, 12, 12, 14, 0, 0, $tz))['open']);
        $this->assertTrue(BusinessHours::status(Carbon::create(2026, 12, 13, 14, 15, 0, $tz))['open']); // Minggu
        $this->get('/lokasi')->assertSee('08.30 – 16.30 WITA')->assertSee('08.30 – 14.00 WITA')->assertSee('08.30 – 14.30 WITA');
    }

    public function test_admin_requires_login(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');
        $this->get('/admin/mata-uang')->assertRedirect('/admin/login');
    }

    public function test_login_success_and_failure(): void
    {
        $this->post('/admin/login', ['email' => 'admin@lumbungputramandiri.com', 'password' => 'salah'])
            ->assertSessionHasErrors('email');
        $this->post('/admin/login', ['email' => 'admin@lumbungputramandiri.com', 'password' => 'GantiPassword123!'])
            ->assertRedirect('/admin');
        $this->assertAuthenticated();
    }

    public function test_admin_pages_load(): void
    {
        $this->actingAs(User::first());
        foreach (['/admin', '/admin/mata-uang', '/admin/mata-uang/tambah', '/admin/layanan', '/admin/layanan/tambah', '/admin/konten'] as $url) {
            $this->get($url)->assertOk();
        }
        $this->get('/admin/mata-uang/'.Currency::first()->id.'/ubah')->assertOk();
        $this->get('/admin/layanan/'.Service::first()->id.'/ubah')->assertOk();
    }

    public function test_currency_crud_and_bulk_rates(): void
    {
        $this->actingAs(User::first());

        // kurs jual boleh kosong -> disamakan dengan kurs beli
        $this->post('/admin/mata-uang', [
            'code' => 'chf', 'name' => 'Franc Swiss', 'unit' => 1, 'buy_rate' => 18000, 'is_active' => 1,
        ])->assertRedirect('/admin/mata-uang');
        $chf = Currency::where('code', 'CHF')->firstOrFail();
        $this->assertEquals('18000.00', $chf->sell_rate);

        // kurs jual < beli ditolak
        $this->put("/admin/mata-uang/{$chf->id}", [
            'code' => 'CHF', 'name' => 'Franc Swiss', 'unit' => 1, 'buy_rate' => 18000, 'sell_rate' => 17000,
        ])->assertSessionHasErrors('sell_rate');

        $usd = Currency::where('code', 'USD')->first();
        $sgd = Currency::where('code', 'SGD')->first();
        $this->put('/admin/kurs', ['rates' => [
            $usd->id => ['buy_rate' => 18100, 'sell_rate' => null, 'is_active' => 1],
            $sgd->id => ['buy_rate' => 13900, 'sell_rate' => 14000, 'is_active' => 1],
        ]])->assertRedirect('/admin/mata-uang');
        $this->assertEquals('18100.00', $usd->fresh()->sell_rate);
        $this->get('/kurs')->assertSee('Dolar Singapura')->assertSee('Kami jual');

        $this->delete("/admin/mata-uang/{$chf->id}")->assertRedirect();
        $this->assertDatabaseMissing('currencies', ['code' => 'CHF']);
    }

    public function test_service_crud(): void
    {
        $this->actingAs(User::first());
        $this->post('/admin/layanan', ['title' => 'Antar Valas', 'icon' => 'coins', 'summary' => 'Uji', 'is_active' => 1])
            ->assertRedirect('/admin/layanan');
        $this->get('/layanan')->assertSee('Antar Valas')->assertSee('#i-coins', false);
        $s = Service::where('title', 'Antar Valas')->first();
        $this->delete("/admin/layanan/{$s->id}");
        $this->get('/layanan')->assertDontSee('Antar Valas');
    }

    public function test_settings_update_reflects_on_site(): void
    {
        $this->actingAs(User::first());
        $data = Setting::allValues();
        $data['email'] = 'info@contoh.test';
        $this->put('/admin/konten', $data)->assertSessionHasNoErrors();
        $this->get('/kontak')->assertSee('info@contoh.test');

        $this->put('/admin/konten', ['whatsapp' => '0812abc'] + $data)->assertSessionHasErrors('whatsapp');
        $this->put('/admin/konten', ['hours_saturday' => 'jam 8 sampai 2'] + $data)->assertSessionHasErrors('hours_saturday');
    }
}
