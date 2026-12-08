<?php

namespace Database\Seeders;

use App\Models\Currency;
use App\Models\Service;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * SEMUA DATA DI BAWAH ADALAH DATA CONTOH.
 * Ganti alamat, kontak, dan kurs dengan data asli lewat halaman admin.
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => env('ADMIN_EMAIL', 'admin@lumbungputramandiri.com')],
            ['name' => 'Administrator', 'password' => env('ADMIN_PASSWORD', 'GantiPassword123!')]
        );

        // [kode, nama, negara, bendera, unit, beli, jual] — angka contoh, bukan kurs resmi
        $currencies = [
            ['USD', 'Dolar Amerika Serikat', 'Amerika Serikat', '🇺🇸', 1, 16450, 16600],
            ['SGD', 'Dolar Singapura', 'Singapura', '🇸🇬', 1, 12250, 12400],
            ['EUR', 'Euro', 'Uni Eropa', '🇪🇺', 1, 17800, 18050],
            ['AUD', 'Dolar Australia', 'Australia', '🇦🇺', 1, 10650, 10850],
            ['JPY', 'Yen Jepang', 'Jepang', '🇯🇵', 100, 10600, 10850],
            ['MYR', 'Ringgit Malaysia', 'Malaysia', '🇲🇾', 1, 3700, 3820],
            ['SAR', 'Riyal Arab Saudi', 'Arab Saudi', '🇸🇦', 1, 4320, 4450],
            ['CNY', 'Yuan Tiongkok', 'Tiongkok', '🇨🇳', 1, 2240, 2330],
            ['GBP', 'Pound Sterling', 'Inggris', '🇬🇧', 1, 20750, 21050],
            ['HKD', 'Dolar Hong Kong', 'Hong Kong', '🇭🇰', 1, 2090, 2150],
            ['KRW', 'Won Korea Selatan', 'Korea Selatan', '🇰🇷', 1000, 11500, 12100],
            ['THB', 'Baht Thailand', 'Thailand', '🇹🇭', 1, 455, 480],
        ];
        foreach ($currencies as $i => [$code, $name, $country, $flag, $unit, $buy, $sell]) {
            Currency::updateOrCreate(['code' => $code], [
                'name' => $name, 'country' => $country, 'flag' => $flag, 'unit' => $unit,
                'buy_rate' => $buy, 'sell_rate' => $sell, 'sort_order' => $i + 1, 'is_active' => true,
            ]);
        }

        $services = [
            ['💱', 'Penukaran Valas ke Rupiah', 'Tukar mata uang asing Anda ke Rupiah dengan kurs kompetitif dan proses cepat.',
                "Bawa uang kertas asing dalam kondisi baik ke kantor kami. Petugas akan memeriksa keaslian uang, menghitung sesuai kurs beli hari itu, dan menyerahkan Rupiah beserta bukti transaksi.\n\nSiapkan kartu identitas (KTP/paspor) sesuai ketentuan yang berlaku."],
            ['💵', 'Penukaran Rupiah ke Valas', 'Siapkan mata uang asing untuk perjalanan, ibadah, studi, atau bisnis Anda.',
                "Kami menyediakan berbagai mata uang asing populer. Untuk jumlah besar atau mata uang tertentu, hubungi kami lebih dulu agar stok dapat disiapkan.\n\nSiapkan kartu identitas (KTP/paspor) sesuai ketentuan yang berlaku."],
            ['📈', 'Informasi Kurs Harian', 'Pantau kurs beli dan jual terbaru langsung dari website kami.',
                'Kurs diperbarui oleh tim kami setiap hari kerja. Kurs dapat berubah sewaktu-waktu mengikuti pasar; kurs final adalah kurs saat transaksi di kantor.'],
            ['🌏', 'Informasi Jenis Mata Uang', 'Daftar mata uang asing yang tersedia beserta negara asalnya.',
                'Lihat halaman Kurs untuk daftar lengkap mata uang yang kami layani. Ketersediaan stok dapat dikonfirmasi melalui telepon atau WhatsApp.'],
            ['🤝', 'Konsultasi Penukaran', 'Tanya kebutuhan penukaran Anda: jumlah, jenis mata uang, dan waktu terbaik.',
                'Tim kami siap membantu menjelaskan prosedur, dokumen yang diperlukan, dan memberi informasi terkait penukaran mata uang, gratis.'],
        ];
        foreach ($services as $i => [$icon, $title, $summary, $desc]) {
            Service::updateOrCreate(['title' => $title], [
                'icon' => $icon, 'summary' => $summary, 'description' => $desc,
                'sort_order' => $i + 1, 'is_active' => true,
            ]);
        }

        Setting::setMany([
            'company_name'   => 'PT. LUMBUNG PUTRA MANDIRI',
            'tagline'        => 'Money Changer Profesional, Aman, dan Terpercaya',
            'hero_title'     => 'Tukar Valuta Asing dengan Aman dan Kurs Kompetitif',
            'hero_subtitle'  => 'PT. LUMBUNG PUTRA MANDIRI melayani penukaran mata uang asing ke Rupiah maupun sebaliknya untuk masyarakat, wisatawan, dan pelaku usaha.',
            'about_short'    => 'PT. LUMBUNG PUTRA MANDIRI merupakan perusahaan yang bergerak di bidang jasa pertukaran mata uang asing atau money changer. Kami menyediakan layanan penukaran mata uang asing ke Rupiah maupun sebaliknya untuk memenuhi kebutuhan masyarakat, wisatawan, serta pelanggan yang membutuhkan transaksi pertukaran mata uang.',
            'about_long'     => "PT. LUMBUNG PUTRA MANDIRI merupakan perusahaan yang bergerak di bidang jasa pertukaran mata uang asing atau money changer. Perusahaan ini menyediakan layanan penukaran mata uang asing ke Rupiah maupun sebaliknya untuk memenuhi kebutuhan masyarakat, wisatawan, serta pelanggan yang membutuhkan transaksi pertukaran mata uang.\n\nDalam menjalankan usahanya, perusahaan berupaya memberikan pelayanan yang profesional, aman, dan terpercaya, serta memberikan kemudahan bagi pelanggan dalam memperoleh informasi mengenai layanan dan nilai tukar mata uang.",
            'vision'         => 'Menjadi money changer pilihan masyarakat yang profesional, aman, dan terpercaya.',
            'mission'        => "Memberikan layanan penukaran mata uang yang cepat dan akurat.\nMenyediakan informasi kurs yang transparan dan mudah diakses.\nMenjaga keamanan dan kenyamanan setiap transaksi pelanggan.\nMemberikan konsultasi yang jujur sesuai kebutuhan pelanggan.",
            'address'        => "Jl. Contoh Alamat No. 123\nKota Contoh, Provinsi Contoh 12345",
            'phone'          => '(021) 0000-0000',
            'whatsapp'       => '6280000000000',
            'email'          => 'info@lumbungputramandiri.com',
            'hours'          => "Senin – Jumat: 08.00 – 17.00 WIB\nSabtu: 08.00 – 14.00 WIB\nMinggu & hari libur: Tutup",
            'maps_embed_url' => 'https://www.google.com/maps?q=Monas+Jakarta&output=embed',
            'rate_note'      => 'Kurs dapat berubah sewaktu-waktu tanpa pemberitahuan. Kurs final adalah kurs pada saat transaksi di kantor kami. Uang kertas harus dalam kondisi baik.',
        ]);
    }
}
