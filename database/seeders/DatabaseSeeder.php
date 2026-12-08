<?php

namespace Database\Seeders;

use App\Models\Currency;
use App\Models\Service;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

/**
 * Data awal website.
 * - Kontak, alamat, jam buka, izin BI, dan kurs USD/AUD/EUR/JPY = DATA ASLI (dari pemilik, 08/12/2026).
 * - 8 mata uang lain = DATA CONTOH: disimpan nonaktif dengan kurs 0, tidak tampil di website
 *   sampai admin mengisi kurs dan mengaktifkannya.
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => env('ADMIN_EMAIL', 'admin@lumbungputramandiri.com')],
            ['name' => 'Administrator', 'password' => env('ADMIN_PASSWORD', 'GantiPassword123!')]
        );

        // Kurs dari poster "Update hari ini: Jumat 27/11/2026". Satu angka per mata uang,
        // jadi kurs beli = kurs jual dan website menampilkan satu kolom "Kurs".
        $ratesDate = Carbon::create(2026, 11, 27, 8, 30, 0, config('app.timezone'));

        // [kode, nama, negara, unit, kurs, aktif]
        $currencies = [
            ['USD', 'Dolar Amerika Serikat', 'Amerika Serikat', 1, 18075, true],
            ['AUD', 'Dolar Australia', 'Australia', 1, 11925, true],
            ['EUR', 'Euro', 'Uni Eropa', 1, 19850, true],
            ['JPY', 'Yen Jepang', 'Jepang', 1, 112.50, true],
            // Data contoh: nonaktif, kurs belum diisi
            ['SGD', 'Dolar Singapura', 'Singapura', 1, 0, false],
            ['MYR', 'Ringgit Malaysia', 'Malaysia', 1, 0, false],
            ['SAR', 'Riyal Arab Saudi', 'Arab Saudi', 1, 0, false],
            ['CNY', 'Yuan Tiongkok', 'Tiongkok', 1, 0, false],
            ['GBP', 'Pound Sterling', 'Inggris', 1, 0, false],
            ['HKD', 'Dolar Hong Kong', 'Hong Kong', 1, 0, false],
            ['KRW', 'Won Korea Selatan', 'Korea Selatan', 1000, 0, false],
            ['THB', 'Baht Thailand', 'Thailand', 1, 0, false],
        ];
        foreach ($currencies as $i => [$code, $name, $country, $unit, $rate, $active]) {
            $currency = Currency::updateOrCreate(['code' => $code], [
                'name' => $name, 'country' => $country, 'flag' => null, 'unit' => $unit,
                'buy_rate' => $rate, 'sell_rate' => $rate, 'sort_order' => $i + 1, 'is_active' => $active,
                'description' => $active ? null : 'Data contoh. Isi kurs lalu aktifkan bila mata uang ini tersedia.',
            ]);
            if ($active) {
                $currency->timestamps = false;
                $currency->forceFill(['updated_at' => $ratesDate])->save();
            }
        }

        // Sesuai profil perusahaan (bagian 3. Bidang dan Kegiatan Usaha)
        $services = [
            ['exchange', 'Penukaran Valas ke Rupiah', 'Tukar mata uang asing Anda ke Rupiah di kantor kami di Sanur.',
                "Bawa uang kertas asing Anda ke kantor kami. Petugas akan memeriksa uang, menghitung sesuai kurs hari itu, dan menyerahkan Rupiah kepada Anda.\n\nSiapkan kartu identitas (KTP/paspor) sesuai ketentuan yang berlaku."],
            ['wallet', 'Penukaran Rupiah ke Valas', 'Siapkan mata uang asing untuk perjalanan, studi, atau kebutuhan bisnis Anda.',
                "Tukar Rupiah ke mata uang asing yang tersedia. Untuk jumlah besar, hubungi kami lewat WhatsApp lebih dulu agar ketersediaan dapat dipastikan.\n\nSiapkan kartu identitas (KTP/paspor) sesuai ketentuan yang berlaku."],
            ['trend', 'Informasi Nilai Tukar', 'Cek kurs terbaru langsung di website atau tanyakan lewat WhatsApp.',
                'Kurs dapat berubah sewaktu-waktu mengikuti pasar. Kurs final adalah kurs pada saat transaksi di kantor.'],
            ['globe', 'Informasi Jenis Mata Uang', 'Daftar mata uang asing yang kami layani.',
                'Lihat halaman Kurs untuk daftar mata uang yang tersedia. Ketersediaan stok dapat dikonfirmasi melalui WhatsApp.'],
        ];
        Service::query()->delete();
        foreach ($services as $i => [$icon, $title, $summary, $desc]) {
            Service::create([
                'title' => $title, 'icon' => $icon, 'summary' => $summary, 'description' => $desc,
                'sort_order' => $i + 1, 'is_active' => true,
            ]);
        }

        Setting::setMany([
            'company_name'        => 'PT. LUMBUNG PUTRA MANDIRI',
            'tagline'             => 'Authorized Money Changer',
            'license_number'      => '28/20/KEP.GBI/Dpr/2026',
            'license_date'        => '21 Mei 2026',
            'license_valid_until' => '31 Desember 2027',
            'hero_title'          => 'Tukar Valuta Asing dengan Aman dan Terpercaya',
            'hero_subtitle'       => 'PT. LUMBUNG PUTRA MANDIRI melayani penukaran mata uang asing ke Rupiah maupun sebaliknya untuk masyarakat, wisatawan, dan pelanggan di Sanur, Denpasar.',
            'about_short'         => 'PT. LUMBUNG PUTRA MANDIRI merupakan perusahaan yang bergerak di bidang jasa pertukaran mata uang asing atau money changer. Kami menyediakan layanan penukaran mata uang asing ke Rupiah maupun sebaliknya untuk memenuhi kebutuhan masyarakat, wisatawan, serta pelanggan yang membutuhkan transaksi pertukaran mata uang.',
            'about_long'          => "PT. LUMBUNG PUTRA MANDIRI merupakan perusahaan yang bergerak di bidang jasa pertukaran mata uang asing atau money changer. Perusahaan ini menyediakan layanan penukaran mata uang asing ke Rupiah maupun sebaliknya untuk memenuhi kebutuhan masyarakat, wisatawan, serta pelanggan yang membutuhkan transaksi pertukaran mata uang.\n\nDalam menjalankan usahanya, perusahaan berupaya memberikan pelayanan yang profesional, aman, dan terpercaya, serta memberikan kemudahan bagi pelanggan dalam memperoleh informasi mengenai layanan dan nilai tukar mata uang.",
            'history'             => '',
            'vision'              => '',
            'mission'             => '',
            'address'             => "Jln. By Pass Ngurah Rai 208\nSanur, Denpasar, Bali",
            'whatsapp'            => '6281239311012',
            'whatsapp_2'          => '6282145528913',
            'phone'               => '',
            'email'               => '',
            'hours_weekday'       => '08:30-16:30',
            'hours_saturday'      => '08:30-14:00',
            'hours_sunday'        => '08:30-14:30',
            'hours_note'          => 'Jam dapat berbeda pada hari libur nasional. Hubungi kami lewat WhatsApp untuk memastikan.',
            'maps_url'            => 'https://share.google/XLiCcsduilIekN3CW',
            'maps_embed_url'      => 'https://www.google.com/maps?q='.urlencode('Jl. By Pass Ngurah Rai No.208, Sanur, Denpasar, Bali').'&output=embed',
            'rate_note'           => 'Kurs dapat berubah sewaktu-waktu. Kurs final adalah kurs pada saat transaksi di kantor kami. Untuk info best rate, hubungi WhatsApp kami.',
        ]);
        // Bersihkan field lama v1 yang sudah tidak dipakai
        Setting::whereIn('key', ['hours'])->delete();
    }
}
