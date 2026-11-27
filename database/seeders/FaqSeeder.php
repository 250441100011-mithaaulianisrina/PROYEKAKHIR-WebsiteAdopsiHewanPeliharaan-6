<?php

namespace Database\Seeders;

use App\Models\Faq;
use Illuminate\Database\Seeder;

class FaqSeeder extends Seeder
{
    public function run(): void
    {
        // 18 kategori diurutkan secara sistematis dari pembahasan paling dasar hingga paling mendalam (40 pertanyaan)
        $faqs = [
            // 1. Tentang AnimalFriends
            [
                'category' => '1. Tentang AnimalFriends',
                'sort_order' => 1,
                'question' => 'Apa itu AnimalFriends dan bagaimana cara kerjanya?',
                'answer' => 'AnimalFriends adalah platform perantara adopsi hewan peliharaan yang mempertemukan pemilik atau penyelamat hewan dengan calon adopter yang bertanggung jawab. Hewan tetap berada bersama pemilik atau shelter asal selama proses berlangsung hingga serah terima resmi disepakati. Setiap pengumuman adopsi dan permohonan adopsi diperiksa oleh Petugas agar prosesnya aman, terarah, dan dapat dipantau.',
            ],
            [
                'category' => '1. Tentang AnimalFriends',
                'sort_order' => 2,
                'question' => 'Apakah AnimalFriends menjual hewan atau merupakan pet shop?',
                'answer' => 'Tidak. AnimalFriends bukan tempat jual beli hewan dan bukan pet shop. Platform ini berfokus sepenuhnya pada proses adopsi yang bertanggung jawab agar setiap hewan yang membutuhkan rumah dapat dipertemukan dengan keluarga baru yang bersedia merawatnya.',
            ],
            [
                'category' => '1. Tentang AnimalFriends',
                'sort_order' => 3,
                'question' => 'Apakah AnimalFriends memiliki tempat penampungan atau penitipan hewan sendiri?',
                'answer' => 'Tidak. AnimalFriends berperan sebagai platform penghubung, bukan tempat penampungan fisik. Pemilik hewan tetap bertanggung jawab atas perawatan dan keselamatan hewannya sampai proses serah terima kepada adopter atau koordinasi dengan mitra selesai dilakukan.',
            ],

            // 2. Akun dan Registrasi
            [
                'category' => '2. Akun dan Registrasi',
                'sort_order' => 4,
                'question' => 'Apakah pengunjung harus login untuk melihat katalog hewan?',
                'answer' => 'Tidak. Pengunjung tanpa akun dapat bebas mengakses Beranda, menjelajahi katalog Cari Hewan, menggunakan filter pencarian, membaca detail dan galeri foto hewan, melihat daftar Mitra, membaca Artikel, serta membuka halaman FAQ.',
            ],
            [
                'category' => '2. Akun dan Registrasi',
                'sort_order' => 5,
                'question' => 'Bagaimana cara mendaftar sebagai Member di AnimalFriends?',
                'answer' => 'Klik tombol "Daftar" pada navbar di bagian atas halaman. Isi formulir pendaftaran dengan nama lengkap, alamat email aktif, dan kata sandi, lalu kirimkan formulir. Setelah berhasil mendaftar, akun Anda otomatis aktif sebagai Member dan dapat langsung digunakan.',
            ],
            [
                'category' => '2. Akun dan Registrasi',
                'sort_order' => 6,
                'question' => 'Bisakah saya memilih role Petugas atau Super Admin saat registrasi publik?',
                'answer' => 'Tidak. Setiap pendaftaran melalui halaman registrasi publik otomatis ditetapkan sebagai role Member. Akun Petugas dan Super Admin hanya dikelola dan diberikan secara internal oleh Super Admin demi menjaga keamanan dan integritas pemeriksaan platform.',
            ],

            // 3. Peran Member
            [
                'category' => '3. Peran Member',
                'sort_order' => 7,
                'question' => 'Apa saja yang dapat dilakukan oleh satu akun Member?',
                'answer' => 'Satu akun Member dapat menjalankan dua peran sekaligus secara fleksibel: (1) sebagai calon adopter yang mencari hewan, menyimpan favorit, dan mengajukan permohonan adopsi; serta (2) sebagai pemilik atau penyelamat hewan yang mempromosikan hewan melalui Pengumuman Adopsi.',
            ],
            [
                'category' => '3. Peran Member',
                'sort_order' => 8,
                'question' => 'Apakah Member bisa mengubah profil dan kata sandinya sendiri?',
                'answer' => 'Ya. Setiap pengguna—baik Member, Petugas, maupun Super Admin—memiliki akses ke halaman Profil Saya untuk memperbarui nama, foto profil, nomor telepon, alamat domisili, serta mengganti kata sandi secara mandiri.',
            ],

            // 4. Mencari dan Memilih Hewan
            [
                'category' => '4. Mencari dan Memilih Hewan',
                'sort_order' => 9,
                'question' => 'Bagaimana cara mencari hewan yang sesuai di halaman Cari Hewan?',
                'answer' => 'Buka menu "Cari Hewan" di navbar. Anda dapat mengetikkan nama hewan, ras, atau judul di kolom pencarian, lalu memfilter hasil berdasarkan Kategori Hewan, Jenis Hewan, Provinsi, Kota/Kabupaten, Jenis Kelamin, dan Tingkat Urgensi, serta mengurutkannya berdasarkan terbaru, paling mendesak, atau abjad nama.',
            ],
            [
                'category' => '4. Mencari dan Memilih Hewan',
                'sort_order' => 10,
                'question' => 'Apakah hewan yang sudah diadopsi masih muncul di katalog Cari Hewan?',
                'answer' => 'Tidak. Setelah proses serah terima adopsi dikonfirmasi selesai, status pengumuman diperbarui menjadi sudah diadopsi sehingga hewan tersebut tidak lagi tampil sebagai hewan yang tersedia di katalog Cari Hewan.',
            ],

            // 5. Detail dan Kondisi Hewan
            [
                'category' => '5. Detail dan Kondisi Hewan',
                'sort_order' => 11,
                'question' => 'Informasi apa saja yang ditampilkan pada halaman detail hewan?',
                'answer' => 'Halaman detail hewan menampilkan galeri foto interaktif, nama, kategori, jenis, ras, usia, jenis kelamin, lokasi, kondisi kesehatan, status vaksinasi, status sterilisasi, kebutuhan khusus, cerita hewan, alasan pengajuan adopsi, persyaratan dari pemilik, tingkat urgensi, serta identitas pengunggah.',
            ],
            [
                'category' => '5. Detail dan Kondisi Hewan',
                'sort_order' => 12,
                'question' => 'Apakah foto hewan di halaman detail bisa dilihat lebih dari satu?',
                'answer' => 'Ya. Karena setiap pengumuman dilengkapi beberapa foto, halaman detail menyediakan galeri foto berbentuk slider dengan tombol geser kiri/kanan dan thumbnail di bawah gambar utama agar Anda dapat melihat setiap sudut hewan dengan jelas.',
            ],

            // 6. Favorit atau Simpan Hewan
            [
                'category' => '6. Favorit atau Simpan Hewan',
                'sort_order' => 13,
                'question' => 'Bagaimana cara menyimpan hewan ke daftar favorit?',
                'answer' => 'Anda dapat menekan ikon hati pada kartu hewan di halaman Cari Hewan atau tombol "Simpan ke Favorit" di halaman detail hewan. Jika belum login, Anda akan diarahkan masuk ke akun Member terlebih dahulu agar hewan tersimpan ke daftar favorit pribadi Anda.',
            ],
            [
                'category' => '6. Favorit atau Simpan Hewan',
                'sort_order' => 14,
                'question' => 'Bagaimana cara menghapus hewan dari daftar favorit saya?',
                'answer' => 'Anda cukup menekan kembali ikon hati pada kartu atau halaman detail hewan tersebut, atau mengelolanya langsung melalui menu Hewan Favorit di dashboard Member.',
            ],

            // 7. Persyaratan Calon Adopter
            [
                'category' => '7. Persyaratan Calon Adopter',
                'sort_order' => 15,
                'question' => 'Apa saja informasi yang diminta pada formulir kelayakan calon adopter?',
                'answer' => 'Formulir kelayakan mencakup identitas diri dan kontak aktif, usia, alamat domisili, kondisi dan status tempat tinggal, izin dari pemilik rumah atau keluarga, pengalaman memelihara hewan, kesiapan biaya perawatan dasar, komitmen merawat, serta pertanyaan khusus sesuai jenis hewan yang ingin diadopsi.',
            ],
            [
                'category' => '7. Persyaratan Calon Adopter',
                'sort_order' => 16,
                'question' => 'Apakah semua jenis hewan memiliki pertanyaan persyaratan yang sama?',
                'answer' => 'Data inti calon adopter bersifat konsisten untuk semua pengajuan, namun terdapat pertanyaan tambahan atau penekanan perawatan yang disesuaikan dengan jenis hewannya—misalnya ruang gerak untuk anjing, keamanan lingkungan rumah untuk kucing, atau pemahaman kandang dan pakan untuk kelinci.',
            ],

            // 8. Pengajuan Adopsi
            [
                'category' => '8. Pengajuan Adopsi',
                'sort_order' => 17,
                'question' => 'Apakah saya bisa mengajukan adopsi tanpa login terlebih dahulu?',
                'answer' => 'Tidak. Pengunjung harus memiliki akun Member dan login terlebih dahulu untuk mengajukan adopsi. Jika Anda menekan tombol "Ajukan Adopsi" saat belum login, sistem akan mengarahkan Anda ke halaman login/registrasi dan otomatis membawa Anda kembali ke formulir pengajuan hewan yang sebelumnya Anda pilih setelah berhasil masuk.',
            ],
            [
                'category' => '8. Pengajuan Adopsi',
                'sort_order' => 18,
                'question' => 'Bagaimana langkah-langkah mengajukan permohonan adopsi?',
                'answer' => 'Buka halaman detail hewan yang ingin diadopsi, baca seluruh informasi kondisi dan persyaratannya, lalu klik tombol "Ajukan Adopsi" atau "Tertarik Mengadopsi". Isi formulir kelayakan calon adopter secara lengkap, unggah dokumen pendukung jika diminta, lalu kirimkan pengajuan Anda.',
            ],
            [
                'category' => '8. Pengajuan Adopsi',
                'sort_order' => 19,
                'question' => 'Bisakah saya membatalkan pengajuan adopsi yang sudah dikirim?',
                'answer' => 'Ya, Anda dapat membatalkan pengajuan adopsi milik sendiri melalui menu Pengajuan Saya selama pengajuan masih dalam tahap pemeriksaan dan belum memasuki proses serah terima akhir.',
            ],

            // 9. Proses Pemeriksaan Calon Adopter
            [
                'category' => '9. Proses Pemeriksaan Calon Adopter',
                'sort_order' => 20,
                'question' => 'Apa yang terjadi setelah saya mengirimkan pengajuan adopsi?',
                'answer' => 'Pengajuan Anda akan masuk ke daftar antrean pemeriksaan Petugas. Petugas meninjau jawaban formulir kelayakan dan dokumen pendukung Anda, dan bila perlu dapat menghubungi Anda melalui Chat Internal untuk klarifikasi sebelum menentukan apakah pengajuan disetujui, perlu perbaikan, atau ditolak.',
            ],
            [
                'category' => '9. Proses Pemeriksaan Calon Adopter',
                'sort_order' => 21,
                'question' => 'Apakah pengajuan yang disetujui berarti hewan langsung menjadi milik saya?',
                'answer' => 'Belum. Persetujuan pengajuan berarti Anda dinilai layak untuk melanjutkan ke tahap koordinasi penyerahan hewan bersama pemilik hewan dan Petugas. Status adopsi baru dinyatakan selesai setelah hewan benar-benar diserahkan dan dikonfirmasi.',
            ],

            // 10. Penyerahan Hewan
            [
                'category' => '10. Penyerahan Hewan',
                'sort_order' => 22,
                'question' => 'Bagaimana proses koordinasi penyerahan hewan dilakukan?',
                'answer' => 'Setelah pengajuan adopsi disetujui, Petugas memfasilitasi koordinasi antara pemilik hewan dan calon adopter mengenai waktu serta tempat penyerahan hewan. Komunikasi terdokumentasi dapat dilakukan melalui fitur Chat Internal di dalam website.',
            ],
            [
                'category' => '10. Penyerahan Hewan',
                'sort_order' => 23,
                'question' => 'Bisakah dua calon adopter mengadopsi hewan yang sama secara bersamaan?',
                'answer' => 'Tidak. Sistem menjaga agar satu hewan tidak diselesaikan oleh dua adopter sekaligus. Ketika satu proses penyerahan diselesaikan, pengajuan lain untuk hewan yang sama otomatis ditutup dengan keterangan yang jelas.',
            ],

            // 11. Konfirmasi Penyelesaian Adopsi
            [
                'category' => '11. Konfirmasi Penyelesaian Adopsi',
                'sort_order' => 24,
                'question' => 'Kapan proses adopsi dinyatakan resmi selesai?',
                'answer' => 'Proses adopsi dinyatakan selesai setelah hewan benar-benar diserahkan, pemilik dan adopter melakukan konfirmasi serah terima pada halaman Serah Terima di sistem, dan status pengumuman diperbarui menjadi sudah diadopsi.',
            ],
            [
                'category' => '11. Konfirmasi Penyelesaian Adopsi',
                'sort_order' => 25,
                'question' => 'Di mana saya dapat melihat riwayat pengajuan dan adopsi yang sudah selesai?',
                'answer' => 'Member dapat memantau seluruh status dan riwayat pengajuan adopsi miliknya melalui menu Pengajuan Saya dan halaman Serah Terima di dashboard Member setelah login.',
            ],

            // 12. Promosikan Hewan
            [
                'category' => '12. Promosikan Hewan',
                'sort_order' => 26,
                'question' => 'Bagaimana cara mempromosikan hewan peliharaan untuk diadopsi?',
                'answer' => 'Masuk ke akun Member Anda lalu klik tombol "Promosikan Hewan" di navbar atau melalui menu Pengumuman Saya di dashboard. Lengkapi identitas hewan, kategori dan jenis hewan, kondisi kesehatan, status vaksinasi, lokasi, alasan adopsi, persyaratan adopter, tingkat urgensi, serta unggah 3 sampai 6 foto hewan sebelum mengirimkannya.',
            ],
            [
                'category' => '12. Promosikan Hewan',
                'sort_order' => 27,
                'question' => 'Bagaimana jika jenis hewan yang ingin saya promosikan belum ada di daftar?',
                'answer' => 'Jika jenis hewan belum tersedia di pilihan dropdown, Anda dapat memilih opsi "Lainnya" dan menuliskan nama jenis hewan yang diusulkan. Usulan jenis baru tersebut akan masuk ke antrean pemeriksaan Petugas terlebih dahulu untuk memastikan jenis hewan tersebut aman dan sesuai dengan kebijakan platform sebelum dapat dipublikasikan.',
            ],

            // 13. Persyaratan Pengumuman Adopsi
            [
                'category' => '13. Persyaratan Pengumuman Adopsi',
                'sort_order' => 28,
                'question' => 'Berapa jumlah foto yang wajib diunggah saat mempromosikan hewan?',
                'answer' => 'Setiap pengumuman hewan wajib menyertakan minimal 3 foto dan maksimal 6 foto dengan format gambar yang diizinkan (JPG, JPEG, PNG, atau WebP) serta menentukan satu foto utama. Hal ini bertujuan agar calon adopter dapat melihat kondisi hewan secara jelas dan jujur.',
            ],
            [
                'category' => '13. Persyaratan Pengumuman Adopsi',
                'sort_order' => 29,
                'question' => 'Apakah saya boleh mengunggah video atau foto hewan milik orang lain?',
                'answer' => 'Tidak. Platform saat ini hanya menerima unggahan foto, bukan video, dan foto yang diunggah harus merupakan foto asli dari hewan yang benar-benar berada dalam penguasaan atau tanggung jawab Anda. Petugas akan memverifikasi keaslian dan kesesuaian foto saat pemeriksaan.',
            ],
            [
                'category' => '13. Persyaratan Pengumuman Adopsi',
                'sort_order' => 30,
                'question' => 'Apa saja tingkat urgensi yang tersedia pada Pengumuman Adopsi?',
                'answer' => 'Saat mengajukan promosi hewan, pemilik dapat memilih tingkat urgensi sesuai kondisi sebenarnya: Normal, Mendesak, atau Sangat Mendesak. Pengumuman dengan urgensi lebih tinggi akan diprioritaskan tampilannya dan dipantau lebih intensif oleh Petugas.',
            ],

            // 14. Pemeriksaan & Publikasi Pengumuman
            [
                'category' => '14. Pemeriksaan & Publikasi Pengumuman',
                'sort_order' => 31,
                'question' => 'Mengapa pengumuman yang baru saya kirim belum muncul di halaman Cari Hewan?',
                'answer' => 'Setiap pengumuman yang dikirim Member tidak langsung tayang di katalog publik. Pengumuman akan masuk ke dashboard Petugas untuk diperiksa kelengkapan data, kejelasan foto, serta kewajaran informasinya. Pengumuman baru tampil di halaman Cari Hewan setelah berstatus disetujui dan diterbitkan.',
            ],
            [
                'category' => '14. Pemeriksaan & Publikasi Pengumuman',
                'sort_order' => 32,
                'question' => 'Apa yang harus saya lakukan jika Petugas meminta perbaikan pengumuman?',
                'answer' => 'Jika Petugas menandai pengumuman Anda sebagai perlu perbaikan, Anda akan menerima notifikasi beserta catatan alasan dari Petugas. Buka menu Pengumuman Saya, perbaiki bagian data atau foto yang diminta sesuai catatan tersebut, lalu simpan dan kirimkan kembali untuk diperiksa ulang.',
            ],
            [
                'category' => '14. Pemeriksaan & Publikasi Pengumuman',
                'sort_order' => 33,
                'question' => 'Apa yang terjadi jika pengumuman mendekati batas waktu tetapi belum ada adopter?',
                'answer' => 'Sistem akan memberikan pengingat ketika masa tayang pengumuman hampir berakhir. Hewan tidak akan diambil secara otomatis; pemilik dapat memperpanjang masa tayang pengumuman atau berkoordinasi dengan Petugas untuk mencari solusi terbaik, termasuk menjalin komunikasi dengan mitra apabila diperlukan.',
            ],

            // 15. Mitra AnimalFriends
            [
                'category' => '15. Mitra AnimalFriends',
                'sort_order' => 34,
                'question' => 'Siapa saja yang menjadi Mitra AnimalFriends?',
                'answer' => 'Mitra AnimalFriends terdiri dari shelter penampungan hewan, komunitas penyelamat satwa, organisasi pemerhati kesejahteraan hewan, serta klinik hewan pendukung. Data mitra dikelola oleh Super Admin dan ditampilkan pada halaman publik Mitra.',
            ],
            [
                'category' => '15. Mitra AnimalFriends',
                'sort_order' => 35,
                'question' => 'Apakah mitra otomatis menerima semua hewan dari kasus adopsi mendesak?',
                'answer' => 'Tidak. Saat menangani kasus mendesak, Petugas akan berkoordinasi dengan mitra dan menanyakan kesediaan serta kapasitas mereka terlebih dahulu. Jika mitra belum dapat menerima, Petugas tetap mencatat hasilnya secara transparan dan berkoordinasi dengan pemilik untuk mencari solusi lain.',
            ],

            // 16. Artikel & Informasi Edukasi
            [
                'category' => '16. Artikel & Informasi Edukasi',
                'sort_order' => 36,
                'question' => 'Apa saja yang tersedia di halaman Artikel AnimalFriends?',
                'answer' => 'Halaman Artikel memuat artikel edukasi perawatan, nutrisi, pelatihan, dan persiapan adopsi yang dikelola oleh tim AnimalFriends, sekaligus terintegrasi dengan panduan dasar dan tautan referensi eksternal pilihan mengenai kepemilikan hewan yang bertanggung jawab.',
            ],
            [
                'category' => '16. Artikel & Informasi Edukasi',
                'sort_order' => 37,
                'question' => 'Apakah saya harus login untuk membaca artikel di AnimalFriends?',
                'answer' => 'Tidak. Seluruh artikel dan panduan edukasi yang dipublikasikan dapat dibaca secara bebas oleh pengunjung tanpa perlu login.',
            ],

            // 17. Keamanan dan Penggunaan Website
            [
                'category' => '17. Keamanan dan Penggunaan Website',
                'sort_order' => 38,
                'question' => 'Bagaimana AnimalFriends menjaga keamanan data pengguna dan dokumen pengajuan?',
                'answer' => 'Setiap data pribadi, dokumen pendukung pengajuan, dan percakapan internal dibatasi berdasarkan hak akses dan kepemilikan akun. Member lain tidak dapat membuka pengajuan atau dokumen milik Member lain, dan setiap perubahan status penting oleh Petugas atau Super Admin dicatat dalam riwayat aktivitas sistem.',
            ],
            [
                'category' => '17. Keamanan dan Penggunaan Website',
                'sort_order' => 39,
                'question' => 'Apa perbedaan antara halaman FAQ dan fitur Chat Internal?',
                'answer' => 'FAQ adalah pusat informasi umum berisi daftar pertanyaan dan jawaban yang dapat diakses siapa saja tanpa login. Sedangkan Chat Internal adalah fitur komunikasi langsung yang memerlukan login antara Member dan Petugas terkait proses pengajuan atau penanganan adopsi, lengkap dengan riwayat percakapan dan penanda pesan belum dibaca.',
            ],

            // 18. Bantuan dan Kendala Teknis
            [
                'category' => '18. Bantuan dan Kendala Teknis',
                'sort_order' => 40,
                'question' => 'Bagaimana jika saya mengalami kendala teknis atau membutuhkan bantuan lebih lanjut?',
                'answer' => 'Jika Anda sudah memiliki akun Member dan memiliki pertanyaan terkait pengajuan atau pengumuman aktif, gunakan fitur Chat Internal setelah login untuk menghubungi Petugas. Untuk pertanyaan umum atau kendala akses di luar akun, silakan hubungi kami melalui saluran Email atau WhatsApp yang tertera pada bagian Kontak di halaman Beranda.',
            ],
        ];

        foreach ($faqs as $faq) {
            Faq::updateOrCreate(
                ['question' => $faq['question']],
                array_merge($faq, ['is_active' => true])
            );
        }

        $this->command->info('✅ ' . count($faqs) . ' FAQ terurut rapi dalam 18 kategori berhasil disiapkan.');
    }
}
