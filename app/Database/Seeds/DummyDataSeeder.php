<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class DummyDataSeeder extends Seeder
{
    public function run()
    {
        $now = date('Y-m-d H:i:s');

        // ── Tulisan (Articles) ──
        $tulisan = [
            [
                'user_id'      => 1,
                'category_id'  => 1,
                'title'        => 'Urgensi Memahami Thaharah dalam Ibadah Harian',
                'slug'         => 'urgensi-memahami-thaharah-dalam-ibadah-harian',
                'excerpt'      => 'Penjelasan mendalam mengenai tata cara bersuci yang sering terabaikan namun krusial bagi keabsahan shalat. Artikel ini merujuk pada kitab-kitab klasik dengan bahasa yang kontemporer.',
                'content'      => '<p>Dalam syariat Islam, kedudukan thaharah (bersuci) menempati posisi yang sangat sentral. Ia bukan hanya prasyarat sahnya shalat, namun merupakan cerminan dari kebersihan batin seorang Muslim.</p><h2>Dimensi Fiqih Thaharah</h2><p>Secara teknis, thaharah mencakup pembersihan diri dari hadats besar dan kecil, serta penghilangan najis yang menempel pada badan, pakaian, maupun tempat ibadah.</p><blockquote>Barangsiapa yang berwudhu dengan sebaik-baik wudhu, maka keluarlah dosa-dosanya dari bawah kuku-kukunya. — HR. Muslim</blockquote><p>Rasulullah SAW bersabda, "Kesucian itu adalah setengah dari iman." Hadits ini menegaskan bahwa integritas keimanan seseorang tidaklah sempurna tanpa perhatian yang mendalam terhadap aspek kesucian.</p>',
                'content_type' => 'artikel',
                'status'       => 'published',
                'published_at' => '2026-03-12 08:00:00',
                'views_count'  => 234,
                'created_at'   => '2026-03-10 10:00:00',
                'updated_at'   => $now,
            ],
            [
                'user_id'      => 2,
                'category_id'  => 3,
                'title'        => 'Memahami Maqasid Syariah dalam Kehidupan Modern',
                'slug'         => 'memahami-maqasid-syariah-dalam-kehidupan-modern',
                'excerpt'      => 'Pentingnya mengontekstualisasikan nilai-nilai syariah di tengah gempuran teknologi dan perubahan sosial budaya masyarakat kontemporer.',
                'content'      => '<p>Maqasid Syariah atau tujuan-tujuan syariah merupakan fondasi penting dalam memahami hukum Islam secara komprehensif. Para ulama telah merumuskan lima tujuan utama syariah yang dikenal dengan al-kulliyyat al-khams.</p><h2>Lima Tujuan Utama Syariah</h2><p>Kelima tujuan tersebut adalah: menjaga agama (hifzh ad-din), menjaga jiwa (hifzh an-nafs), menjaga akal (hifzh al-aql), menjaga keturunan (hifzh an-nasl), dan menjaga harta (hifzh al-mal).</p>',
                'content_type' => 'artikel',
                'status'       => 'published',
                'published_at' => '2026-03-08 10:00:00',
                'views_count'  => 189,
                'created_at'   => '2026-03-05 14:00:00',
                'updated_at'   => $now,
            ],
            [
                'user_id'      => 1,
                'category_id'  => 3,
                'title'        => 'Sejarah Perkembangan Masjid di Nusantara',
                'slug'         => 'sejarah-perkembangan-masjid-di-nusantara',
                'excerpt'      => 'Menelusuri jejak arsitektur dan peran sosial masjid dari masa Kesultanan hingga era kemerdekaan Indonesia.',
                'content'      => '<p>Masjid di Nusantara memiliki sejarah panjang yang erat kaitannya dengan proses penyebaran Islam di wilayah ini. Dari Masjid Agung Demak hingga Masjid Istiqlal, setiap bangunan menyimpan kisah peradaban.</p><h2>Arsitektur Masjid Nusantara</h2><p>Arsitektur masjid di Nusantara memiliki keunikan tersendiri yang memadukan unsur lokal dengan gaya arsitektur Islam dari Timur Tengah dan Asia Selatan.</p>',
                'content_type' => 'artikel',
                'status'       => 'published',
                'published_at' => '2026-03-05 08:00:00',
                'views_count'  => 312,
                'created_at'   => '2026-03-01 09:00:00',
                'updated_at'   => $now,
            ],
            [
                'user_id'      => 2,
                'category_id'  => 5,
                'title'        => 'Adab Menuntut Ilmu dalam Tradisi Islam Klasik',
                'slug'         => 'adab-menuntut-ilmu-dalam-tradisi-islam-klasik',
                'excerpt'      => 'Mengambil hikmah dari para ulama terdahulu tentang bagaimana menyucikan niat dan menghormati guru dalam proses belajar.',
                'content'      => '<p>Dalam tradisi Islam klasik, adab menuntut ilmu mendapat perhatian sangat besar dari para ulama. Imam Malik bin Anas misalnya, menekankan pentingnya niat yang ikhlas dalam menuntut ilmu.</p><h2>Panduan Imam Al-Ghazali</h2><p>Dalam kitab Ihya Ulumiddin, Imam Al-Ghazali menyebutkan beberapa adab yang harus dijaga oleh seorang penuntut ilmu, di antaranya adalah menyucikan hati dari akhlak tercela.</p>',
                'content_type' => 'artikel',
                'status'       => 'published',
                'published_at' => '2026-02-28 08:00:00',
                'views_count'  => 156,
                'created_at'   => '2026-02-25 11:00:00',
                'updated_at'   => $now,
            ],
            [
                'user_id'      => 2,
                'category_id'  => 2,
                'title'        => 'Keagungan Tafsir Klasik di Era Digital',
                'slug'         => 'keagungan-tafsir-klasik-di-era-digital',
                'excerpt'      => 'Bagaimana tafsir-tafsir klasik karya ulama besar tetap relevan dan dapat diakses di era teknologi informasi.',
                'content'      => '<p>Di era digital saat ini, khazanah tafsir klasik semakin mudah diakses oleh umat Islam di seluruh dunia. Karya-karya monumental seperti Tafsir Ibnu Katsir, Tafsir Al-Qurthubi, dan Tafsir Jalalain kini tersedia dalam format digital.</p>',
                'content_type' => 'artikel',
                'status'       => 'published',
                'published_at' => '2026-02-20 10:00:00',
                'views_count'  => 98,
                'created_at'   => '2026-02-18 15:00:00',
                'updated_at'   => $now,
            ],
            [
                'user_id'      => 2,
                'category_id'  => 4,
                'title'        => 'Fondasi Aqidah Ahlus Sunnah wal Jamaah',
                'slug'         => 'fondasi-aqidah-ahlus-sunnah-wal-jamaah',
                'excerpt'      => 'Mengenal prinsip-prinsip dasar aqidah yang dianut oleh mayoritas umat Islam dan pentingnya menjaga kemurniannya.',
                'content'      => '<p>Aqidah Ahlus Sunnah wal Jamaah merupakan pondasi keimanan yang dipegang teguh oleh mayoritas umat Islam. Aqidah ini bersumber dari Al-Quran dan Sunnah Nabi Muhammad SAW.</p>',
                'content_type' => 'artikel',
                'status'       => 'pending',
                'views_count'  => 0,
                'created_at'   => '2026-03-25 09:00:00',
                'updated_at'   => $now,
            ],
            [
                'user_id'      => 2,
                'category_id'  => 1,
                'title'        => 'Panduan Praktis Shalat Tahajud',
                'slug'         => 'panduan-praktis-shalat-tahajud',
                'excerpt'      => 'Tata cara dan keutamaan melaksanakan shalat tahajud berdasarkan dalil-dalil shahih dari Al-Quran dan Hadits.',
                'content'      => '<p>Shalat tahajud merupakan ibadah sunnah muakkadah yang sangat dianjurkan dalam Islam. Waktu pelaksanaannya adalah sepertiga malam terakhir.</p>',
                'content_type' => 'artikel',
                'status'       => 'pending',
                'views_count'  => 0,
                'created_at'   => '2026-03-26 14:00:00',
                'updated_at'   => $now,
            ],
            [
                'user_id'      => 2,
                'category_id'  => 5,
                'title'        => 'Adab Bertetangga dalam Perspektif Islam',
                'slug'         => 'adab-bertetangga-dalam-perspektif-islam',
                'excerpt'      => 'Islam sangat memperhatikan hubungan bertetangga sebagai bagian penting dari kehidupan bermasyarakat.',
                'content'      => '<p>Rasulullah SAW bersabda bahwa Jibril senantiasa mewasiatkan tentang tetangga hingga beliau mengira tetangga akan mendapat warisan.</p>',
                'content_type' => 'artikel',
                'status'       => 'draft',
                'views_count'  => 0,
                'created_at'   => '2026-03-27 08:00:00',
                'updated_at'   => $now,
            ],
        ];

        foreach ($tulisan as $t) {
            $this->db->table('tulisan')->insert($t);
        }

        // ── Books ──
        $books = [
            ['category_id' => 1, 'title' => 'Fiqh Ibadah Praktis', 'author' => 'Syaikh Dr. Shalih al-Fauzan', 'publisher' => 'Dar al-Imam Ahmad', 'year' => 2018, 'isbn' => '978-602-7578-12-3', 'description' => 'Panduan komprehensif mengenai fiqih ibadah sehari-hari berdasarkan dalil-dalil shahih.', 'shelf_location' => 'Rak A-01', 'status' => 'tersedia', 'created_at' => $now, 'updated_at' => $now],
            ['category_id' => 4, 'title' => 'Pilar Cahaya Iman', 'author' => 'Ust. Bachtiar Nasir', 'publisher' => 'Pustaka Imam Syafii', 'year' => 2020, 'isbn' => '978-602-7578-15-4', 'description' => 'Pembahasan mendalam tentang rukun iman dan aplikasinya dalam kehidupan.', 'shelf_location' => 'Rak B-03', 'status' => 'dipinjam', 'created_at' => $now, 'updated_at' => $now],
            ['category_id' => 2, 'title' => 'Tafsir Jalalain (Jilid 1)', 'author' => 'Imam Jalaluddin as-Suyuthi', 'publisher' => 'Dar al-Kutub al-Ilmiyah', 'year' => 2015, 'isbn' => '978-960-7578-09-1', 'description' => 'Tafsir ringkas namun padat yang menjadi rujukan ulama selama berabad-abad.', 'shelf_location' => 'Rak C-01', 'status' => 'tersedia', 'created_at' => $now, 'updated_at' => $now],
            ['category_id' => 5, 'title' => 'Adab al-Mufrad', 'author' => 'Imam al-Bukhari', 'publisher' => 'Dar al-Siddiq', 'year' => 2016, 'isbn' => '978-960-7578-11-4', 'description' => 'Kumpulan hadits tentang adab dan akhlak mulia dalam Islam.', 'shelf_location' => 'Rak A-05', 'status' => 'tersedia', 'created_at' => $now, 'updated_at' => $now],
            ['category_id' => 3, 'title' => 'Sirah Nabawiyah: Analisis Ilmiah Manhaj Dakwah', 'author' => 'Syaikh Ramadhan al-Buthi', 'publisher' => 'Dar al-Fikr', 'year' => 2019, 'isbn' => '978-602-8976-23-7', 'description' => 'Analisis mendalam terhadap perjalanan dakwah Rasulullah SAW.', 'shelf_location' => 'Rak B-01', 'status' => 'tersedia', 'created_at' => $now, 'updated_at' => $now],
            ['category_id' => 6, 'title' => 'Riyadhus Shalihin', 'author' => 'Imam an-Nawawi', 'publisher' => 'Dar Ibn Hazm', 'year' => 2017, 'isbn' => '978-602-8645-19-2', 'description' => 'Kumpulan hadits pilihan tentang keutamaan amal dan akhlak.', 'shelf_location' => 'Rak A-02', 'status' => 'tersedia', 'created_at' => $now, 'updated_at' => $now],
            ['category_id' => 8, 'title' => 'Mukhtashar Ihya Ulumiddin', 'author' => 'Imam al-Ghazali', 'publisher' => 'Turath Publishing', 'year' => 2021, 'isbn' => '978-602-9123-45-6', 'description' => 'Ringkasan dari magnum opus Imam al-Ghazali tentang ilmu-ilmu agama.', 'shelf_location' => 'Rak C-03', 'status' => 'dipinjam', 'created_at' => $now, 'updated_at' => $now],
            ['category_id' => 1, 'title' => 'Fathul Bari (Jilid 1-3)', 'author' => 'Ibnu Hajar al-Asqalani', 'publisher' => 'Maktabah Salafiyah', 'year' => 2014, 'isbn' => '978-960-5432-11-8', 'description' => 'Syarah Shahih Bukhari yang menjadi rujukan utama para ahli hadits.', 'shelf_location' => 'Rak D-01', 'status' => 'tersedia', 'created_at' => $now, 'updated_at' => $now],
            ['category_id' => 7, 'title' => 'Peradaban Islam di Nusantara', 'author' => 'Prof. Azyumardi Azra', 'publisher' => 'Mizan Pustaka', 'year' => 2022, 'isbn' => '978-602-441-789-0', 'description' => 'Sejarah perkembangan Islam dan peradabannya di kepulauan Nusantara.', 'shelf_location' => 'Rak E-02', 'status' => 'tersedia', 'created_at' => $now, 'updated_at' => $now],
            ['category_id' => 4, 'title' => 'Kitab Tauhid', 'author' => 'Muhammad bin Abdul Wahhab', 'publisher' => 'Dar al-Salam', 'year' => 2016, 'isbn' => '978-960-5432-22-4', 'description' => 'Kitab fundamental tentang tauhid dan peringatan terhadap syirik.', 'shelf_location' => 'Rak B-02', 'status' => 'hilang_rusak', 'created_at' => $now, 'updated_at' => $now],
        ];

        foreach ($books as $b) {
            $this->db->table('books')->insert($b);
        }

        // ── Gallery Images ──
        $images = [
            ['title' => 'Simposium Internasional Peradaban Islam', 'description' => 'Dokumentasi kegiatan simposium tahunan', 'file_path' => 'https://images.unsplash.com/photo-1585036156171-384164a8c312?w=800', 'category' => 'kegiatan', 'uploaded_by' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['title' => 'Kaligrafi Al-Quran Kontemporer', 'description' => 'Karya kaligrafi surat Al-Fatihah', 'file_path' => 'https://images.unsplash.com/photo-1609599006353-e629aaabfeae?w=800', 'category' => 'infografis', 'uploaded_by' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['title' => 'Poster Kajian Ramadhan 1447H', 'description' => 'Poster kegiatan kajian selama Ramadhan', 'file_path' => 'https://images.unsplash.com/photo-1542816417-0983c9c39e88?w=800', 'category' => 'poster', 'uploaded_by' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['title' => 'Wisuda Tahfidz Quran 2026', 'description' => 'Momen bahagia wisuda penghafal Al-Quran', 'file_path' => 'https://images.unsplash.com/photo-1591456983933-0c4490506e6b?w=800', 'category' => 'kegiatan', 'uploaded_by' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['title' => 'Interior Masjid Jami Nailul Maram', 'description' => 'Suasana interior masjid saat shalat Jumat', 'file_path' => 'https://images.unsplash.com/photo-1519817650390-64a93db51149?w=800', 'category' => 'kegiatan', 'uploaded_by' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['title' => 'Infografis Rukun Islam', 'description' => 'Infografis edukatif tentang lima rukun Islam', 'file_path' => 'https://images.unsplash.com/photo-1584286595398-a59511e0649f?w=800', 'category' => 'infografis', 'uploaded_by' => 1, 'created_at' => $now, 'updated_at' => $now],
        ];

        foreach ($images as $img) {
            $this->db->table('gallery_images')->insert($img);
        }

        // ── Gallery Videos ──
        $videos = [
            ['title' => 'Indahnya Akhlak Rasulullah', 'description' => 'Kajian rutin tentang sifat-sifat mulia Nabi Muhammad SAW', 'video_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ', 'thumbnail' => 'https://images.unsplash.com/photo-1564769625905-50e93615e769?w=400', 'duration' => '45:30', 'uploaded_by' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['title' => 'Khutbah Idul Fitri 1447H', 'description' => 'Dokumentasi khutbah Idul Fitri di Masjid Nailul Maram', 'video_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ', 'thumbnail' => 'https://images.unsplash.com/photo-1542816417-0983c9c39e88?w=400', 'duration' => '32:15', 'uploaded_by' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['title' => 'Wisuda Tahfidz Quran 2026', 'description' => 'Rekaman acara wisuda tahfidz tahunan', 'video_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ', 'thumbnail' => 'https://images.unsplash.com/photo-1591456983933-0c4490506e6b?w=400', 'duration' => '1:15:00', 'uploaded_by' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['title' => 'Geometri Suci dalam Arsitektur Masjid', 'description' => 'Dokumentasi sejarah arsitektur masjid-masjid bersejarah', 'video_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ', 'thumbnail' => 'https://images.unsplash.com/photo-1519817650390-64a93db51149?w=400', 'duration' => '28:45', 'uploaded_by' => 1, 'created_at' => $now, 'updated_at' => $now],
        ];

        foreach ($videos as $v) {
            $this->db->table('gallery_videos')->insert($v);
        }

        // ── Gallery Audios ──
        $audios = [
            ['title' => 'Surah Al-Mulk: Lantunan Kedamaian', 'description' => 'Murottal Surah Al-Mulk dengan bacaan yang merdu', 'narrator' => 'Syeikh Abdullah Al-Mathroud', 'file_path' => 'uploads/gallery/audios/sample.mp3', 'duration' => '07:12', 'category' => 'murottal', 'uploaded_by' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['title' => 'Kajian Kitab Riyadhus Shalihin Bab 1', 'description' => 'Pembahasan hadits-hadits pilihan tentang niat', 'narrator' => 'Ust. Abdul Somad', 'file_path' => 'uploads/gallery/audios/sample.mp3', 'duration' => '52:30', 'category' => 'kajian', 'uploaded_by' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['title' => 'Surah Ar-Rahman Full', 'description' => 'Murottal lengkap Surah Ar-Rahman', 'narrator' => 'Syeikh Mishary Rashid Alafasy', 'file_path' => 'uploads/gallery/audios/sample.mp3', 'duration' => '12:45', 'category' => 'murottal', 'uploaded_by' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['title' => 'Keutamaan Bulan Ramadhan', 'description' => 'Kajian spesial menyambut bulan suci Ramadhan', 'narrator' => 'Ust. Khalid Basalamah', 'file_path' => 'uploads/gallery/audios/sample.mp3', 'duration' => '1:05:00', 'category' => 'kajian', 'uploaded_by' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['title' => 'Podcast: Islam dan Sains Modern', 'description' => 'Diskusi menarik tentang hubungan Islam dan perkembangan sains', 'narrator' => 'Dr. Zakir Naik', 'file_path' => 'uploads/gallery/audios/sample.mp3', 'duration' => '38:00', 'category' => 'podcast', 'uploaded_by' => 1, 'created_at' => $now, 'updated_at' => $now],
        ];

        foreach ($audios as $a) {
            $this->db->table('gallery_audios')->insert($a);
        }

        // ── Activity Log ──
        $logs = [
            ['user_id' => 1, 'action' => 'Menyetujui tulisan: "Urgensi Memahami Thaharah"', 'target_type' => 'tulisan', 'target_id' => 1, 'created_at' => '2026-03-12 08:05:00'],
            ['user_id' => 2, 'action' => 'Mengirim tulisan baru: "Fondasi Aqidah Ahlus Sunnah"', 'target_type' => 'tulisan', 'target_id' => 6, 'created_at' => '2026-03-25 09:05:00'],
            ['user_id' => 1, 'action' => 'Menambahkan buku: "Fiqh Ibadah Praktis"', 'target_type' => 'book', 'target_id' => 1, 'created_at' => '2026-03-20 14:00:00'],
            ['user_id' => 2, 'action' => 'Mengirim tulisan baru: "Panduan Praktis Shalat Tahajud"', 'target_type' => 'tulisan', 'target_id' => 7, 'created_at' => '2026-03-26 14:05:00'],
            ['user_id' => 1, 'action' => 'Mengupload audio: "Surah Al-Mulk"', 'target_type' => 'audio', 'target_id' => 1, 'created_at' => '2026-03-22 11:00:00'],
        ];

        foreach ($logs as $l) {
            $this->db->table('activity_log')->insert($l);
        }
    }
}
