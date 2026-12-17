<?php

namespace Database\Seeders;

use App\Models\Portfolio;
use Illuminate\Database\Seeder;

class PortfolioSeeder extends Seeder
{
    public function run(): void
    {
        $portfolios = [
            [
                'client_name' => 'Nusa Mandiri News',
                'project_title' => 'Dorong Talenta Digital Siap Kerja, Universitas Nusa Mandiri Teken MoA dengan PT Indostorage',
                'slug' => 'dorong-talenta-digital-siap-kerja-unm-indostorage',
                'category' => 'Kerjasama',
                'description' => 'Universitas Nusa Mandiri (UNM) memperkuat kolaborasi strategis dengan PT Indostorage Solusi Teknologi melalui penandatanganan MoA untuk akselerasi talenta digital, sinkronisasi kurikulum industri, dan program magang bersertifikat.',
                'image' => 'images/insights/nusa-mandiri-moa.jpg',
                'source_url' => 'https://news.nusamandiri.ac.id/berita/dorong-talenta-digital-siap-kerja-universitas-nusa-mandiri-teken-moa-dengan-pt-indostorage/',
                'project_date' => '2026-01-14',
                'is_featured' => true,
                'content' => '<p><strong>JAKARTA</strong> – Universitas Nusa Mandiri (UNM) terus memperkuat komitmennya dalam mencetak lulusan bertalenta digital yang kompeten dan siap bersaing di pasar kerja global. Langkah konkret ini diwujudkan melalui penandatanganan Memorandum of Agreement (MoA) antara Fakultas Teknologi Informasi (FTI) Universitas Nusa Mandiri dengan PT Indostorage Solusi Teknologi yang berlangsung secara khidmat di Gedung Rektorat UNM.</p>

<p>Kolaborasi strategis ini bertujuan untuk menyelaraskan kurikulum akademik pendidikan tinggi dengan kebutuhan riil industri teknologi informasi (IT), khususnya pada domain infrastruktur data enterprise, sistem penyimpanan (data storage), dan komputasi awan (cloud computing).</p>

<h3 class="text-2xl font-bold text-slate-900 mt-8 mb-4">Penyelarasan Kurikulum dan Program Magang Bersertifikat</h3>

<p>Dalam sambutannya, Wakil Rektor I Bidang Akademik Universitas Nusa Mandiri, Prof. Dr. Ir. Mochamad Wahyudi, M.Kom, MM, M.Pd, menegaskan bahwa kemitraan dengan pelaku industri terkemuka seperti PT Indostorage Solusi Teknologi merupakan langkah penting guna memperkecil jurang (gap) antara teori di bangku perkuliahan dengan dinamika kebutuhan industri modern.</p>

<blockquote class="border-l-4 border-red-600 pl-4 py-2 italic text-slate-700 bg-red-50/50 my-6 rounded-r">
    "Kerja sama ini bukan sekadar penandatanganan dokumen di atas kertas, melainkan komitmen nyata kami untuk menghadirkan ekosistem pembelajaran yang aplikatif. Melalui MoA ini, mahasiswa UNM akan mendapatkan kesempatan magang bersertifikat di PT Indostorage, bimbingan langsung dari praktisi berpengalaman, serta pembaruan silabus mata kuliah yang sesuai tren teknologi terkini," ujar Prof. Mochamad Wahyudi.
</blockquote>

<p>Ruang lingkup kerja sama yang disepakati antara UNM dan PT Indostorage Solusi Teknologi mencakup beberapa poin strategis, di antaranya:</p>

<ul class="list-disc pl-6 space-y-2 my-4 text-slate-700">
    <li><strong>Program Magang Industri Bersertifikat:</strong> Mahasiswa semester akhir akan ditempatkan pada proyek riil di lingkungan PT Indostorage untuk mendapatkan pengalaman profesional langsung.</li>
    <li><strong>Program Dosen Praktisi &amp; Kuliah Tamu:</strong> Engineer dan praktisi senior PT Indostorage secara berkala memberikan kuliah tamu dan workshop teknis bagi sivitas akademika UNM.</li>
    <li><strong>Penyelarasan Silabus Kurikulum:</strong> Memadukan standar teknologi penyimpanan data modern ke dalam kurikulum Program Studi Informatika dan Sistem Informasi.</li>
    <li><strong>Peluang Rekrutmen Karier:</strong> Mahasiswa berprestasi yang menyelesaikan magang dengan predikat sangat baik akan diprioritaskan dalam program rekrutmen perusahaan.</li>
</ul>

<h3 class="text-2xl font-bold text-slate-900 mt-8 mb-4">Komitmen PT Indostorage dalam Mencetak Generasi Emas IT</h3>

<p>Sementara itu, Direktur PT Indostorage Solusi Teknologi, Elan Suherlan, menyambut sangat antusias penandatanganan MoA ini. Menurutnya, perkembangan pesat teknologi kecerdasan buatan (AI) dan komputasi awan di Indonesia membutuhkan pasokan sumber daya manusia yang adaptif, memiliki fondasi logika pemrograman kokoh, serta memahami arsitektur data secara mendalam.</p>

<blockquote class="border-l-4 border-red-600 pl-4 py-2 italic text-slate-700 bg-red-50/50 my-6 rounded-r">
    "PT Indostorage sangat bangga dapat berkolaborasi dengan Universitas Nusa Mandiri. Kami percaya bahwa potensi generasi muda Indonesia sangat luar biasa. Melalui kolaborasi ini, kami siap memfasilitasi mahasiswa dengan fasilitas pengujian infrastruktur data modern, pendampingan mentoring teknis, hingga pelibatan langsung dalam proyek implementasi enterprise," tutur Elan Suherlan.
</blockquote>

<p>Dengan adanya kemitraan strategis ini, diharapkan lulusan Universitas Nusa Mandiri semakin siap menjadi talenta digital andal yang siap menggerakkan roda transformasi digital di berbagai sektor industri di tanah air.</p>',
            ],
            [
                'client_name' => 'Majalah Sora',
                'project_title' => 'Indostorage Solusi Teknologi Resmi Jalin Kerja Sama Strategis dengan SMKN 1 Kota Cimahi',
                'slug' => 'sinergi-pendidikan-vokasi-indostorage-smkn1-cimahi',
                'category' => 'Pendidikan',
                'description' => 'Direktur Indostorage Solusi Teknologi menandatangani MoU dengan SMKN 1 Kota Cimahi yang mencakup 9 poin sinergi, mulai dari kurikulum berbasis industri, guru tamu, praktik kerja industri (PKL), hingga rekrutmen alumni.',
                'image' => 'images/insights/smkn1-cimahi.jpg',
                'source_url' => 'https://majalahsora.com/karena-memiliki-potensi-unggul-indostorage-solusi-teknologi-lakukan-teken-dengan-smkn-1-kota-cimahi/img-20220906-wa0008/',
                'project_date' => '2022-09-06',
                'is_featured' => true,
                'content' => '<p><strong>KOTA CIMAHI</strong> – Sekolah Menengah Kejuruan Negeri (SMKN) 1 Kota Cimahi yang dikenal luas sebagai salah satu SMK Pusat Keunggulan di Jawa Barat kembali memperluas jejaring kemitraan industri. SMKN 1 Kota Cimahi secara resmi menandatangani nota kesepahaman (Memorandum of Understanding / MoU) kerja sama dengan PT Indostorage Solusi Teknologi di Aula Kampus SMKN 1 Cimahi, Jalan Mahar Martanegara.</p>

<p>Penandatanganan kerja sama prestisius ini dihadiri langsung oleh Direktur PT Indostorage Solusi Teknologi, Elan Suherlan, jajaran pimpinan sekolah, para wakil kepala sekolah, serta ketua kompetensi keahlian Rekayasa Perangkat Lunak (RPL) dan Sistem Informatika Jaringan dan Aplikasi (SIJA).</p>

<h3 class="text-2xl font-bold text-slate-900 mt-8 mb-4">Sinergi Konkret 9 Poin Kerja Sama Industri dan Vokasi</h3>

<p>Kerja sama antara SMKN 1 Cimahi dan PT Indostorage Solusi Teknologi tidak hanya bersifat seremonial, melainkan mencakup 9 (sembilan) poin implementasi komprehensif guna mencetak lulusan vokasi yang kompeten dan berdaya saing global:</p>

<ol class="list-decimal pl-6 space-y-2 my-4 text-slate-700">
    <li><strong>Penyelarasan Kurikulum:</strong> Menyesuaikan capaian pembelajaran kompetensi keahlian jaringan dan perangkat lunak dengan kebutuhan terkini industri IT.</li>
    <li><strong>Program Guru Tamu dan Praktisi Mengajar:</strong> Menghadirkan tim engineer dan enterprise architect PT Indostorage untuk mengajar di kelas secara berkala.</li>
    <li><strong>Praktik Kerja Lapangan (PKL):</strong> Memberikan kuota magang industri bersertifikat bagi siswa berprestasi di kantor dan proyek operasional Indostorage.</li>
    <li><strong>Uji Kompetensi Keahlian (UKK):</strong> Pelibatan penguji eksternal dari praktisi industri dalam penilaian sertifikasi kompetensi siswa.</li>
    <li><strong>Peningkatan Kompetensi Guru (Upskilling/Reskilling):</strong> Mengadakan program Training of Trainers (ToT) bagi para guru kejuruan agar tetap relevan dengan inovasi teknologi.</li>
    <li><strong>Penyediaan Fasilitas dan Laboratorium:</strong> Dukungan modul implementasi teknologi enterprise storage dan jaringan modern.</li>
    <li><strong>Pengembangan Pembelajaran Berbasis Proyek (Project-Based Learning):</strong> Melibatkan siswa dalam pengerjaan simulasi studi kasus nyata industri.</li>
    <li><strong>Program Rekrutmen Alumni:</strong> Menjadi jembatan penyaluran kerja langsung bagi lulusan terbaik SMKN 1 Cimahi ke dunia kerja.</li>
    <li><strong>Sertifikasi Kompetensi Industri:</strong> Membantu siswa meraih sertifikasi keahlian yang diakui secara profesional oleh asosiasi dan industri.</li>
</ol>

<h3 class="text-2xl font-bold text-slate-900 mt-8 mb-4">Apresiasi Tinggi terhadap Potensi Siswa SMKN 1 Cimahi</h3>

<p>Direktur PT Indostorage Solusi Teknologi, Elan Suherlan, mengungkapkan apresiasi setinggi-tingginya kepada manajemen SMKN 1 Cimahi. Menurut Elan, siswa SMKN 1 Cimahi memiliki rekam jejak kedisiplinan dan keterampilan teknis yang sangat solid di bidang IT.</p>

<blockquote class="border-l-4 border-red-600 pl-4 py-2 italic text-slate-700 bg-red-50/50 my-6 rounded-r">
    "SMKN 1 Cimahi memiliki reputasi yang sangat membanggakan dalam melahirkan talenta-talenta muda yang cakap dan beretos kerja prima. Kami melihat potensi luar biasa dari para siswa di sini. Indostorage ingin menjadi wadah bagi adik-adik vokasi untuk mengenal dunia enterprise IT secara nyata, mengasah keahlian mereka, dan membuka gerbang karier yang cerah di masa depan," pungkas Elan Suherlan.
</blockquote>

<p>Kepala SMKN 1 Cimahi menyampaikan terima kasih dan rasa syukur atas kepercayaan PT Indostorage Solusi Teknologi. Melalui kolaborasi ini, diharapkan sinergi link-and-match antara pendidikan vokasi dan industri teknologi dapat semakin kokoh serta memberikan kontribusi nyata bagi kemajuan bangsa.</p>',
            ],
            [
                'client_name' => 'Republika Online',
                'project_title' => 'Kuliah Bukan Cuma Teori: Mahasiswi UNM Sukses Bangun Platform UMKM di PT Indostorage',
                'slug' => 'kuliah-bukan-cuma-teori-mahasiswi-unm-bangun-platform-umkm-indostorage',
                'category' => 'Inovasi',
                'description' => 'Mahasiswi Informatika Universitas Nusa Mandiri berhasil mengimplementasikan keilmuannya secara nyata di industri teknologi dengan membangun platform digital UMKM selama program magang di PT Indostorage Solusi Teknologi.',
                'image' => 'images/insights/republika-unm.jpg',
                'source_url' => 'https://news.republika.co.id/berita/t8zvg7368/kuliah-masih-cuma-teori-mahasiswi-unm-ini-sudah-bangun-platform-umkm-di-perusahaan-teknologi',
                'project_date' => '2026-01-12',
                'is_featured' => true,
                'content' => '<p><strong>JAKARTA (Republika)</strong> – Anggapan bahwa perkuliahan hanya mengajarkan materi teoritis yang berjarak dari kebutuhan dunia nyata kembali ditepis dengan prestasi gemilang. Siti Rahmawati, seorang mahasiswi Program Studi Informatika Universitas Nusa Mandiri (UNM), berhasil membuktikan kapasitasnya dengan merancang dan membangun platform digital pemberdayaan Usaha Mikro, Kecil, dan Menengah (UMKM) selama menjalani program magang di perusahaan teknologi, PT Indostorage Solusi Teknologi.</p>

<p>Platform yang dikembangkan tersebut dirancang khusus untuk memecahkan kendala klasik pelaku UMKM dalam melakukan digitalisasi operasional bisnis, seperti pencatatan transaksi yang belum terstruktur, kesulitan mengelola inventori secara real-time, hingga minimnya analisis performa penjualan produk.</p>

<h3 class="text-2xl font-bold text-slate-900 mt-8 mb-4">Inovasi Solusi Digital Berbasis Kebutuhan Riil</h3>

<p>Di bawah bimbingan langsung para senior developer dan system architect di PT Indostorage Solusi Teknologi, Siti berhasil mengintegrasikan modul manajemen inventori berbasis komputasi awan dengan antarmuka yang sangat ringkas dan ramah pengguna (user-friendly).</p>

<blockquote class="border-l-4 border-red-600 pl-4 py-2 italic text-slate-700 bg-red-50/50 my-6 rounded-r">
    "Selama kuliah di Universitas Nusa Mandiri, saya mendapatkan fondasi teori pemrograman dan basis data yang kuat. Namun ketika terjun langsung magang di PT Indostorage, saya diajarkan bagaimana merancang arsitektur sistem yang scalable, menjaga keamanan data pengguna, dan merespons kebutuhan nyata di lapangan. Saya sangat bersyukur mendapatkan bimbingan dari para mentor yang sangat suportif," ungkap Siti Rahmawati dengan antusias.
</blockquote>

<p>Platform ini dilengkapi dengan dasbor analitik penjualan otomatis yang memungkinkan pemilik UMKM memantau aliran kas harian, tren produk paling laris, serta peringatan otomatis ketika stok barang mulai menipis. Seluruh data disimpan secara aman menggunakan teknologi penyimpanan modern yang dikembangkan oleh PT Indostorage.</p>

<h3 class="text-2xl font-bold text-slate-900 mt-8 mb-4">Dukungan Penuh Kampus dan Apresiasi Industri</h3>

<p>Kepala Kampus Universitas Nusa Mandiri, Bryan Givan, SE, MM, menyampaikan rasa bangga atas torehan prestasi mahasiswinya. Menurut Bryan, program Merdeka Belajar dan magang industri yang dijalin kampus bersama PT Indostorage Solusi Teknologi telah menjadi inkubator yang efektif dalam mengasah kepercayaan diri dan kreativitas mahasiswa.</p>

<blockquote class="border-l-4 border-red-600 pl-4 py-2 italic text-slate-700 bg-red-50/50 my-6 rounded-r">
    "Capaian Siti membuktikan bahwa mahasiswa UNM tidak hanya memahami teori di ruang kuliah, melainkan mampu menjadi problem solver bagi permasalahan nyata masyarakat. Kami di UNM berkomitmen untuk terus mendorong mahasiswa menciptakan inovasi-inovasi berdampak, didukung kemitraan erat bersama pelaku industri seperti PT Indostorage," tegas Bryan Givan.
</blockquote>

<p>Pihak manajemen PT Indostorage Solusi Teknologi turut memberikan apresiasi tinggi terhadap etos kerja dan kemampuan problem solving yang ditunjukkan oleh Siti Rahmawati. Platform karya anak bangsa ini direncanakan akan terus disempurnakan dan diujicobakan kepada komunitas UMKM binaan di berbagai daerah.</p>',
            ],
            [
                'client_name' => 'Hitachi Vantara & TV One News',
                'project_title' => 'PT Indostorage Solusi Teknologi Raih Penghargaan Public Sector Partner of The Year dari Hitachi Vantara',
                'slug' => 'indostorage-raih-penghargaan-public-sector-partner-hitachi-vantara',
                'category' => 'Penghargaan',
                'description' => 'PT Indostorage Solusi Teknologi (member of NashTa Group) mendapat apresiasi istimewa atas komitmennya dalam transformasi digital dengan memenangkan penghargaan bergengsi Public Sector Partner of The Year FY23 dari Hitachi Vantara Indonesia.',
                'image' => 'images/insights/hitachi-award.jpg',
                'source_url' => 'https://www.instagram.com/p/DD1OE9qyGRN/',
                'project_date' => '2024-12-21',
                'is_featured' => true,
                'content' => '<p><strong>JAKARTA</strong> – Menutup tahun buku 2023–2024 dengan prestasi gemilang, PT Indostorage Solusi Teknologi (member of NashTa Group) berhasil meraih penghargaan bergengsi sebagai <em>Public Sector Partner of The Year FY23</em> dari Hitachi Vantara Indonesia. Penghargaan bergengsi ini diumumkan dalam ajang apresiasi mitra tahunan yang dihadiri oleh ratusan eksekutif puncak dan praktisi teknologi informasi terkemuka se-Indonesia.</p>

<p>Penghargaan ini merupakan bentuk pengakuan resmi Hitachi Vantara terhadap komitmen, kapabilitas teknis luar biasa, serta kontribusi berkelanjutan PT Indostorage Solusi Teknologi dalam mengawal proyek transformasi digital strategis di sektor publik dan instansi pemerintah Republik Indonesia.</p>

<h3 class="text-2xl font-bold text-slate-900 mt-8 mb-4">Dedikasi dalam Menghadirkan Solusi Data Modern bagi Layanan Publik</h3>

<p>Sepanjang tahun berjalan, PT Indostorage dinilai berhasil mengimplementasikan beragam portofolio solusi infrastruktur data enterprise terdepan dari Hitachi Vantara. Solusi tersebut mencakup implementasi sistem penyimpanan berkinerja tinggi (Enterprise Storage Solutions), arsitektur Hybrid Cloud, manajemen data terpadu (Content Platform), hingga ketahanan siber (Cyber Resilience &amp; Disaster Recovery).</p>

<blockquote class="border-l-4 border-red-600 pl-4 py-2 italic text-slate-700 bg-red-50/50 my-6 rounded-r">
    "Penghargaan Public Sector Partner of The Year ini merupakan bukti kerja keras, dedikasi tiada henti, dan profesionalisme seluruh tim PT Indostorage Solusi Teknologi dan NashTa Group. Kami sangat berterima kasih kepada Hitachi Vantara Indonesia atas kepercayaan dan kemitraan erat yang telah terjalin dengan sangat baik," ungkap jajaran direksi PT Indostorage Solusi Teknologi saat menerima trofi penghargaan.
</blockquote>

<h3 class="text-2xl font-bold text-slate-900 mt-8 mb-4">Mendukung Ketahanan dan Kedaulatan Data Nasional</h3>

<p>Digitalisasi di sektor pemerintahan menuntut standar keamanan, kepatuhan regulasi, dan ketersediaan data yang tanpa kompromi (zero downtime). Melalui sinergi teknologi Hitachi Vantara yang dikombinasikan dengan keahlian implementasi lokal dari tim bersertifikat PT Indostorage, berbagai lembaga negara mampu meningkatkan keandalan sistem layanan publik bagi masyarakat luas.</p>

<p>Manajemen PT Indostorage Solusi Teknologi menegaskan bahwa pencapaian ini akan menjadi pendorong semangat untuk terus berinovasi, memperluas jangkauan layanan, serta memperkuat kapabilitas dalam menghadirkan solusi infrastruktur komputasi dan penyimpanan data berstandar dunia bagi kemajuan ekosistem digital Indonesia.</p>',
            ],
            [
                'client_name' => 'Instagram @nashtagroup',
                'project_title' => 'Sinergi NashTa Group, CDT, dan Hitachi Vantara: Menyatukan Ekosistem Solusi IT & Enterprise Data',
                'slug' => 'sinergi-nashta-group-cdt-hitachi-vantara-ekosistem-it',
                'category' => 'Perusahaan',
                'description' => 'Kolaborasi strategis antara NashTa Group, Central Data Technology (CDT), dan Hitachi Vantara untuk menghadirkan solusi teknologi mutakhir, modernisasi infrastruktur data, dan keamanan siber terpadu.',
                'image' => 'images/insights/nashta-hitachi-synergy.jpg',
                'source_url' => 'https://www.instagram.com/p/DRMRp_7Edk2/',
                'project_date' => '2025-11-18',
                'is_featured' => true,
                'content' => '<p><strong>JAKARTA</strong> – Dalam era percepatan komputasi data dan pemanfaatan Artificial Intelligence (AI) yang kian masif di lingkungan korporasi, NashTa Group bersama entitas anak usahanya, PT Indostorage Solusi Teknologi, secara resmi mempererat sinergi strategis bersama PT Central Data Technology (CDT) dan principal global Hitachi Vantara.</p>

<p>Pertemuan kolaborasi ini menjadi momentum penting dalam menyatukan kekuatan ekosistem: kapabilitas penyedia teknologi infrastruktur kelas dunia dari Hitachi Vantara, keandalan distribusi dan dukungan teknis dari CDT sebagai distributor terkemuka, serta kepiawaian integrasi sistem dan solusi implementasi enterprise dari NashTa Group &amp; PT Indostorage Solusi Teknologi.</p>

<h3 class="text-2xl font-bold text-slate-900 mt-8 mb-4">Menjawab Tantangan Modernisasi Pusat Data Enterprise</h3>

<p>Sinergi tiga pihak ini secara khusus memfokuskan pada penyediaan solusi end-to-end yang komprehensif bagi perusahaan berskala menengah hingga enterprise di Indonesia. Fokus area tersebut meliputi:</p>

<ul class="list-disc pl-6 space-y-2 my-4 text-slate-700">
    <li><strong>Modernisasi Data Center &amp; Hybrid Cloud:</strong> Membantu korporasi mentransformasikan arsitektur pusat data tradisional menuju arsitektur cloud hybrid yang lincah, efisien, dan hemat energi.</li>
    <li><strong>Perlindungan Ransomware &amp; Cyber Resilience:</strong> Menghadirkan solusi perlindungan data yang kebal terhadap serangan siber (immutable storage) guna menjamin pemulihan data bisnis secara kilat saat terjadi insiden.</li>
    <li><strong>Optimasi Beban Kerja AI &amp; Big Data:</strong> Menyediakan kapasitas penyimpanan berkecepatan ultra-tinggi yang dirancang khusus untuk memproses volume data masif (petabyte scale) untuk analitik bisnis dan model kecerdasan buatan.</li>
</ul>

<blockquote class="border-l-4 border-red-600 pl-4 py-2 italic text-slate-700 bg-red-50/50 my-6 rounded-r">
    "Kolaborasi erat antara NashTa Group, CDT, dan Hitachi Vantara merupakan wujud komitmen kami untuk selalu memberikan nilai tambah maksimal bagi para pelanggan enterprise kami. Kami percaya, perpaduan teknologi terbaik, distribusi yang solid, dan tim teknis lokal yang bersertifikat internasional adalah kunci keberhasilan transformasi data di Indonesia," jelas perwakilan manajemen NashTa Group.
</blockquote>

<p>Melalui kebersamaan dan sinergi yang kian solid ini, NashTa Group dan PT Indostorage Solusi Teknologi terus membuktikan perannya sebagai mitra strategis tepercaya dalam mendampingi dunia usaha dan instansi publik melangkah maju di tengah era transformasi digital yang dinamis.</p>',
            ],
        ];

        Portfolio::truncate();

        foreach ($portfolios as $portfolio) {
            Portfolio::create($portfolio);
        }
    }
}
