<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Kuis;
use App\Models\PertanyaanKuis;

class KuisSeeder extends Seeder
{
    public function run(): void
    {
        $daftarKuis = [
            [
                'jenis_kuis' => 'stres-akademik',
                'judul' => 'Kuis Stres Akademik',
                'kategori' => 'Akademik',
                'deskripsi' => 'Kenali tekanan yang kamu alami selama menjalani aktivitas perkuliahan.',
                'durasi' => '5-7 menit',
                'icon' => 'bi-journal-bookmark',
                'warna' => 'teal',
                'aktif' => true,
                'pertanyaan' => [
                    'Seberapa sering Anda merasa kesal karena hal-hal yang terjadi di luar dugaan?',
                    'Seberapa sering Anda merasa tidak mampu mengendalikan hal penting dalam kehidupan kuliah?',
                    'Seberapa sering Anda merasa sulit berkonsentrasi karena tekanan?',
                    'Seberapa sering Anda sulit tidur atau sering terbangun karena memikirkan kuliah?',
                    'Seberapa sering Anda merasa kewalahan karena beban akademik yang menumpuk?',
                    'Seberapa sering Anda merasa gelisah akibat tugas dan tenggat waktu?',
                    'Seberapa sering Anda merasa lelah secara fisik maupun mental tanpa sebab jelas?',
                    'Seberapa sering Anda merasa cemas menghadapi ujian atau presentasi?',
                    'Seberapa sering Anda menarik diri dari teman atau kegiatan karena merasa tertekan?',
                    'Seberapa sering Anda merasa mudah marah atau sensitif saat menghadapi masalah kuliah?',
                ],
            ],

            [
                'jenis_kuis' => 'kesehatan-emosional',
                'judul' => 'Kuis Kesehatan Emosional',
                'kategori' => 'Emosional',
                'deskripsi' => 'Kenali kondisi perasaan, kecemasan, dan kemampuan mengelola emosi.',
                'durasi' => '5-7 menit',
                'icon' => 'bi-heart-pulse',
                'warna' => 'purple',
                'aktif' => true,
                'pertanyaan' => [
                    'Seberapa sering Anda merasa khawatir terhadap berbagai hal yang sedang terjadi?',
                    'Seberapa sering Anda merasa sulit menenangkan pikiran ketika menghadapi masalah?',
                    'Seberapa sering suasana hati Anda berubah ketika menghadapi tekanan?',
                    'Seberapa sering Anda merasa kehilangan semangat untuk melakukan aktivitas sehari-hari?',
                    'Seberapa sering Anda merasa kesulitan mengendalikan emosi ketika menghadapi masalah?',
                    'Seberapa sering Anda merasa gelisah meskipun tidak mengetahui penyebabnya?',
                    'Seberapa sering Anda merasa kurang percaya diri ketika menghadapi suatu keadaan?',
                    'Seberapa sering Anda merasa kesulitan menceritakan masalah kepada orang lain?',
                    'Seberapa sering Anda merasa sulit menikmati aktivitas yang biasanya disukai?',
                    'Seberapa sering Anda merasa membutuhkan dukungan dari orang lain ketika menghadapi masalah?',
                ],
            ],

            [
                'jenis_kuis' => 'pola-tidur',
                'judul' => 'Kuis Pola Tidur & Kelelahan',
                'kategori' => 'Pola Hidup',
                'deskripsi' => 'Evaluasi kebiasaan tidur, istirahat, dan tingkat kelelahan sehari-hari.',
                'durasi' => '5-7 menit',
                'icon' => 'bi-moon-stars',
                'warna' => 'blue',
                'aktif' => true,
                'pertanyaan' => [
                    'Seberapa sering Anda mengalami kesulitan untuk mulai tidur pada malam hari?',
                    'Seberapa sering Anda terbangun di tengah malam dan sulit tidur kembali?',
                    'Seberapa sering Anda merasa tidak cukup tidur ketika bangun pagi?',
                    'Seberapa sering Anda merasa mengantuk ketika mengikuti perkuliahan?',
                    'Seberapa sering jadwal tidur Anda berubah-ubah setiap hari?',
                    'Seberapa sering Anda tidur larut malam karena mengerjakan tugas kuliah?',
                    'Seberapa sering Anda merasa lelah meskipun sudah beristirahat?',
                    'Seberapa sering Anda mengalami kesulitan berkonsentrasi karena mengantuk?',
                    'Seberapa sering Anda menggunakan ponsel menjelang waktu tidur?',
                    'Seberapa sering aktivitas kuliah membuat waktu istirahat Anda berkurang?',
                ],
            ],
        ];

        foreach ($daftarKuis as $data) {

            $daftarPertanyaan = $data['pertanyaan'];

            unset($data['pertanyaan']);

            // Membuat kuis jika belum tersedia.
            $kuis = Kuis::firstOrCreate(
                [
                    'jenis_kuis' => $data['jenis_kuis'],
                ],
                $data
            );

            // Memasukkan pertanyaan berdasarkan urutan.
            foreach ($daftarPertanyaan as $index => $teks) {

                PertanyaanKuis::firstOrCreate(
                    [
                        'kuis_id' => $kuis->id,
                        'urutan' => $index + 1,
                    ],
                    [
                        'pertanyaan' => $teks,
                    ]
                );
            }
        }
    }
}
