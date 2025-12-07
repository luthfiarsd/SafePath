<?php

namespace Database\Seeders;

use App\Models\CrimeReport;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CrimeReportSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = User::where('role', 'user')->get();

        $reports = [
            [
                'title' => 'Pencurian Sepeda Motor di Jl. Sudirman',
                'description' => 'Sepeda motor Honda Beat warna merah dicuri saat parkir di depan minimarket. Kejadian terjadi sekitar pukul 14:00 WIB.',
                'location' => 'Jl. Sudirman No. 123, Jakarta Pusat',
                'category' => 'theft',
                'status' => 'pending',
                'user_id' => $users->first()?->id,
                'latitude' => -6.175392,
                'longitude' => 106.827153,
                'is_anonymous' => false,
            ],
            [
                'title' => 'Penyerangan di Stasiun Kereta',
                'description' => 'Terjadi penyerangan terhadap penumpang kereta oleh sekelompok pemuda. Korban mengalami luka ringan.',
                'location' => 'Stasiun Gambir, Jakarta Pusat',
                'category' => 'assault',
                'status' => 'under_investigation',
                'user_id' => $users->first()?->id,
                'latitude' => -6.166474,
                'longitude' => 106.831238,
                'is_anonymous' => false,
            ],
            [
                'title' => 'Vandalisme Fasilitas Umum',
                'description' => 'Halte bus dirusak dengan coret-coretan dan kaca pecah. Kerusakan cukup parah dan mengganggu pengguna transportasi umum.',
                'location' => 'Halte TransJakarta Harmoni, Jakarta Pusat',
                'category' => 'vandalism',
                'status' => 'resolved',
                'user_id' => null,
                'latitude' => -6.168731,
                'longitude' => 106.823467,
                'is_anonymous' => true,
            ],
            [
                'title' => 'Penipuan Online',
                'description' => 'Korban menerima SMS palsu mengaku dari bank dan diminta memasukkan PIN. Kerugian sekitar Rp 5.000.000.',
                'location' => 'Jaksel, Jakarta Selatan',
                'category' => 'fraud',
                'status' => 'pending',
                'user_id' => $users->first()?->id,
                'latitude' => -6.261493,
                'longitude' => 106.810600,
                'is_anonymous' => false,
            ],
            [
                'title' => 'Peredaran Narkoba di Komplek Perumahan',
                'description' => 'Terlihat aktivitas mencurigakan peredaran zat terlarang di sekitar komplek perumahan pada malam hari.',
                'location' => 'Perumahan ABC, Bekasi',
                'category' => 'drug_related',
                'status' => 'under_investigation',
                'user_id' => null,
                'latitude' => -6.238270,
                'longitude' => 107.001152,
                'is_anonymous' => true,
            ],
        ];

        foreach ($reports as $report) {
            CrimeReport::create($report);
        }
    }
}
