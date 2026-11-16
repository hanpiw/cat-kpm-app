<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Question;
use App\Models\QuestionOption;
use App\Models\QuestionAnswerKey;
use App\Models\User;

class QuestionSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where("role", "admin")->first();
        $adminId = $admin ? $admin->id : null;

        $catKepalangmerahan = Category::where("slug", "kepalangmerahan")->firstOrFail();
        $catHpi = Category::where("slug", "hpi")->firstOrFail();
        $catSaferAccess = Category::where("slug", "safer-access")->orWhere("slug", "server-access")->firstOrFail();

        // Bersihkan data lama jika ada dan reset counter auto-increment
        QuestionAnswerKey::query()->delete();
        QuestionOption::query()->delete();
        Question::query()->delete();

        $driver = \Illuminate\Support\Facades\DB::getDriverName();
        if ($driver === 'sqlite') {
            \Illuminate\Support\Facades\DB::statement("DELETE FROM sqlite_sequence WHERE name IN ('questions', 'question_options', 'question_answer_keys')");
        } elseif ($driver === 'mysql') {
            \Illuminate\Support\Facades\DB::statement("ALTER TABLE question_options AUTO_INCREMENT = 1");
            \Illuminate\Support\Facades\DB::statement("ALTER TABLE questions AUTO_INCREMENT = 1");
        }

        $data = [
            // ==========================================
            // KEPALANGMERAHAN (20 Soal, No 1 - 20)
            // Sumber: MATERI_KEPALANGMERAHAN.pdf
            // ==========================================
            [
                "category_id" => $catKepalangmerahan->id,
                "question_text" => "Perang Krimea terjadi pada tahun 1853–1856 yang melibatkan pertempuran antara...",
                "options" => [
                    "Kekaisaran Rusia melawan sekutu (Prancis, Britania Raya, Kerajaan Sardinia, dan Kesultanan Utsmaniyah)",
                    "Prancis melawan Kekaisaran Austria",
                    "Prusia melawan Kekaisaran Rusia dan Britania Raya",
                    "Kekaisaran Romawi Suci melawan Kesultanan Utsmaniyah"
                ],
                "correct_index" => 0,
            ],
            [
                "category_id" => $catKepalangmerahan->id,
                "question_text" => "Siapakah tokoh pelopor keperawatan modern yang dikenal dengan julukan 'The Lady with The Lamp' atas jasanya merawat prajurit pada Perang Krimea?",
                "options" => [
                    "Clara Barton",
                    "Elizabeth Blackwell",
                    "Florence Nightingale",
                    "Mother Teresa"
                ],
                "correct_index" => 2,
            ],
            [
                "category_id" => $catKepalangmerahan->id,
                "question_text" => "Tanggal berapakah hari lahir Florence Nightingale yang kemudian ditetapkan dan diperingati sebagai Hari Perawat Sedunia?",
                "options" => [
                    "8 Mei",
                    "12 Mei",
                    "24 Juni",
                    "17 September"
                ],
                "correct_index" => 1,
            ],
            [
                "category_id" => $catKepalangmerahan->id,
                "question_text" => "Di manakah sekolah perawat pertama yang didirikan oleh Florence Nightingale menggunakan dana bantuan Dana Nightingale?",
                "options" => [
                    "Geneva General Hospital di Swiss",
                    "St. Thomas Hospital di London",
                    "Hotel-Dieu Hospital di Paris",
                    "Charite Hospital di Berlin"
                ],
                "correct_index" => 1,
            ],
            [
                "category_id" => $catKepalangmerahan->id,
                "question_text" => "Buku pedoman keperawatan karya Florence Nightingale yang terbit pada tahun 1860 dan dijadikan kurikulum sekolah perawat berjudul...",
                "options" => [
                    "A Memory of Solferino",
                    "Principles of Nursing",
                    "Notes on Nursing (Catatan Tentang Perawatan)",
                    "The Art of Healing"
                ],
                "correct_index" => 2,
            ],
            [
                "category_id" => $catKepalangmerahan->id,
                "question_text" => "Pertempuran Solferino yang menjadi peristiwa penting lahirnya gerakan kepalangmerahan berlangsung pada tanggal...",
                "options" => [
                    "8 Mei 1828",
                    "24 Juni 1859",
                    "17 Februari 1863",
                    "22 Agustus 1864"
                ],
                "correct_index" => 1,
            ],
            [
                "category_id" => $catKepalangmerahan->id,
                "question_text" => "Pertempuran Solferino terjadi di kota Solferino, provinsi Lombardia (Italia Utara), yang mempertemukan pasukan perang antara...",
                "options" => [
                    "Prancis melawan Austria",
                    "Rusia melawan Britania Raya",
                    "Italia melawan Kesultanan Utsmaniyah",
                    "Jerman melawan Prancis"
                ],
                "correct_index" => 0,
            ],
            [
                "category_id" => $catKepalangmerahan->id,
                "question_text" => "Siapakah pengusaha berkebangsaan Swiss yang menyaksikan langsung penderitaan puluhan ribu prajurit di medan pertempuran Solferino?",
                "options" => [
                    "Gustave Moynier",
                    "Jean Henry Dunant",
                    "Guillaume-Henri Dufour",
                    "Henry Davison"
                ],
                "correct_index" => 1,
            ],
            [
                "category_id" => $catKepalangmerahan->id,
                "question_text" => "Kalimat atau slogan terkenal yang diserukan Jean Henry Dunant bersama penduduk setempat saat menolong seluruh korban tanpa membedakan kawan maupun lawan adalah...",
                "options" => [
                    "Inter Arma Caritas",
                    "Per Humanitatem ad Pacem",
                    "Siamo Tutti Fratelli",
                    "Veni Vidi Vici"
                ],
                "correct_index" => 2,
            ],
            [
                "category_id" => $catKepalangmerahan->id,
                "question_text" => "Buku karya Jean Henry Dunant yang terbit pada tahun 1862 dan memuat pengalamannya serta gagasan kemanusiaan berjudul...",
                "options" => [
                    "Notes on Nursing",
                    "Un Souvenir de Solferino (Kenangan dari Solferino)",
                    "The Red Cross Movement",
                    "Humanity in Warfare"
                ],
                "correct_index" => 1,
            ],
            [
                "category_id" => $catKepalangmerahan->id,
                "question_text" => "Dua gagasan utama yang diajukan oleh Jean Henry Dunant dalam bukunya Un Souvenir de Solferino adalah...",
                "options" => [
                    "Membentuk perhimpunan bantuan sukarela di setiap negara pada masa damai dan membentuk perjanjian internasional perlindungan korban perang",
                    "Menghapus dinas militer wajib dan melarang seluruh persenjataan modern",
                    "Mendirikan rumah sakit militer tetap di Jenewa dan mengganti seluruh sistem medis negara",
                    "Membentuk pasukan penjaga perdamaian dunia dan memungut pajak perang internasional"
                ],
                "correct_index" => 0,
            ],
            [
                "category_id" => $catKepalangmerahan->id,
                "question_text" => "Berapakah jumlah anggota komite awal bentukan GPWS (Geneva Society for Public Welfare) yang memperjuangkan gagasan Henry Dunant hingga dikenal sebagai 'Komite Lima'?",
                "options" => [
                    "3 orang",
                    "4 orang",
                    "5 orang",
                    "7 orang"
                ],
                "correct_index" => 2,
            ],
            [
                "category_id" => $catKepalangmerahan->id,
                "question_text" => "Siapakah jenderal yang ditunjuk sebagai ketua dalam Komite Tetap Internasional untuk Pertolongan Prajurit yang Terluka pada 17 Februari 1863?",
                "options" => [
                    "Jenderal Guillaume-Henri Dufour",
                    "Gustave Moynier",
                    "Dr. Louis Appia",
                    "Dr. Theodore Maunoir"
                ],
                "correct_index" => 0,
            ],
            [
                "category_id" => $catKepalangmerahan->id,
                "question_text" => "Pada konferensi internasional di Paris tahun 1867, sebutan resmi apakah yang mulai diperkenalkan dan disepakati untuk lembaga kemanusiaan internasional tersebut?",
                "options" => [
                    "International Relief League",
                    "Palang Merah Internasional",
                    "Liga Bangsa-Bangsa",
                    "United Nations Humanitarian Board"
                ],
                "correct_index" => 1,
            ],
            [
                "category_id" => $catKepalangmerahan->id,
                "question_text" => "Tokoh yang memprakarsai berdirinya Federasi Palang Merah (Liga Perhimpunan Nasional Palang Merah / IFRC) pada 5 Mei 1919 di Paris adalah...",
                "options" => [
                    "Jean Henry Dunant",
                    "Gustave Moynier",
                    "Henry Davison",
                    "Dr. Buntaran Martoatmodjo"
                ],
                "correct_index" => 2,
            ],
            [
                "category_id" => $catKepalangmerahan->id,
                "question_text" => "Berdasarkan Statuta yang disahkan pada Konferensi Internasional tahun 1928 di Den Haag, tiga komponen Gerakan Internasional Palang Merah dan Bulan Sabit Merah adalah...",
                "options" => [
                    "ICRC, IFRC, dan Perhimpunan-Perhimpunan Nasional (PM/BSM)",
                    "PBB, WHO, dan UNICEF",
                    "Mahkamah Internasional, ICRC, dan UNESCO",
                    "Kementerian Sosial, PMI, dan BASARNAS"
                ],
                "correct_index" => 0,
            ],
            [
                "category_id" => $catKepalangmerahan->id,
                "question_text" => "Sebelum lambang universal diadopsi, kesatuan medis militer memiliki tanda pengenal berbeda di Eropa; Austria menggunakan warna kuning, Italia putih, dan Prancis berwarna...",
                "options" => [
                    "Biru",
                    "Hijau",
                    "Hitam",
                    "Merah"
                ],
                "correct_index" => 3,
            ],
            [
                "category_id" => $catKepalangmerahan->id,
                "question_text" => "Lambang Palang Merah di atas dasar putih yang diadopsi pada Konferensi Jenewa 1863 dan 1864 dibuat sebagai penghormatan terhadap negara Swiss dengan bentuk...",
                "options" => [
                    "Mengikuti lambang kerajaan Inggris",
                    "Kebalikan warna dari bendera nasional Swiss",
                    "Gabungan bendera Prancis dan Austria",
                    "Simbol keagamaan abad pertengahan"
                ],
                "correct_index" => 1,
            ],
            [
                "category_id" => $catKepalangmerahan->id,
                "question_text" => "Lambang Bulan Sabit Merah pertama kali digunakan dan diajukan oleh Kesultanan Ottoman dalam peristiwa...",
                "options" => [
                    "Pertempuran Solferino 1859",
                    "Perang Balkan 1876",
                    "Perang Krimea 1853",
                    "Konferensi Jenewa 1949"
                ],
                "correct_index" => 1,
            ],
            [
                "category_id" => $catKepalangmerahan->id,
                "question_text" => "Tujuh Prinsip Dasar Gerakan Palang Merah dan Bulan Sabit Merah (Wina 1965) dikelompokkan ke dalam tiga kategori, yaitu...",
                "options" => [
                    "Prinsip Substantif (Utama), Derivatif (Turunan), dan Organis",
                    "Prinsip Dasar, Prinsip Tambahan, dan Prinsip Khusus",
                    "Prinsip Militer, Sipil, dan Medis",
                    "Prinsip Internasional, Regional, dan Nasional"
                ],
                "correct_index" => 0,
            ],

            // ==========================================
            // HPI (15 Soal, No 21 - 35)
            // Sumber: MATERI_HPI.pdf & MATERI_HPI_2.pdf
            // ==========================================
            [
                "category_id" => $catHpi->id,
                "question_text" => "Hukum Perikemanusiaan Internasional (HPI) adalah cabang hukum internasional yang bertujuan untuk...",
                "options" => [
                    "Menentukan pihak yang memenangkan pertempuran",
                    "Membatasi akibat pertikaian bersenjata, melindungi korban perang, serta membatasi sarana dan metode berperang",
                    "Menghapus keberadaan angkatan militer di setiap negara berdaulat",
                    "Mengatur urusan perdagangan antarnegara di masa damai"
                ],
                "correct_index" => 1,
            ],
            [
                "category_id" => $catHpi->id,
                "question_text" => "Di lingkungan Palang Merah Indonesia dan internasional, istilah lain yang sepadan dengan Hukum Perikemanusiaan Internasional adalah...",
                "options" => [
                    "Hukum Pidana Internasional dan Hukum Dagang",
                    "Hukum Perang (Law of War) dan Hukum Konflik Bersenjata (Law of Armed Conflict)",
                    "Hukum Tata Negara Darurat dan Hukum Agraria",
                    "Hukum Laut Internasional dan Hukum Angkasa"
                ],
                "correct_index" => 1,
            ],
            [
                "category_id" => $catHpi->id,
                "question_text" => "Konvensi Jenewa I tanggal 12 Agustus 1949 memberikan perlindungan hukum khusus kepada...",
                "options" => [
                    "Anggota angkatan bersenjata di darat yang terluka dan sakit, serta petugas medis dan rohani",
                    "Tawanan perang di kamp tahanan militer",
                    "Penduduk sipil yang berada di wilayah pendudukan musuh",
                    "Pasukan angkatan laut yang mengalami kapal karam di lautan bebas"
                ],
                "correct_index" => 0,
            ],
            [
                "category_id" => $catHpi->id,
                "question_text" => "Perlindungan bagi korban, orang sakit, personel kesehatan, serta korban kapal karam dari angkatan bersenjata di laut diatur dalam...",
                "options" => [
                    "Konvensi Jenewa I tahun 1949",
                    "Konvensi Jenewa II tahun 1949",
                    "Konvensi Jenewa III tahun 1949",
                    "Konvensi Jenewa IV tahun 1949"
                ],
                "correct_index" => 1,
            ],
            [
                "category_id" => $catHpi->id,
                "question_text" => "Ketentuan komprehensif mengenai perlakuan manusiawi, fasilitas tempat tinggal, makanan, serta perlindungan bagi tawanan perang diatur dalam...",
                "options" => [
                    "Konvensi Den Haag 1907",
                    "Konvensi Jenewa III tahun 1949",
                    "Protokol Tambahan II tahun 1977",
                    "Statuta Roma 1998"
                ],
                "correct_index" => 1,
            ],
            [
                "category_id" => $catHpi->id,
                "question_text" => "Konvensi Jenewa IV tahun 1949 berfokus pada perlindungan terhadap...",
                "options" => [
                    "Senjata dan amunisi militer",
                    "Pasukan infantri dan kavaleri tempur",
                    "Penduduk sipil di waktu perang dan di wilayah pendudukan",
                    "Awak pesawat tempur udara"
                ],
                "correct_index" => 2,
            ],
            [
                "category_id" => $catHpi->id,
                "question_text" => "Protokol Tambahan I tahun 1977 pada Konvensi Jenewa 1949 mengatur tentang perlindungan korban dalam...",
                "options" => [
                    "Pertikaian bersenjata internasional (international armed conflict)",
                    "Kerusuhan demonstrasi sipil dalam negeri",
                    "Aksi kriminalitas terisolasi",
                    "Konflik perbatasan antarprovinsi"
                ],
                "correct_index" => 0,
            ],
            [
                "category_id" => $catHpi->id,
                "question_text" => "Protokol Tambahan II tahun 1977 secara spesifik dirancang untuk diterapkan pada situasi...",
                "options" => [
                    "Pertikaian bersenjata internasional antarnegara",
                    "Pertikaian bersenjata non-internasional (internal di dalam satu wilayah negara)",
                    "Operasi militer gabungan pasukan PBB",
                    "Ekspedisi eksplorasi laut lepas"
                ],
                "correct_index" => 1,
            ],
            [
                "category_id" => $catHpi->id,
                "question_text" => "Protokol Tambahan III tahun 2005 mengesahkan lambang pelindung tambahan dalam Gerakan Palang Merah dan Bulan Sabit Merah, yaitu...",
                "options" => [
                    "Lambang Singa dan Matahari Merah",
                    "Lambang Kristal Merah di atas dasar putih",
                    "Lambang Merpati Putih",
                    "Lambang Perisai Biru"
                ],
                "correct_index" => 1,
            ],
            [
                "category_id" => $catHpi->id,
                "question_text" => "Prinsip fundamental HPI yang mewajibkan pihak berkonflik membedakan kombatan dari penduduk sipil serta sasaran militer dari objek sipil disebut...",
                "options" => [
                    "Prinsip Kemanusiaan",
                    "Prinsip Proporsionalitas",
                    "Prinsip Pembedaan (Distinction)",
                    "Prinsip Kesatriaan"
                ],
                "correct_index" => 2,
            ],
            [
                "category_id" => $catHpi->id,
                "question_text" => "Prinsip Pembatasan (Limitation) dalam HPI menegaskan bahwa...",
                "options" => [
                    "Jumlah prajurit yang ikut perang harus dibatasi paling banyak seribu orang",
                    "Hak para pihak bertikai untuk memilih sarana dan cara berperang tidaklah tak terbatas",
                    "Hanya negara anggota tetap Dewan Keamanan PBB yang boleh berperang",
                    "Bantuan medis hanya boleh diberikan pada siang hari"
                ],
                "correct_index" => 1,
            ],
            [
                "category_id" => $catHpi->id,
                "question_text" => "Penggunaan lambang perlindungan Palang Merah atau pengibaran bendera putih tanda menyerah sebagai tipu muslihat untuk menyerang musuh dilarang oleh HPI berdasarkan prinsip...",
                "options" => [
                    "Prinsip Kesatriaan (Chivalry)",
                    "Prinsip Kepentingan Militer",
                    "Prinsip Kesemestaan",
                    "Prinsip Kemandirian"
                ],
                "correct_index" => 0,
            ],
            [
                "category_id" => $catHpi->id,
                "question_text" => "Kapan Hukum Perikemanusiaan Internasional (HPI) mulai berlaku?",
                "options" => [
                    "Berlaku setiap saat baik masa damai maupun masa perang",
                    "Hanya berlaku pada saat suatu konflik bersenjata dimulai",
                    "Berlaku saat pemilihan umum presiden berlangsung",
                    "Hanya berlaku setelah ada putusan pengadilan internasional"
                ],
                "correct_index" => 1,
            ],
            [
                "category_id" => $catHpi->id,
                "question_text" => "Salah satu perbedaan pokok antara HPI dan Hak Asasi Manusia (HAM) menurut materi adalah...",
                "options" => [
                    "HPI berlaku dalam situasi sengketa bersenjata, sedangkan HAM melindungi individu setiap saat (masa damai maupun perang)",
                    "HPI dibuat oleh PBB sedangkan HAM dibuat oleh Palang Merah",
                    "HAM hanya berlaku untuk kombatan tentara sedangkan HPI berlaku untuk pejabat negara",
                    "HPI melarang seluruh jenis peradilan militer sedangkan HAM mewajibkannya"
                ],
                "correct_index" => 0,
            ],
            [
                "category_id" => $catHpi->id,
                "question_text" => "Keikutsertaan Pemerintah Republik Indonesia dalam Konvensi-Konvensi Jenewa 12 Agustus 1949 disahkan melalui dasar hukum nasional berupa...",
                "options" => [
                    "Undang-Undang No. 59 Tahun 1958",
                    "UUD 1945 Pasal 33",
                    "Peraturan Pemerintah No. 10 Tahun 1970",
                    "Instruksi Presiden No. 5 Tahun 1985"
                ],
                "correct_index" => 0,
            ],

            // ==========================================
            // SAFER ACCESS (15 Soal, No 36 - 50)
            // Sumber: MATERI_SAFER ACCESS.pdf
            // ==========================================
            [
                "category_id" => $catSaferAccess->id,
                "question_text" => "Apakah yang dimaksud dengan Safer Access (Akses Lebih Aman) menurut pedoman PMI?",
                "options" => [
                    "Kerangka kerja yang disusun agar PMI dapat memiliki akses yang lebih baik terhadap populasi terdampak dan dapat bekerja lebih aman dalam situasi bencana dan konflik",
                    "Sistem keamanan kata sandi dan hak akses jaringan server komputer",
                    "Standar operasional prosedur pengamanan gedung markas pusat dari kebakaran",
                    "Kebijakan pembatasan relawan perempuan dalam kegiatan operasional lapangan"
                ],
                "correct_index" => 0,
            ],
            [
                "category_id" => $catSaferAccess->id,
                "question_text" => "Kode Perilaku (Code of Conduct) dalam kegiatan bantuan kemanusiaan merupakan rumusan kesepakatan antara berapa badan kemanusiaan internasional?",
                "options" => [
                    "3 badan kemanusiaan internasional",
                    "5 badan kemanusiaan internasional",
                    "7 badan kemanusiaan internasional",
                    "12 badan kemanusiaan internasional"
                ],
                "correct_index" => 2,
            ],
            [
                "category_id" => $catSaferAccess->id,
                "question_text" => "Code of Conduct untuk operasi bantuan bencana dan kemanusiaan terdiri atas berapa prinsip dasar dan annex?",
                "options" => [
                    "5 prinsip dasar dan 1 annex",
                    "7 prinsip dasar dan 2 annex",
                    "10 prinsip dasar dan 3 annex",
                    "15 prinsip dasar dan 5 annex"
                ],
                "correct_index" => 2,
            ],
            [
                "category_id" => $catSaferAccess->id,
                "question_text" => "Prinsip dasar nomor 1 dalam Code of Conduct menyatakan bahwa...",
                "options" => [
                    "Kewajiban kemanusiaan adalah prioritas utama (The humanitarian imperative comes first)",
                    "Bantuan kemanusiaan harus menguntungkan pihak donor",
                    "Organisasi kemanusiaan wajib mengikuti arahan partai politik penguasa",
                    "Seluruh bantuan harus dibagikan dalam bentuk uang tunai"
                ],
                "correct_index" => 0,
            ],
            [
                "category_id" => $catSaferAccess->id,
                "question_text" => "Berdasarkan Code of Conduct, bantuan kemanusiaan diberikan tanpa membedakan ras, agama, atau kebangsaan, dan semata-mata diperhitungkan berdasarkan...",
                "options" => [
                    "Kedekatan hubungan kekerabatan",
                    "Tingkat popularitas daerah bencana di media massa",
                    "Kebutuhan korban semata secara proporsional",
                    "Jumlah donasi yang disetor ke kas negara"
                ],
                "correct_index" => 2,
            ],
            [
                "category_id" => $catSaferAccess->id,
                "question_text" => "Berapakah jumlah pilar utama yang menyusun kerangka kerja Safer Access bagi PMI?",
                "options" => [
                    "4 Pilar",
                    "5 Pilar",
                    "7 Pilar",
                    "10 Pilar"
                ],
                "correct_index" => 2,
            ],
            [
                "category_id" => $catSaferAccess->id,
                "question_text" => "Pada pilar pertama Safer Access, yaitu 'Penerimaan terhadap Organisasi', hal mendasar yang harus dipastikan adalah...",
                "options" => [
                    "PMI harus dipandang netral, independen, mandiri, dan lambangnya dihormati oleh semua pihak",
                    "PMI harus berafiliasi dengan salah satu kelompok militer terkuat",
                    "Seluruh relawan harus mengenakan seragam militer bersenjata",
                    "Markas PMI tidak boleh menerima bantuan donor luar negeri"
                ],
                "correct_index" => 0,
            ],
            [
                "category_id" => $catSaferAccess->id,
                "question_text" => "Mengapa pilar 'Penerimaan terhadap Individu dan Tingkah Laku Pribadi' sangat ditekankan dalam Safer Access?",
                "options" => [
                    "Karena anggota relawan berhak bertindak bebas tanpa memikirkan organisasi",
                    "Karena tingkah laku seseorang dapat berpengaruh langsung terhadap citra umum PMI dan Gerakan",
                    "Untuk memastikan seluruh relawan memiliki keyakinan politik yang seragam",
                    "Agar sukarelawan dapat terlibat aktif dalam perdebatan partisan di lapangan"
                ],
                "correct_index" => 1,
            ],
            [
                "category_id" => $catSaferAccess->id,
                "question_text" => "Pada pilar 'Identifikasi' Safer Access, langkah penting dalam melindungi sukarelawan dan aset PMI di lapangan adalah...",
                "options" => [
                    "Menyembunyikan seluruh tanda pengenal agar tidak diketahui umum",
                    "Penggunaan lambang Palang Merah secara tepat sebagai tanda pengenal dan tanda perlindungan serta membawa kartu pengenal pribadi",
                    "Mengganti lambang Palang Merah dengan bendera partai lokal",
                    "Memasang senjata api di setiap kendaraan ambulans"
                ],
                "correct_index" => 1,
            ],
            [
                "category_id" => $catSaferAccess->id,
                "question_text" => "Dalam pilar 'Komunikasi Internal', aliran informasi di lingkungan Gerakan Palang Merah hendaknya memiliki empat sifat, yaitu...",
                "options" => [
                    "Cepat, akurat, terpercaya, dan mengalir",
                    "Rahasia, tertutup, lambat, dan terbatas",
                    "Bersifat komersial, berbayar, bebas, dan spekulatif",
                    "Provokatif, persuasif, politis, dan sensasional"
                ],
                "correct_index" => 0,
            ],
            [
                "category_id" => $catSaferAccess->id,
                "question_text" => "Dalam pilar 'Komunikasi Eksternal', peraturan emas (golden rule) yang wajib dipatuhi oleh seluruh anggota Palang Merah adalah...",
                "options" => [
                    "Menyampaikan opini pribadi kepada media massa tentang pihak yang bersalah",
                    "Menjaga ketidak-memihakan agar tidak menimbulkan citra bahwa Gerakan berpihak atau diperalat propaganda",
                    "Menjual dokumentasi korban konflik kepada kantor berita asing",
                    "Membela salah satu pihak yang bertikai demi mendapatkan dana operasional"
                ],
                "correct_index" => 1,
            ],
            [
                "category_id" => $catSaferAccess->id,
                "question_text" => "Terkait pilar 'Peraturan Keamanan' (Security Rules) dalam Safer Access, ketentuan yang harus dipenuhi adalah...",
                "options" => [
                    "Peraturan bersifat lisan dan tidak perlu ada dokumen tertulis",
                    "Peraturan keamanan harus ditandatangani setiap anggota, diawasi pelaksanaannya, dan selalu diperbarui sesuai perkembangan situasi",
                    "Peraturan dibuat sekali untuk selamanya dan tidak boleh diubah",
                    "Peraturan keamanan hanya berlaku bagi staf senior dan tidak berlaku bagi relawan lapangan"
                ],
                "correct_index" => 1,
            ],
            [
                "category_id" => $catSaferAccess->id,
                "question_text" => "Komponen penting yang termasuk dalam pilar 'Tindakan Perlindungan' pada kerangka kerja Safer Access adalah...",
                "options" => [
                    "Pengadaan senjata api ringan untuk regu penolong",
                    "Tindakan perlindungan aktif/pasif, manajemen stres, dan penyediaan asuransi bagi personel",
                    "Membangun bunker perlindungan permanen anti-nuklir di setiap desa",
                    "Menolak masuk ke lokasi konflik apa pun keadaannya"
                ],
                "correct_index" => 1,
            ],
            [
                "category_id" => $catSaferAccess->id,
                "question_text" => "Pengesahan dan pengakuan Perhimpunan Nasional Palang Merah Indonesia oleh Pemerintah Republik Indonesia tertuang dalam...",
                "options" => [
                    "Keppres RI No. 25 Tahun 1950",
                    "Keppres RI No. 100 Tahun 1999",
                    "UU No. 1 Tahun 1945",
                    "Perpu No. 5 Tahun 2004"
                ],
                "correct_index" => 0,
            ],
            [
                "category_id" => $catSaferAccess->id,
                "question_text" => "Tugas pokok dan pemberian mandat kemanusiaan kepada PMI pada waktu terjadi bencana dan peperangan diatur dalam...",
                "options" => [
                    "Keppres RI No. 246 Tahun 1963",
                    "UU Ketetapan MPR No. 2 Tahun 1980",
                    "Peraturan Menteri Kesehatan No. 12 Tahun 1990",
                    "SK Panglima ABRI No. 4 Tahun 1975"
                ],
                "correct_index" => 0,
            ],

            // ==========================================
            // KEPALANGMERAHAN (20 Soal Baru, No 51 - 70)
            // Sumber: MATERI_KEPALANGMERAHAN.pdf
            // ==========================================
            [
                "category_id" => $catKepalangmerahan->id,
                "question_text" => 'Florence Nightingale meninggal dunia pada tanggal 13 Agustus 1910 pada usia 90 tahun dan dimakamkan di...',
                "options" => [
                    'Katedral Westminster Abbey di London',
                    'Gereja St. Margaret di East Wellow, Hampshire, Inggris',
                    'Pemakaman Père Lachaise di Paris',
                    'Katedral St. Paul di London'
                ],
                "correct_index" => 1,
            ],
            [
                "category_id" => $catKepalangmerahan->id,
                "question_text" => 'Pada tahun 1869, Florence Nightingale bersama tokoh medis wanita ternama mendirikan Universitas Medis Wanita. Tokoh tersebut adalah...',
                "options" => [
                    'Elizabeth Blackwell',
                    'Clara Barton',
                    'Marie Curie',
                    'Dorothea Dix'
                ],
                "correct_index" => 0,
            ],
            [
                "category_id" => $catKepalangmerahan->id,
                "question_text" => 'Jean Henry Dunant, tokoh perintis Gerakan Palang Merah Internasional, lahir di kota Jenewa, Swiss pada tanggal...',
                "options" => [
                    '24 Juni 1859',
                    '8 Mei 1828',
                    '17 Februari 1863',
                    '29 Oktober 1863'
                ],
                "correct_index" => 1,
            ],
            [
                "category_id" => $catKepalangmerahan->id,
                "question_text" => 'Siapakah nama kedua orang tua dari Jean Henry Dunant?',
                "options" => [
                    'Jean-Jacques Dunant dan Antoinette Dunant-Colladon',
                    'William Dunant dan Frances Nightingale',
                    'Gustave Dunant dan Elizabeth Colladon',
                    'Henry Dufour dan Marguerite Moynier'
                ],
                "correct_index" => 0,
            ],
            [
                "category_id" => $catKepalangmerahan->id,
                "question_text" => 'Jean Henry Dunant wafat pada tanggal 30 Oktober 1910 dan dimakamkan di kota...',
                "options" => [
                    'Jenewa, Swiss',
                    'Zurich, Swiss',
                    'Heiden, Swiss',
                    'Paris, Prancis'
                ],
                "correct_index" => 2,
            ],
            [
                "category_id" => $catKepalangmerahan->id,
                "question_text" => 'Dalam perjalanan bisnisnya pada Juni 1859, Jean Henry Dunant melintasi Solferino dengan tujuan utama untuk menemui seorang pemimpin negara, yaitu...',
                "options" => [
                    'Kaisar Franz Joseph I dari Austria',
                    'Kaisar Napoleon III dari Prancis',
                    'Ratu Victoria dari Britania Raya',
                    'Raja Victor Emmanuel II dari Kerajaan Sardinia'
                ],
                "correct_index" => 1,
            ],
            [
                "category_id" => $catKepalangmerahan->id,
                "question_text" => "Slogan kemanusiaan 'Tutti Fratelli' (Kita semua bersaudara) dicetuskan oleh kaum perempuan di kota dekat Solferino saat merawat seluruh korban luka tanpa membedakan pihak, yaitu di...",
                "options" => [
                    'Castiglione delle Stiviere',
                    'San Martino',
                    'Lombardia',
                    'Verona'
                ],
                "correct_index" => 0,
            ],
            [
                "category_id" => $catKepalangmerahan->id,
                "question_text" => "Berapa banyak eksemplar buku 'Un Souvenir de Solferino' karya Henry Dunant yang dicetak pertama kali pada tahun 1862 atas biayanya sendiri?",
                "options" => [
                    '500 eksemplar',
                    '1.000 eksemplar',
                    '1.600 eksemplar',
                    '5.000 eksemplar'
                ],
                "correct_index" => 2,
            ],
            [
                "category_id" => $catKepalangmerahan->id,
                "question_text" => 'Presiden Geneva Society for Public Welfare (GPWS) yang berprofesi sebagai ahli hukum dan mengangkat ide Dunant dalam pertemuan 9 Februari 1863 adalah...',
                "options" => [
                    'Dr. Louis Appia',
                    'Dr. Theodore Maunoir',
                    'Gustave Moynier',
                    'Jenderal Guillaume-Henri Dufour'
                ],
                "correct_index" => 2,
            ],
            [
                "category_id" => $catKepalangmerahan->id,
                "question_text" => "Meskipun Henry Dunant bukan anggota resmi GPWS, dalam susunan 'Komite Lima' ia dipercaya mengemban jabatan sebagai...",
                "options" => [
                    'Ketua Komite',
                    'Sekretaris Komite',
                    'Bendahara Komite',
                    'Penasihat Operasional Medis'
                ],
                "correct_index" => 1,
            ],
            [
                "category_id" => $catKepalangmerahan->id,
                "question_text" => "Berikut ini adalah tokoh-tokoh yang termasuk dalam 'Komite Lima' bentukan Februari 1863 di Jenewa, KECUALI...",
                "options" => [
                    'Gustave Moynier dan Dr. Louis Appia',
                    'Dr. Theodore Maunoir dan Henry Dunant',
                    'Jenderal Guillaume-Henri Dufour',
                    'Henry Davison dan Clara Barton'
                ],
                "correct_index" => 3,
            ],
            [
                "category_id" => $catKepalangmerahan->id,
                "question_text" => 'Di manakah kantor pusat Federasi Internasional Perhimpunan Palang Merah dan Bulan Sabit Merah (IFRC) berkedudukan?',
                "options" => [
                    'Paris, Prancis',
                    'New York, Amerika Serikat',
                    'Jenewa, Swiss',
                    'Den Haag, Belanda'
                ],
                "correct_index" => 2,
            ],
            [
                "category_id" => $catKepalangmerahan->id,
                "question_text" => 'Berapakah jumlah anggota Dewan Eksekutif Komite Internasional Palang Merah (ICRC) yang seluruhnya berstatus warga negara Swiss?',
                "options" => [
                    '5 orang',
                    '12 orang',
                    '25 orang',
                    '50 orang'
                ],
                "correct_index" => 2,
            ],
            [
                "category_id" => $catKepalangmerahan->id,
                "question_text" => 'Lambang Singa dan Matahari Merah pernah diakui dalam Konvensi Jenewa 1949 sebagai lambang pembeda resmi yang dipilih dan digunakan oleh negara...',
                "options" => [
                    'Kesultanan Utsmaniyah (Turki)',
                    'Kekaisaran Persia (Iran)',
                    'Kerajaan Mesir',
                    'Kekaisaran Ethiopia'
                ],
                "correct_index" => 1,
            ],
            [
                "category_id" => $catKepalangmerahan->id,
                "question_text" => 'Berdasarkan Konvensi Jenewa dan pedoman kepalangmerahan, lambang Palang Merah memiliki dua fungsi pokok, yaitu...',
                "options" => [
                    'Sebagai tanda ornamen dan tanda perniagaan medis',
                    'Sebagai tanda pengenal (identitas) dan sebagai tanda pelindung',
                    'Sebagai tanda wilayah kedaulatan dan tanda paspor darurat',
                    'Sebagai tanda atribut seragam dinas militer semata'
                ],
                "correct_index" => 1,
            ],
            [
                "category_id" => $catKepalangmerahan->id,
                "question_text" => 'Ciri khas penggunaan lambang Palang Merah sebagai tanda pengenal pada masa damai adalah...',
                "options" => [
                    'Dipasang dengan ukuran raksasa di atap markas tentara',
                    'Berukuran relatif kecil, menunjukkan identitas personel atau kepemilikan aset/fasilitas Gerakan',
                    'Dipasang pada senjata laras panjang petugas ambulans',
                    'Harus disandingkan dengan lambang partai politik setempat'
                ],
                "correct_index" => 1,
            ],
            [
                "category_id" => $catKepalangmerahan->id,
                "question_text" => 'Penyalahgunaan lambang kepalangmerahan yang berupa penggunaan warna dan bentuk yang mirip serta disertai penambahan tulisan atau gambar lain disebut...',
                "options" => [
                    'Peniruan (imitation)',
                    'Penggunaan tidak tepat (usurpation)',
                    'Pelanggaran berat atau perbuatan curang (perfidy)',
                    'Pelanggaran hak cipta komersial'
                ],
                "correct_index" => 0,
            ],
            [
                "category_id" => $catKepalangmerahan->id,
                "question_text" => 'Tindakan menggunakan lambang Palang Merah di masa perang untuk melindungi personel kombatan militer atau menyamarkan perlengkapan perang dikategorikan sebagai...',
                "options" => [
                    'Peniruan lambang (imitation)',
                    'Pelanggaran berat atau perbuatan curang (perfidy)',
                    'Hak imunitas tempur kesatuan medis',
                    'Tindakan penyelamatan administratif'
                ],
                "correct_index" => 1,
            ],
            [
                "category_id" => $catKepalangmerahan->id,
                "question_text" => 'Payung hukum nasional Republik Indonesia yang mengatur tentang penyelenggaraan Kepalangmerahan serta penggunaan dan perlindungan lambang adalah...',
                "options" => [
                    'Undang-Undang Nomor 1 Tahun 2018',
                    'Undang-Undang Nomor 24 Tahun 2007',
                    'Undang-Undang Nomor 36 Tahun 2009',
                    'Undang-Undang Nomor 23 Tahun 2014'
                ],
                "correct_index" => 0,
            ],
            [
                "category_id" => $catKepalangmerahan->id,
                "question_text" => 'Prinsip Dasar yang menegaskan bahwa di dalam suatu negara hanya boleh ada satu Perhimpunan Palang Merah atau Bulan Sabit Merah yang terbuka untuk semua orang adalah prinsip...',
                "options" => [
                    'Kemanusiaan (Humanity)',
                    'Kemandirian (Independence)',
                    'Kesatuan (Unity)',
                    'Kesemestaan (Universality)'
                ],
                "correct_index" => 2,
            ],

            // ==========================================
            // HPI (15 Soal Baru, No 71 - 85)
            // Sumber: MATERI_HPI.pdf & MATERI_HPI_2.pdf
            // ==========================================
            [
                "category_id" => $catHpi->id,
                "question_text" => 'Cabang Hukum Perikemanusiaan Internasional yang secara khusus dibentuk untuk melindungi personel militer yang tidak lagi bertempur serta penduduk sipil yang tidak terlibat aktif dalam sengketa disebut...',
                "options" => [
                    'Hukum Den Haag',
                    'Hukum Jenewa (Hukum Humaniter)',
                    'Hukum Laut Internasional',
                    'Hukum Nuremberg'
                ],
                "correct_index" => 1,
            ],
            [
                "category_id" => $catHpi->id,
                "question_text" => 'Cabang Hukum Perikemanusiaan Internasional yang menentukan hak dan kewajiban pihak bertikai dalam melaksanakan operasi militer serta membatasi cara dan sarana penyerangan adalah...',
                "options" => [
                    'Hukum Jenewa',
                    'Hukum Den Haag (Hukum Perang)',
                    'Hukum Pengungsi Jenewa',
                    'Piagam Mahkamah Internasional'
                ],
                "correct_index" => 1,
            ],
            [
                "category_id" => $catHpi->id,
                "question_text" => 'Pemisahan antara Hukum Jenewa dan Hukum Den Haag kini tinggal bernilai sejarah dan edukasi setelah kedua cabang tersebut dipadukan secara komprehensif melalui adopsi...',
                "options" => [
                    'Konvensi Den Haag 1907',
                    'Konvensi Jenewa 1949',
                    'Protokol Tambahan I dan II tahun 1977',
                    'Statuta Roma 1998'
                ],
                "correct_index" => 2,
            ],
            [
                "category_id" => $catHpi->id,
                "question_text" => 'Dalam sejarah kodifikasi aturan perang, instruksi tertulis pertama yang dikeluarkan pemerintah untuk pasukannya di medan perang selama Perang Saudara Amerika (1863) dikenal dengan nama...',
                "options" => [
                    'Kode Jenewa',
                    'Deklarasi Paris',
                    'Kode Lieber (Lieber Code)',
                    'Kartel Solferino'
                ],
                "correct_index" => 2,
            ],
            [
                "category_id" => $catHpi->id,
                "question_text" => 'Prinsip HPI yang menyatakan bahwa hak pihak bertikai untuk memilih cara dan alat perang tidaklah tanpa batas, serta melarang senjata yang mengakibatkan kehancuran melampaui batas adalah...',
                "options" => [
                    'Prinsip Pencegahan Penderitaan yang Tidak Perlu (Unnecessary Suffering)',
                    'Prinsip Kenetralan Mutlak',
                    'Prinsip Ekstrateritorialitas',
                    'Prinsip Kedaulatan Militer'
                ],
                "correct_index" => 0,
            ],
            [
                "category_id" => $catHpi->id,
                "question_text" => 'Prinsip dalam HPI yang menuntut terpeliharanya keseimbangan antara kepentingan kebutuhan militer di satu pihak dengan tuntutan kemanusiaan di pihak lain disebut...',
                "options" => [
                    'Prinsip Proporsionalitas (Proportionality)',
                    'Prinsip Timbal Balik (Reciprocity)',
                    'Prinsip Kekebalan Hukum Perang',
                    'Prinsip Pertahanan Diri Preemptif'
                ],
                "correct_index" => 0,
            ],
            [
                "category_id" => $catHpi->id,
                "question_text" => 'Istilah dalam hukum internasional bagi prajurit atau kombatan yang sudah tidak berdaya karena terluka, sakit, tertawan, atau menyerah sehingga mutlak dilarang diserang adalah...',
                "options" => [
                    'Persona non grata',
                    'Hors de combat',
                    'Belligerent',
                    'Casus belli'
                ],
                "correct_index" => 1,
            ],
            [
                "category_id" => $catHpi->id,
                "question_text" => 'Berdasarkan aturan dasar HPI, manakah di antara tindakan berikut yang mutlak dilarang dilakukan terhadap orang-orang yang dilindungi?',
                "options" => [
                    'Penyanderaan, penganiayaan fisik, dan penghukuman tanpa peradilan yang sah',
                    'Penyediaan tempat penampungan dan makanan bagi tawanan perang',
                    'Pemberian pertolongan medis tanpa membedakan asal usul pihak musuh',
                    'Pencatatan data identitas personel yang ditawan oleh lembaga netral'
                ],
                "correct_index" => 0,
            ],
            [
                "category_id" => $catHpi->id,
                "question_text" => 'Dalam kaidah HPI, penggunaan senjata pembakar kimia, racun biologi, dan senjata pemusnah massal dilarang karena bertentangan dengan prinsip pembatasan dan prinsip...',
                "options" => [
                    'Pembedaan (Distinction) akibat efek senjata yang menyerang membabi buta tanpa diskriminasi',
                    'Kedaulatan ekonomi kawasan sengketa',
                    'Keseimbangan neraca perdagangan luar negeri',
                    'Protokol pertukaran tawanan perang'
                ],
                "correct_index" => 0,
            ],
            [
                "category_id" => $catHpi->id,
                "question_text" => 'Pada Perang Dunia II (1939–1945), angka kematian penduduk sipil dan personel militer mencapai perbandingan seimbang (1:1), berbeda dari Perang Dunia I yang rasio korban sipilnya hanya...',
                "options" => [
                    '1 : 10',
                    '1 : 50',
                    '1 : 100',
                    '1 : 2'
                ],
                "correct_index" => 0,
            ],
            [
                "category_id" => $catHpi->id,
                "question_text" => 'Sebagai tanggapan atas penderitaan akibat perang berskala besar pada Perang Dunia I, diadopsi Protokol Jenewa tahun 1925 yang secara spesifik melarang penggunaan...',
                "options" => [
                    'Gas beracun dan senjata bakteriologis/kimia dalam peperangan',
                    'Meriam artileri jarak jauh',
                    'Pesawat intai pengawas udara',
                    'Bahan peledak dinamit konvensional'
                ],
                "correct_index" => 0,
            ],
            [
                "category_id" => $catHpi->id,
                "question_text" => 'Dalam rangka memastikan ditaatinya HPI oleh pihak-pihak yang berkonflik, mandat ICRC di lapangan menitikberatkan pada pendekatan...',
                "options" => [
                    'Pemberian sanksi boikot ekonomi dan politik',
                    'Dialog konfidensial yang netral dan metode persuasi yang konstruktif',
                    'Penuntutan pidana secara terbuka di media massa komersial',
                    'Pengerahan operasi militer bersenjata'
                ],
                "correct_index" => 1,
            ],
            [
                "category_id" => $catHpi->id,
                "question_text" => "Ketentuan hukum di Indonesia yang mengatur tentang pemakaian/penggunaan tanda dan kata-kata 'Palang Merah' tertuang dalam...",
                "options" => [
                    'Peraturan Penguasa Perang Tertinggi Nomor 1 Tahun 1962',
                    'Maklumat Pemerintah Hindia Belanda Tahun 1930',
                    'Dekrit Presiden Republik Indonesia 5 Juli 1959',
                    'Ketetapan MPRS Nomor XX/MPRS/1966'
                ],
                "correct_index" => 0,
            ],
            [
                "category_id" => $catHpi->id,
                "question_text" => 'Panitia Tetap (Pantap) Hukum Humaniter yang dibentuk oleh Menteri Kehakiman RI pada tahun 1980 mengemban tugas pokok untuk...',
                "options" => [
                    'Mempersiapkan undang-undang dan peraturan implementasi Konvensi-Konvensi Jenewa di Indonesia',
                    'Mengadili pelanggaran tata tertib prajurit militer secara perdata',
                    'Membuka perwakilan diplomatik palang merah di luar negeri',
                    'Menyelenggarakan latihan perang gabungan antarbangsa'
                ],
                "correct_index" => 0,
            ],
            [
                "category_id" => $catHpi->id,
                "question_text" => 'Dewan Keamanan PBB pernah membentuk dua pengadilan pidana internasional ad hoc untuk menuntut kejahatan perang dan pelanggaran berat HPI dalam kasus pertikaian di...',
                "options" => [
                    'Bekas Yugoslavia dan Rwanda',
                    'Vietnam dan Kamboja',
                    'Kongo dan Mozambik',
                    'Somalia dan Yaman'
                ],
                "correct_index" => 0,
            ],

            // ==========================================
            // SAFER ACCESS (15 Soal Baru, No 86 - 100)
            // Sumber: MATERI_SAFER ACCESS.pdf
            // ==========================================
            [
                "category_id" => $catSaferAccess->id,
                "question_text" => 'Berdasarkan Prinsip ke-2 Code of Conduct, peranan penting kelompok manakah yang wajib diakui, didukung, dan didayagunakan dalam penyelenggaraan bantuan kemanusiaan?',
                "options" => [
                    'Kaum perempuan / wanita',
                    'Asosiasi pengusaha logistik swasta',
                    'Aparat penegak hukum luar negeri',
                    'Delegasi kamar dagang dan industri'
                ],
                "correct_index" => 0,
            ],
            [
                "category_id" => $catSaferAccess->id,
                "question_text" => 'Prinsip ke-3 dalam Code of Conduct secara tegas melarang pemberian bantuan kemanusiaan digunakan untuk...',
                "options" => [
                    'Memenuhi kebutuhan pokok darurat para pengungsi',
                    'Kepentingan politik tertentu dan penyebaran/penyiaran ajaran agama',
                    'Pengobatan massal korban cedera bencana',
                    'Penyediaan sanitasi dan air bersih darurat'
                ],
                "correct_index" => 1,
            ],
            [
                "category_id" => $catSaferAccess->id,
                "question_text" => 'Agar organisasi kemanusiaan tidak menjadi instrumen kebijakan luar negeri negara donor (Prinsip ke-4 Code of Conduct), langkah yang wajib dilakukan adalah...',
                "options" => [
                    'Menjamin independensinya dan mengupayakan lebih dari satu sumber bantuan donor',
                    'Mengikuti seluruh agenda politik dan militer negara donor',
                    'Menghentikan seluruh kerja sama dengan lembaga bantuan internasional',
                    'Menyalurkan logistik khusus kepada kelompok pendukung donor'
                ],
                "correct_index" => 0,
            ],
            [
                "category_id" => $catSaferAccess->id,
                "question_text" => 'Prinsip ke-5 Code of Conduct mewajibkan setiap badan kemanusiaan dalam melaksanakan operasi tanggap darurat untuk selalu...',
                "options" => [
                    'Menerapkan kebudayaan negara donor di wilayah penugasan',
                    'Menghormati kebiasaan dan adat istiadat masyarakat setempat',
                    'Mengganti tradisi lokal masyarakat dengan sistem modern donor',
                    'Melarang partisipasi tokoh masyarakat tradisional setempat'
                ],
                "correct_index" => 1,
            ],
            [
                "category_id" => $catSaferAccess->id,
                "question_text" => 'Berdasarkan Prinsip ke-6 Code of Conduct, strategi yang tepat dalam membangun respons bencana sesuai kapasitas setempat adalah...',
                "options" => [
                    'Mendatangkan seluruh tenaga kerja dan material secara eksklusif dari luar negeri',
                    'Memanfaatkan LSM lokal, tenaga sukarela setempat, serta pengadaan barang dan jasa lokal',
                    'Menyingkirkan sumber daya masyarakat setempat karena dianggap tidak memenuhi standar',
                    'Mengabaikan koordinasi antarlembaga demi kecepatan publikasi pribadi'
                ],
                "correct_index" => 1,
            ],
            [
                "category_id" => $catSaferAccess->id,
                "question_text" => 'Tujuan utama dari Prinsip ke-8 Code of Conduct, yaitu memberi bantuan yang mengurangi kerentanan di kemudian hari, adalah...',
                "options" => [
                    'Menghindari ketergantungan berkepanjangan pada bantuan eksternal dan memperhatikan dampak kelestarian lingkungan',
                    'Memaksa korban bencana segera meninggalkan tempat penampungan sementara',
                    'Mengurangi alokasi anggaran penanganan bencana di tahun mendatang',
                    'Membatasi pemberian bantuan hanya bagi keluarga yang memiliki aset tanah'
                ],
                "correct_index" => 0,
            ],
            [
                "category_id" => $catSaferAccess->id,
                "question_text" => 'Berdasarkan prinsip akuntabilitas (Prinsip ke-9 Code of Conduct), organisasi pemberi bantuan wajib mempertanggungjawabkan kegiatannya kepada dua pihak, yaitu...',
                "options" => [
                    'Lembaga riset akademik dan pers asing',
                    'Pihak penerima manfaat (korban yang dibantu) dan pihak donor pemberi bantuan',
                    'Partai politik setempat dan dinas perpajakan luar negeri',
                    'Lembaga asuransi swasta dan asosiasi perbankan nasional'
                ],
                "correct_index" => 1,
            ],
            [
                "category_id" => $catSaferAccess->id,
                "question_text" => 'Dalam aktivitas promosi, peliputan media, dan informasi publik (Prinsip ke-10 Code of Conduct), organisasi kemanusiaan berkewajiban untuk...',
                "options" => [
                    'Memandang korban sebagai manusia bermartabat serta menonjolkan upaya dan kapasitas mereka mengatasi bencana',
                    'Mengekspos penderitaan dan luka korban secara dramatis demi menarik simpati donasi',
                    'Menonjolkan persaingan sengit antarinstitusi kemanusiaan di media massa',
                    'Memasang iklan komersial produk perusahaan sponsor di tenda pengungsian'
                ],
                "correct_index" => 0,
            ],
            [
                "category_id" => $catSaferAccess->id,
                "question_text" => 'Secara umum, langkah-langkah keamanan (security measures) dalam panduan operasional Safer Access disusun untuk mencapai 3 sasaran utama, yaitu...',
                "options" => [
                    'Menyerang pos perlawanan, mengamankan sandera, dan membalas serangan',
                    'Mencegah insiden, mengurangi risiko, dan membatasi kerusakan',
                    'Melatih personel tempur, menguji senjata baru, dan memperluas pos militer',
                    'Membatasi akses media berita dan membatalkan misi kemanusiaan'
                ],
                "correct_index" => 1,
            ],
            [
                "category_id" => $catSaferAccess->id,
                "question_text" => "Dalam prinsip 'Keterlibatan Secara Sukarela' pada kerangka kerja Safer Access, setiap petugas atau relawan Palang Merah memiliki hak mendasar untuk...",
                "options" => [
                    'Membawa senjata perlindungan diri saat bertugas di posko medis',
                    'Menolak penugasan jika merasa situasi lapangan membahayakan keselamatannya',
                    'Menentukan besaran honorarium sebelum berangkat ke lokasi bencana',
                    'Menyita kendaraan warga sipil demi kelancaran operasional'
                ],
                "correct_index" => 1,
            ],
            [
                "category_id" => $catSaferAccess->id,
                "question_text" => 'Konsekuensi berbahaya yang dapat dialami apabila PMI tidak melakukan langkah persiapan Safer Access pada masa damai adalah...',
                "options" => [
                    'Peringkat indeks saham sektor medis akan menurun di bursa efek',
                    'Operasi bantuan dapat terhenti serta fasilitas dan personel PMI berisiko tinggi diserang akibat rendahnya penerimaan',
                    'Peralatan medis di gudang logistik otomatis disita oleh aparat perpajakan',
                    'Perhimpunan Palang Merah secara otomatis kehilangan badan hukum yayasan'
                ],
                "correct_index" => 1,
            ],
            [
                "category_id" => $catSaferAccess->id,
                "question_text" => "Pada pilar 'Penerimaan terhadap Organisasi' (Acceptance of Organization), syarat mutlak agar relawan PMI dapat diterima dengan aman oleh seluruh pihak bertikai adalah...",
                "options" => [
                    'PMI dipandang netral, mandiri, dan tidak berpihak oleh seluruh pihak yang berkonflik',
                    'PMI mendukung kelompok bersenjata yang menguasai wilayah tersebut',
                    'PMI memiliki senjata pertahanan aktif di setiap posko pertolongan',
                    'PMI menyalurkan bantuan secara eksklusif kepada kelompok mayoritas'
                ],
                "correct_index" => 0,
            ],
            [
                "category_id" => $catSaferAccess->id,
                "question_text" => "Mengapa pilar 'Penerimaan terhadap Individu dan Tingkah Laku Pribadi' sangat krusial dalam kerangka kerja keselamatan sukarelawan PMI?",
                "options" => [
                    'Karena tingkah laku seorang relawan di lapangan dapat berdampak langsung terhadap citra umum dan keselamatan seluruh anggota Gerakan',
                    'Karena perilaku individu menentukan besaran uang saku yang diterima relawan',
                    'Karena individu relawan bertanggung jawab melatih kesatuan militer setempat',
                    'Karena etika pribadi menjadi satu-satunya tolak ukur kelulusan sekolah kedokteran'
                ],
                "correct_index" => 0,
            ],
            [
                "category_id" => $catSaferAccess->id,
                "question_text" => "Pada pilar 'Identifikasi' kerangka Safer Access, sarana perlindungan yang wajib dipahami dan dimiliki oleh personel PMI di lapangan mencakup...",
                "options" => [
                    'Perlindungan lambang oleh hukum nasional serta kepemilikan kartu identitas resmi bagi personel',
                    'Rompi loreng militer antipeluru tanpa tanda lambang Palang Merah',
                    'Paspor dinas militer dari kementerian pertahanan asing',
                    'Izin tertulis kepemilikan senjata api dari kepolisian daerah'
                ],
                "correct_index" => 0,
            ],
            [
                "category_id" => $catSaferAccess->id,
                "question_text" => 'Keuntungan paling mendasar bagi jajaran Palang Merah Indonesia dalam menerapkan kerangka kerja Safer Access secara berkelanjutan adalah...',
                "options" => [
                    'Menjamin perolehan hibah komersial tanpa batas dari pihak korporasi',
                    'Menurunkan angka kematian dan cedera sukarelawan/staf serta memastikan keterjangkauan bantuan bagi korban bencana dan konflik',
                    'Membebaskan seluruh personel PMI dari kewajiban mematuhi rambu-rambu hukum nasional',
                    'Memungkinkan PMI mengambil alih tugas-tugas kemiliteran di medan pertempuran'
                ],
                "correct_index" => 1,
            ],
        ];

        $optCounter = 1;

        foreach ($data as $qIndex => $item) {
            $questionId = $qIndex + 1;
            $question = Question::create([
                "id" => $questionId,
                "category_id" => $item["category_id"],
                "created_by" => $adminId,
                "question_text" => $item["question_text"],
                "status" => "published",
            ]);

            $labels = ["A", "B", "C", "D"];
            $correctOptionId = null;

            foreach ($item["options"] as $optIdx => $optText) {
                $optionId = $optCounter++;
                $option = QuestionOption::create([
                    "id" => $optionId,
                    "question_id" => $question->id,
                    "option_label" => $labels[$optIdx],
                    "option_text" => $optText,
                    "sort_order" => $optIdx + 1,
                ]);

                if ($optIdx === $item["correct_index"]) {
                    $correctOptionId = $option->id;
                }
            }

            QuestionAnswerKey::create([
                "question_id" => $question->id,
                "correct_option_id" => $correctOptionId,
            ]);
        }
    }
}
