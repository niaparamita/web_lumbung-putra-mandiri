<?php

namespace Tests\Feature;

use App\Models\Currency;
use App\Models\Service;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WebsiteTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    public function test_public_pages_load(): void
    {
        foreach (['/', '/kurs', '/layanan', '/tentang-kami', '/kontak'] as $url) {
            $this->get($url)->assertOk()->assertSee('LUMBUNG PUTRA MANDIRI');
        }
        $this->get('/kurs')->assertSee('USD')->assertSee('Rp 16.450,00');
    }

    public function test_inactive_currency_hidden(): void
    {
        Currency::where('code', 'THB')->update(['is_active' => false]);
        $this->get('/kurs')->assertDontSee('Baht Thailand');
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
    }

    public function test_currency_crud_and_bulk_rates(): void
    {
        $this->actingAs(User::first());

        $this->post('/admin/mata-uang', [
            'code' => 'chf', 'name' => 'Franc Swiss', 'unit' => 1,
            'buy_rate' => 18000, 'sell_rate' => 18300, 'is_active' => 1,
        ])->assertRedirect('/admin/mata-uang');
        $chf = Currency::where('code', 'CHF')->firstOrFail();

        // kurs jual < beli ditolak
        $this->put("/admin/mata-uang/{$chf->id}", [
            'code' => 'CHF', 'name' => 'Franc Swiss', 'unit' => 1, 'buy_rate' => 18000, 'sell_rate' => 17000,
        ])->assertSessionHasErrors('sell_rate');

        $usd = Currency::where('code', 'USD')->first();
        $this->put('/admin/kurs', ['rates' => [$usd->id => ['buy_rate' => 16000, 'sell_rate' => 16200]]])
            ->assertRedirect('/admin/mata-uang');
        $this->assertEquals('16000.00', $usd->fresh()->buy_rate);

        $this->delete("/admin/mata-uang/{$chf->id}")->assertRedirect();
        $this->assertDatabaseMissing('currencies', ['code' => 'CHF']);
    }

    public function test_service_crud(): void
    {
        $this->actingAs(User::first());
        $this->post('/admin/layanan', ['title' => 'Antar Valas', 'summary' => 'Uji', 'is_active' => 1])
            ->assertRedirect('/admin/layanan');
        $this->get('/layanan')->assertSee('Antar Valas');
        $s = Service::where('title', 'Antar Valas')->first();
        $this->delete("/admin/layanan/{$s->id}");
        $this->get('/layanan')->assertDontSee('Antar Valas');
    }

    public function test_settings_update_reflects_on_site(): void
    {
        $this->actingAs(User::first());
        $data = \App\Models\Setting::allValues();
        $data['phone'] = '(0361) 123-4567';
        $this->put('/admin/konten', $data)->assertSessionHasNoErrors();
        $this->get('/kontak')->assertSee('(0361) 123-4567');

        $data['whatsapp'] = '0812abc';
        $this->put('/admin/konten', $data)->assertSessionHasErrors('whatsapp');
    }
}
