<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ArticleSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::role('Super Admin')->first();
        if (!$admin) {
            $this->command->warn('Super Admin tidak ditemukan. Pastikan UserAccountSeeder sudah dijalankan.');
            return;
        }

        $articles = [
            // =====================================================
            // 1. PERAWATAN (6 artikel - dipertahankan)
            // =====================================================
            [
                'category' => 'perawatan',
                'title' => 'Panduan Lengkap Merawat Kucing untuk Pemula',
                'content' => '<p>Memiliki kucing sebagai hewan peliharaan adalah pengalaman yang menyenangkan. Kucing adalah hewan yang mandiri namun tetap membutuhkan perhatian dan perawatan yang baik dari pemiliknya.</p>
<h2>Kebutuhan Dasar Kucing</h2>
<p>Kucing membutuhkan beberapa hal esensial:</p>
<ul>
<li><strong>Makanan bergizi:</strong> Pilih makanan khusus kucing yang mengandung protein tinggi, vitamin, dan mineral.</li>
<li><strong>Air bersih:</strong> Pastikan selalu tersedia air segar setiap hari.</li>
<li><strong>Kotak pasir:</strong> Bersihkan kotak pasir minimal sekali sehari.</li>
<li><strong>Tempat bermain dan istirahat:</strong> Kucing butuh tempat yang nyaman dan aman.</li>
</ul>
<h2>Vaksinasi dan Kesehatan</h2>
<p>Vaksinasi adalah salah satu hal terpenting dalam merawat kucing. Jadwal vaksinasi yang dianjurkan:</p>
<ul>
<li>Usia 8-9 minggu: Vaksin pertama</li>
<li>Usia 12 minggu: Vaksin booster</li>
<li>Usia 16 minggu: Vaksin rabies (jika diperlukan)</li>
<li>Setiap tahun: Vaksin tahunan</li>
</ul>
<h2>Sterilisasi</h2>
<p>Sterilisasi sangat dianjurkan untuk mencegah overpopulasi kucing. Kucing yang disterilkan cenderung lebih sehat dan lebih jinak.</p>',
                'excerpt' => 'Panduan komprehensif untuk pemilik kucing baru: kebutuhan dasar, vaksinasi, grooming, dan tips kesehatan.',
                'is_published' => true,
                'published_at' => now()->subDays(30),
            ],
            [
                'category' => 'perawatan',
                'title' => 'Cara Memilih Anjing yang Tepat untuk Keluarga Anda',
                'content' => '<p>Memilih anjing adalah keputusan besar yang memerlukan pertimbangan matang. Anjing yang tepat akan membawa kebahagiaan bagi seluruh keluarga selama bertahun-tahun.</p>
<h2>Faktor yang Perlu Dipertimbangkan</h2>
<h3>1. Ukuran Rumah dan Halaman</h3>
<p>Anjing besar seperti Labrador atau Golden Retriever membutuhkan ruang yang luas. Jika Anda tinggal di apartemen, pertimbangkan ras yang lebih kecil seperti Poodle atau Shih Tzu.</p>
<h3>2. Gaya Hidup dan Tingkat Aktivitas</h3>
<p>Pastikan tingkat energi anjing sesuai dengan gaya hidup Anda. Border Collie dan Husky membutuhkan olahraga intensif setiap hari.</p>
<h3>3. Kehadiran Anak-anak</h3>
<p>Beberapa ras sangat cocok untuk keluarga dengan anak-anak, seperti Golden Retriever, Labrador, dan Beagle. Mereka dikenal sabar dan ramah.</p>
<h2>Anjing Adopsi vs. Pembelian</h2>
<p>Mengadopsi anjing dari shelter atau rescue organization adalah pilihan yang sangat mulia. Anda memberikan kesempatan kedua bagi hewan yang membutuhkan rumah.</p>',
                'excerpt' => 'Tips memilih ras anjing yang sesuai dengan gaya hidup, ukuran rumah, dan kondisi keluarga Anda.',
                'is_published' => true,
                'published_at' => now()->subDays(25),
            ],
            [
                'category' => 'perawatan',
                'title' => 'Mengapa Adopsi Hewan Peliharaan adalah Pilihan Terbaik',
                'content' => '<p>Setiap tahun, jutaan hewan peliharaan di seluruh dunia menunggu untuk diadopsi di shelter dan rescue center. Memilih untuk mengadopsi bukan hanya sebuah keputusan yang baik—ini adalah tindakan yang mengubah kehidupan.</p>
<h2>Alasan untuk Memilih Adopsi</h2>
<h3>Menyelamatkan Nyawa</h3>
<p>Ketika Anda mengadopsi, Anda secara langsung menyelamatkan nyawa hewan tersebut. Banyak shelter yang kekurangan tempat dan terpaksa melakukan eutanasia pada hewan yang tidak diadopsi.</p>
<h3>Hewan Adopsi Sudah Siap</h3>
<p>Banyak hewan adopsi sudah divaksinasi, disterilkan, dan mendapat perawatan kesehatan dasar. Ini menghemat biaya awal yang signifikan.</p>
<h3>Memerangi Perdagangan Hewan Ilegal</h3>
<p>Dengan memilih adopsi daripada membeli dari toko hewan atau peternak ilegal, Anda membantu mengurangi permintaan yang mendorong perdagangan hewan ilegal.</p>
<h2>Proses Adopsi di AnimalFriends</h2>
<p>AnimalFriends menyederhanakan proses adopsi dengan platform digital yang memudahkan Anda menemukan hewan yang tepat dan menyelesaikan proses adopsi dengan transparansi penuh.</p>',
                'excerpt' => 'Alasan mengapa mengadopsi hewan peliharaan lebih baik daripada membeli, dan bagaimana proses adopsi bekerja.',
                'is_published' => true,
                'published_at' => now()->subDays(20),
            ],
            [
                'category' => 'perawatan',
                'title' => 'Mempersiapkan Rumah Sebelum Hewan Peliharaan Baru Tiba',
                'content' => '<p>Kedatangan hewan peliharaan baru adalah momen yang menyenangkan. Namun, persiapan yang baik akan memastikan hewan Anda merasa nyaman dan aman sejak hari pertama.</p>
<h2>Persiapan Ruang</h2>
<p>Siapkan area khusus untuk hewan peliharaan Anda yang jauh dari bahaya:</p>
<ul>
<li>Simpan kabel listrik dari jangkauan hewan</li>
<li>Amankan lemari obat-obatan dan produk pembersih</li>
<li>Pindahkan tanaman yang beracun bagi hewan peliharaan</li>
<li>Siapkan tempat tidur yang nyaman</li>
</ul>
<h2>Perlengkapan yang Harus Disiapkan</h2>
<p>Sebelum hewan tiba, pastikan Anda sudah memiliki:</p>
<ul>
<li>Mangkuk makan dan minum</li>
<li>Makanan yang sesuai dengan jenis dan usia hewan</li>
<li>Tempat tidur atau kandang</li>
<li>Mainan dan aksesori</li>
<li>Leher dan tali untuk anjing</li>
<li>Kotak pasir untuk kucing</li>
</ul>
<h2>Masa Adaptasi</h2>
<p>Beri hewan peliharaan baru Anda waktu untuk beradaptasi. Hindari mengundang terlalu banyak tamu pada minggu pertama.</p>',
                'excerpt' => 'Checklist persiapan rumah sebelum hewan peliharaan baru Anda tiba, mulai dari perlengkapan hingga keamanan ruangan.',
                'is_published' => true,
                'published_at' => now()->subDays(15),
            ],
            [
                'category' => 'perawatan',
                'title' => 'Tanda-tanda Hewan Peliharaan Anda Sakit dan Kapan Harus ke Dokter Hewan',
                'content' => '<p>Hewan peliharaan tidak bisa berbicara untuk memberi tahu kita saat mereka merasa tidak sehat. Sebagai pemilik yang bertanggung jawab, penting untuk mengenali tanda-tanda hewan peliharaan sedang sakit.</p>
<h2>Tanda Umum Hewan Sakit</h2>
<ul>
<li><strong>Perubahan nafsu makan:</strong> Hewan yang tiba-tiba tidak mau makan atau minum perlu segera diperiksa.</li>
<li><strong>Lesu dan tidak aktif:</strong> Jika hewan biasanya aktif tapi tiba-tiba sangat diam, ini bisa menjadi tanda masalah.</li>
<li><strong>Muntah atau diare berulang:</strong> Sesekali muntah mungkin normal, tapi jika berulang segera ke dokter.</li>
<li><strong>Perubahan berat badan drastis:</strong> Penurunan atau kenaikan berat badan yang cepat perlu diperiksa.</li>
<li><strong>Batuk atau bersin terus-menerus:</strong> Bisa menjadi tanda infeksi saluran pernapasan.</li>
</ul>
<h2>Kapan Harus ke Dokter Hewan Segera</h2>
<p>Segera bawa ke dokter hewan jika hewan Anda mengalami:</p>
<ul>
<li>Kesulitan bernapas</li>
<li>Pingsan atau kejang</li>
<li>Perdarahan yang tidak berhenti</li>
<li>Tidak bisa berdiri atau berjalan</li>
<li>Memakan bahan beracun</li>
</ul>',
                'excerpt' => 'Kenali tanda-tanda hewan peliharaan Anda sakit dan kapan harus segera membawanya ke dokter hewan.',
                'is_published' => true,
                'published_at' => now()->subDays(10),
            ],
            [
                'category' => 'perawatan',
                'title' => 'Panduan Merawat Kelinci Peliharaan: Nutrisi, Kandang, dan Kesehatan',
                'content' => '<p>Kelinci adalah hewan peliharaan yang menggemaskan dan relatif mudah dirawat. Namun, ada beberapa hal penting yang perlu diketahui untuk menjaga kelinci tetap sehat dan bahagia.</p>
<h2>Nutrisi Kelinci</h2>
<p>Diet kelinci yang sehat terdiri dari:</p>
<ul>
<li><strong>Hay/jerami (80%):</strong> Ini adalah komponen terpenting dalam diet kelinci. Timothy hay adalah pilihan terbaik.</li>
<li><strong>Sayuran segar (15%):</strong> Selada, wortel, bayam, dan kangkung.</li>
<li><strong>Pelet khusus kelinci (5%):</strong> Gunakan sebagai suplemen, bukan makanan utama.</li>
</ul>
<h2>Kandang yang Ideal</h2>
<p>Kelinci membutuhkan ruang yang cukup untuk bergerak. Panduan ukuran kandang minimal adalah 4 kali panjang tubuh kelinci.</p>
<h2>Perawatan Kesehatan</h2>
<p>Kelinci perlu divaksinasi terhadap penyakit myxomatosis dan Rabbit Hemorrhagic Disease (RHD) sesuai rekomendasi dokter hewan di daerah Anda.</p>',
                'excerpt' => 'Panduan lengkap nutrisi, kandang ideal, dan perawatan kesehatan untuk kelinci peliharaan Anda.',
                'is_published' => true,
                'published_at' => now()->subDays(5),
            ],

            // =====================================================
            // 2. KESEHATAN (3 artikel)
            // =====================================================
            [
                'category' => 'Kesehatan',
                'title' => 'Pentingnya Vaksinasi dan Pemeriksaan Kesehatan Rutin untuk Hewan Peliharaan',
                'content' => '<p>Vaksinasi dan pemeriksaan kesehatan berkala adalah fondasi utama dalam menjaga daya tahan tubuh hewan peliharaan. Pencegahan penyakit jauh lebih ringan dan aman dibandingkan mengobati penyakit yang sudah berkembang parah.</p>
<h2>Manfaat Vaksinasi Tepat Waktu</h2>
<ul>
<li><strong>Melindungi dari penyakit menular berbahaya:</strong> Seperti panleukopenia dan calicivirus pada kucing, serta parvovirus dan distemper pada anjing.</li>
<li><strong>Mencegah penularan ke hewan lain:</strong> Hewan yang sudah divaksin membantu menciptakan lingkungan yang lebih aman di rumah maupun komunitas.</li>
<li><strong>Mendukung proses adopsi yang sehat:</strong> Calon adopter lebih tenang ketika mengetahui riwayat vaksinasi hewan tercatat jelas.</li>
</ul>
<h2>Pemeriksaan Kesehatan Berkala</h2>
<p>Selain vaksinasi, lakukan pemeriksaan fisik ke dokter hewan minimal 6 sampai 12 bulan sekali. Dokter akan memeriksa kondisi gigi, telinga, kulit, berat badan, serta memberikan obat cacing atau anti-kutu secara teratur.</p>',
                'excerpt' => 'Mengapa vaksinasi dan check-up rutin ke dokter hewan sangat penting untuk menjaga kesehatan jangka panjang sahabat berbulu Anda.',
                'is_published' => true,
                'published_at' => now()->subDays(18),
            ],
            [
                'category' => 'Kesehatan',
                'title' => 'Mengenal Manfaat Sterilisasi bagi Kesehatan dan Kesejahteraan Satwa',
                'content' => '<p>Sterilisasi (spay untuk betina dan neuter untuk jantan) bukan hanya langkah bijak untuk mengendalikan populasi hewan terlantar, tetapi juga memberikan banyak manfaat kesehatan langsung bagi hewan peliharaan.</p>
<h2>Keuntungan Medis Sterilisasi</h2>
<ul>
<li><strong>Mengurangi risiko infeksi rahim (pyometra) dan tumor kelenjar susu</strong> pada hewan betina.</li>
<li><strong>Mencegah gangguan prostat dan tumor testis</strong> pada hewan jantan.</li>
<li><strong>Menurunkan stres akibat birahi:</strong> Hewan cenderung lebih tenang, tidak mudah kabur dari rumah, dan berkurang perilaku menandai wilayah.</li>
</ul>
<h2>Kapan Waktu yang Tepat?</h2>
<p>Konsultasikan dengan dokter hewan untuk menentukan usia ideal sterilisasi sesuai jenis, ras, dan kondisi kesehatan hewan Anda. Pastikan hewan dalam keadaan fit sebelum tindakan dilakukan.</p>',
                'excerpt' => 'Penjelasan lengkap mengenai manfaat medis dan perilaku dari sterilisasi untuk kucing dan anjing peliharaan.',
                'is_published' => true,
                'published_at' => now()->subDays(14),
            ],
            [
                'category' => 'Kesehatan',
                'title' => 'Pertolongan Pertama di Rumah saat Hewan Mengalami Luka Ringan atau Stres',
                'content' => '<p>Sebagai pemilik hewan yang sigap, memahami langkah pertolongan pertama sangat membantu sebelum Anda sempat membawa hewan ke klinik dokter hewan terdekat.</p>
<h2>Menangani Luka Goresan Ringan</h2>
<ul>
<li>Tenangkan hewan terlebih dahulu agar tidak panik dan memperparah luka.</li>
<li>Bersihkan area luka secara perlahan menggunakan cairan saline steril atau air bersih mengalir.</li>
<li>Hindari mengoleskan alkohol pekat atau obat manusia tanpa anjuran dokter hewan.</li>
</ul>
<h2>Mengatasi Stres Akut pada Hewan</h2>
<p>Perubahan lingkungan atau suara keras bisa memicu stres. Sediakan ruangan yang tenang, redup, dan nyaman, serta biarkan hewan beristirahat tanpa gangguan. Jika gejala berlangsung lebih dari 24 jam atau disertai lemas berat, segera hubungi klinik hewan mitra.</p>',
                'excerpt' => 'Langkah praktis pertolongan pertama saat hewan mengalami luka ringan atau stres sebelum dibawa ke dokter hewan.',
                'is_published' => true,
                'published_at' => now()->subDays(9),
            ],

            // =====================================================
            // 3. NUTRISI (3 artikel)
            // =====================================================
            [
                'category' => 'Nutrisi',
                'title' => 'Panduan Memilih Makanan yang Tepat Sesuai Usia dan Jenis Hewan',
                'content' => '<p>Kebutuhan nutrisi setiap hewan berbeda-beda tergantung spesies, usia, berat badan, dan tingkat aktivitasnya. Memberikan pakan yang tepat membantu menjaga energi, kesehatan bulu, serta fungsi organ dalam.</p>
<h2>Memahami Tahapan Usia</h2>
<ul>
<li><strong>Usia Muda (Kitten/Puppy):</strong> Membutuhkan protein dan kalori lebih tinggi untuk mendukung pertumbuhan tulang dan otot.</li>
<li><strong>Usia Dewasa:</strong> Fokus pada keseimbangan nutrisi agar berat badan tetap ideal dan tidak obesitas.</li>
<li><strong>Usia Senior:</strong> Memerlukan pakan yang lebih mudah dicerna dengan dukungan kesehatan sendi dan ginjal.</li>
</ul>
<h2>Tips Membaca Label Pakan</h2>
<p>Periksa komposisi utama pada kemasan pakan, pastikan sumber protein hewani jelas untuk karnivora seperti kucing, dan hindari pakan dengan terlalu banyak pengisi buatan.</p>',
                'excerpt' => 'Cara memilih pakan terbaik sesuai tahapan usia dan kebutuhan spesifik hewan peliharaan Anda.',
                'is_published' => true,
                'published_at' => now()->subDays(17),
            ],
            [
                'category' => 'Nutrisi',
                'title' => 'Daftar Makanan Manusia yang Berbahaya bagi Kucing dan Anjing',
                'content' => '<p>Tidak semua makanan yang aman dan lezat bagi manusia boleh diberikan kepada hewan peliharaan. Beberapa bahan dapur sehari-hari justru bersifat racun bagi kucing dan anjing.</p>
<h2>Makanan yang Wajib Dihindari</h2>
<ul>
<li><strong>Cokelat dan kafein:</strong> Mengandung teobromin yang dapat mengganggu sistem saraf dan jantung.</li>
<li><strong>Bawang merah, bawang putih, dan daun bawang:</strong> Dapat merusak sel darah merah hewan dan memicu anemia.</li>
<li><strong>Anggur dan kismis:</strong> Berisiko menyebabkan gagal ginjal akut pada anjing.</li>
<li><strong>Tulang matang yang mudah pecah:</strong> Bisa melukai kerongkongan atau saluran pencernaan.</li>
</ul>
<p>Selalu simpan makanan manusia di tempat tertutup dan berikan camilan khusus hewan yang memang diformulasikan aman untuk mereka.</p>',
                'excerpt' => 'Kenali bahan makanan manusia yang beracun dan harus dijauhkan dari jangkauan kucing serta anjing.',
                'is_published' => true,
                'published_at' => now()->subDays(12),
            ],
            [
                'category' => 'Nutrisi',
                'title' => 'Pentingnya Hidrasi dan Kebersihan Wadah Minum untuk Hewan Harian',
                'content' => '<p>Air bersih sering kali dianggap sepele, padahal kekurangan cairan dapat memicu gangguan saluran kemih hingga masalah ginjal pada hewan peliharaan—terutama kucing yang mengonsumsi pakan kering.</p>
<h2>Cara Mendorong Hewan Minum Lebih Cukup</h2>
<ul>
<li>Ganti air minum minimal dua kali sehari agar tetap segar dan bebas bau.</li>
<li>Cuci mangkuk makan dan minum setiap hari dengan sabun lembut untuk mencegah lumut dan bakteri.</li>
<li>Letakkan beberapa titik air minum di sudut rumah yang tenang, terpisah dari kotak pasir.</li>
<li>Kombinasikan pakan kering dengan makanan basah (wet food) sesekali untuk menambah asupan cairan.</li>
</ul>',
                'excerpt' => 'Tips menjaga kecukupan cairan dan kebersihan wadah minum agar hewan terhindar dari gangguan ginjal.',
                'is_published' => true,
                'published_at' => now()->subDays(7),
            ],

            // =====================================================
            // 4. PELATIHAN (2 artikel)
            // =====================================================
            [
                'category' => 'Pelatihan',
                'title' => 'Cara Melatih Hewan Adopsi agar Cepat Nyaman di Lingkungan Baru',
                'content' => '<p>Hewan yang baru diadopsi membutuhkan waktu untuk mengenal suara, aroma, dan rutinitas di rumah barunya. Kesabaran dan pendekatan yang lembut adalah kunci keberhasilan adaptasi.</p>
<h2>Aturan 3-3-3 dalam Adaptasi Hewan</h2>
<ul>
<li><strong>3 Hari Pertama:</strong> Hewan mungkin masih gugup atau bersembunyi. Berikan ruang aman yang tenang dan jangan memaksa berinteraksi berlebihan.</li>
<li><strong>3 Minggu Pertama:</strong> Hewan mulai mengenali jadwal makan, tidur, dan aturan dasar rumah.</li>
<li><strong>3 Bulan Pertama:</strong> Kepercayaan penuh mulai terbentuk dan hewan merasa benar-benar menjadi bagian dari keluarga.</li>
</ul>
<p>Gunakan nada suara yang tenang dan beri pujian setiap kali hewan menunjukkan respons positif.</p>',
                'excerpt' => 'Panduan langkah demi langkah membantu hewan yang baru diadopsi beradaptasi dengan rumah barunya.',
                'is_published' => true,
                'published_at' => now()->subDays(11),
            ],
            [
                'category' => 'Pelatihan',
                'title' => 'Membangun Kebiasaan Positif pada Hewan dengan Metode Positive Reinforcement',
                'content' => '<p>Melatih hewan peliharaan tidak pernah membutuhkan hukuman fisik atau bentakan. Metode <em>positive reinforcement</em> (penguatan positif) terbukti jauh lebih efektif dan mempererat ikatan antara pemilik dan hewan.</p>
<h2>Prinsip Penguatan Positif</h2>
<ul>
<li><strong>Beri hadiah segera:</strong> Saat hewan melakukan hal benar (misalnya buang air di kotak pasir atau duduk tenang), langsung berikan camilan kecil atau elusan lembut.</li>
<li><strong>Konsisten dengan perintah:</strong> Gunakan kata perintah yang singkat dan sama dari seluruh anggota keluarga.</li>
<li><strong>Sesi singkat namun rutin:</strong> Latihan 5–10 menit setiap hari lebih efektif daripada sesi panjang yang membuat hewan lelah.</li>
</ul>',
                'excerpt' => 'Pelajari teknik melatih hewan peliharaan tanpa kekerasan menggunakan pendekatan penghargaan positif.',
                'is_published' => true,
                'published_at' => now()->subDays(6),
            ],

            // =====================================================
            // 5. EDUKASI (6 artikel)
            // =====================================================
            [
                'category' => 'Edukasi',
                'title' => 'Mengenal Prinsip Five Freedoms dalam Kesejahteraan Hewan',
                'content' => '<p>Kesejahteraan hewan (<em>animal welfare</em>) berlandaskan pada prinsip internasional <strong>Five Freedoms</strong> atau Lima Kebebasan yang wajib dipenuhi oleh setiap pemilik hewan yang bertanggung jawab.</p>
<h2>Lima Kebebasan Hewan</h2>
<ol>
<li><strong>Bebas dari rasa lapar dan haus:</strong> Akses air bersih dan pakan bergizi yang cukup setiap hari.</li>
<li><strong>Bebas dari ketidaknyamanan:</strong> Lingkungan tinggal yang aman, bersih, dan tempat istirahat yang layak.</li>
<li><strong>Bebas dari rasa sakit, luka, dan penyakit:</strong> Pencegahan serta pengobatan medis yang cepat bila sakit.</li>
<li><strong>Bebas mengekspresikan perilaku alami:</strong> Ruang gerak, mainan, dan interaksi sosial yang sesuai sifat hewannya.</li>
<li><strong>Bebas dari rasa takut dan stres:</strong> Perlakuan penuh kasih sayang tanpa ancaman atau kekerasan.</li>
</ol>',
                'excerpt' => 'Memahami lima hak dasar kesejahteraan hewan yang harus dipenuhi setiap pemilik dan adopter.',
                'is_published' => true,
                'published_at' => now()->subDays(22),
            ],
            [
                'category' => 'Edukasi',
                'title' => 'Mengapa Adopsi Hewan Lebih Bermakna daripada Membeli?',
                'content' => '<p>Memilih adopsi bukan sekadar membawa pulang hewan peliharaan, melainkan keputusan mulia yang memberi kesempatan hidup kedua bagi satwa yang membutuhkan keluarga baru.</p>
<h2>Dampak Positif Adopsi</h2>
<ul>
<li><strong>Mengurangi jumlah hewan terlantar:</strong> Setiap adopsi membuka ruang harapan baru bagi hewan lain yang membutuhkan pertolongan.</li>
<li><strong>Menekan praktik eksploitasi:</strong> Mengurangi ketergantungan pada peternakan komersial yang tidak memperhatikan kesejahteraan induk dan anakannya.</li>
<li><strong>Proses terverifikasi:</strong> Melalui AnimalFriends, riwayat kesehatan, sifat, dan kebutuhan hewan dijelaskan secara transparan oleh pemilik sebelumnya dan diperiksa petugas.</li>
</ul>',
                'excerpt' => 'Refleksi mengapa memilih adopsi melalui platform terverifikasi membawa dampak besar bagi kehidupan satwa.',
                'is_published' => true,
                'published_at' => now()->subDays(19),
            ],
            [
                'category' => 'Edukasi',
                'title' => 'Hal yang Wajib Dipertimbangkan Sebelum Mengajukan Adopsi Hewan',
                'content' => '<p>Antusiasme untuk memelihara hewan harus diimbangi dengan kesiapan jangka panjang. Hewan peliharaan dapat hidup selama 10 hingga 15 tahun atau lebih dan bergantung penuh pada kita.</p>
<h2>Checklist Kesiapan Calon Adopter</h2>
<ul>
<li><strong>Persetujuan keluarga atau pemilik tempat tinggal:</strong> Pastikan tidak ada anggota keluarga yang alergi berat atau aturan kos/kontrakan yang melarang hewan.</li>
<li><strong>Kesiapan waktu dan perhatian:</strong> Hewan butuh diajak bermain, dibersihkan kandangnya, dan ditemani setiap hari.</li>
<li><strong>Kesiapan biaya dasar dan darurat:</strong> Siapkan anggaran rutin untuk pakan, kebersihan, serta dana cadangan bila hewan sakit.</li>
</ul>',
                'excerpt' => 'Pertimbangan penting seputar waktu, tempat tinggal, izin keluarga, dan kesiapan biaya sebelum mengadopsi.',
                'is_published' => true,
                'published_at' => now()->subDays(16),
            ],
            [
                'category' => 'Edukasi',
                'title' => 'Tanggung Jawab Pemilik Saat Harus Melepas Hewan untuk Diadopsi',
                'content' => '<p>Ada kalanya pemilik hewan menghadapi kondisi mendesak seperti pindah tugas, masalah kesehatan, atau keterbatasan ruang sehingga tidak lagi mampu merawat hewannya. Melepas hewan melalui jalur adopsi yang bertanggung jawab jauh lebih baik daripada menelantarkannya.</p>
<h2>Langkah Bijak Pemilik Hewan</h2>
<ul>
<li>Sampaikan kondisi kesehatan, vaksinasi, dan kebiasaan hewan secara jujur saat mengisi formulir promosi hewan.</li>
<li>Unggah foto yang jelas agar calon adopter mengenal kondisi hewan dengan baik.</li>
<li>Bekerja sama dengan Petugas selama proses verifikasi dan koordinasi serah terima agar hewan benar-benar jatuh ke tangan keluarga yang tepat.</li>
</ul>',
                'excerpt' => 'Panduan etis dan bertanggung jawab bagi pemilik yang terpaksa mencarikan keluarga baru untuk hewan kesayangannya.',
                'is_published' => true,
                'published_at' => now()->subDays(13),
            ],
            [
                'category' => 'Edukasi',
                'title' => 'Mengenal Peran Shelter dan Komunitas Penyelamat dalam Ekosistem Adopsi',
                'content' => '<p>Di balik banyak kisah sukses penyelamatan hewan terlantar, terdapat kerja keras para relawan shelter, klinik hewan, dan komunitas pecinta satwa.</p>
<h2>Sinergi Bersama Mitra AnimalFriends</h2>
<p>Sebagai platform perantara adopsi, AnimalFriends bermitra dengan shelter, komunitas rescue, dan klinik hewan untuk mendukung penanganan kasus mendesak dan edukasi masyarakat. Keberadaan mitra memastikan pemilik hewan yang menghadapi situasi darurat memiliki jaringan dukungan yang dapat diajak berkoordinasi secara terarah.</p>',
                'excerpt' => 'Bagaimana kolaborasi antara platform adopsi, shelter, klinik hewan, dan komunitas membantu menyelamatkan lebih banyak satwa.',
                'is_published' => true,
                'published_at' => now()->subDays(8),
            ],
            [
                'category' => 'Edukasi',
                'title' => 'Etika Serah Terima Hewan Adopsi yang Aman dan Nyaman bagi Satwa',
                'content' => '<p>Momen serah terima adalah awal perjalanan baru bagi hewan bersama keluarga barunya. Persiapan yang tenang dan terencana akan mengurangi stres perjalanan pada hewan.</p>
<h2>Tips Saat Hari Serah Terima</h2>
<ul>
<li>Gunakan <em>pet carrier</em> atau kandang transport yang aman dan berventilasi baik.</li>
<li>Bawa sedikit pakan lama atau selimut yang masih memiliki aroma familiar agar hewan lebih tenang di hari pertama.</li>
<li>Saling bertukar catatan kebiasaan makan dan jadwal perawatan antara pemilik lama dan adopter baru.</li>
<li>Jangan lupa melakukan konfirmasi serah terima di sistem AnimalFriends agar proses adopsi tercatat resmi selesai.</li>
</ul>',
                'excerpt' => 'Panduan menjaga keamanan dan kenyamanan hewan saat proses serah terima dari pemilik lama ke adopter baru.',
                'is_published' => true,
                'published_at' => now()->subDays(4),
            ],
        ];

        foreach ($articles as $article) {
            $slug = Str::slug($article['title']);
            Article::updateOrCreate(
                ['slug' => $slug],
                array_merge($article, [
                    'author_id' => $admin->id,
                    'slug' => $slug,
                ])
            );
        }

        $this->command->info('✅ ' . count($articles) . ' artikel edukasi berhasil disiapkan.');
    }
}
