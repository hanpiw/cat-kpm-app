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
        $catServerAccess = Category::where("slug", "server-access")->firstOrFail();

        $data = [
            [
                "category_id" => $catKepalangmerahan->id,
                "question_text" => "Siapakah pendiri Gerakan Palang Merah Internasional?",
                "options" => ["Louis Pasteur","Henry Dunant","Florence Nightingale","Jean-Jacques Rousseau"],
                "correct_index" => 1,
            ],
            [
                "category_id" => $catKepalangmerahan->id,
                "question_text" => "Peristiwa yang menginspirasi Henry Dunant mendirikan Gerakan Palang Merah adalah...",
                "options" => ["Perang Dunia I","Perang Krimea","Pertempuran Solferino","Revolusi Prancis"],
                "correct_index" => 2,
            ],
            [
                "category_id" => $catKepalangmerahan->id,
                "question_text" => "Tanggal diperingatinya Hari Palang Merah dan Bulan Sabit Merah Sedunia adalah...",
                "options" => ["8 Mei","17 Mei","24 Juni","10 Desember"],
                "correct_index" => 0,
            ],
            [
                "category_id" => $catKepalangmerahan->id,
                "question_text" => "Berikut ini yang bukan merupakan prinsip dasar Gerakan Palang Merah dan Bulan Sabit Merah adalah...",
                "options" => ["Kemanusiaan","Kenetralan","Kesukarelaan","Persaingan"],
                "correct_index" => 3,
            ],
            [
                "category_id" => $catKepalangmerahan->id,
                "question_text" => "Prinsip yang mengharuskan Gerakan Palang Merah tidak memihak dalam konflik adalah...",
                "options" => ["Kesatuan","Kenetralan","Kemandirian","Kesemestaan"],
                "correct_index" => 1,
            ],
            [
                "category_id" => $catKepalangmerahan->id,
                "question_text" => "Organisasi Palang Merah Indonesia (PMI) didirikan pada tanggal...",
                "options" => ["17 Agustus 1945","3 September 1945","17 September 1945","8 Mei 1948"],
                "correct_index" => 2,
            ],
            [
                "category_id" => $catKepalangmerahan->id,
                "question_text" => "Ketua PMI pertama adalah...",
                "options" => ["Dr. Mohammad Hatta","Dr. Soetomo","Dr. R. Mochtar","Dr. Buntaran Martoatmodjo"],
                "correct_index" => 0,
            ],
            [
                "category_id" => $catKepalangmerahan->id,
                "question_text" => "Lambang Palang Merah di atas dasar putih merupakan...",
                "options" => ["Lambang agama tertentu","Lambang perlindungan dan pengenal","Lambang negara","Lambang organisasi militer"],
                "correct_index" => 1,
            ],
            [
                "category_id" => $catKepalangmerahan->id,
                "question_text" => "Prinsip kesamaan dalam Gerakan Palang Merah berarti...",
                "options" => ["Semua orang harus memiliki kemampuan yang sama","Bantuan diberikan tanpa diskriminasi","Bantuan hanya diberikan kepada anggota","Semua korban mendapatkan bantuan dengan jumlah sama tanpa melihat kebutuhan"],
                "correct_index" => 1,
            ],
            [
                "category_id" => $catKepalangmerahan->id,
                "question_text" => "Prinsip kesukarelaan memiliki arti...",
                "options" => ["Kegiatan dilakukan untuk memperoleh keuntungan","Anggota wajib dibayar","Gerakan dilakukan atas dasar sukarela","Bantuan hanya diberikan kepada teman"],
                "correct_index" => 2,
            ],
            [
                "category_id" => $catKepalangmerahan->id,
                "question_text" => "Organisasi yang bertugas menyebarluaskan HPI serta melindungi korban konflik bersenjata di tingkat internasional adalah...",
                "options" => ["UNICEF","WHO","ICRC","UNESCO"],
                "correct_index" => 2,
            ],
            [
                "category_id" => $catKepalangmerahan->id,
                "question_text" => "IFRC merupakan singkatan dari...",
                "options" => ["International Federation of Red Cross and Red Crescent Societies","International Foundation of Rescue and Care","International Federation of Regional Cooperation","International First Response Committee"],
                "correct_index" => 0,
            ],
            [
                "category_id" => $catKepalangmerahan->id,
                "question_text" => "PMR merupakan wadah pembinaan dan pengembangan anggota remaja di lingkungan...",
                "options" => ["TNI","PMI","WHO","PBB"],
                "correct_index" => 1,
            ],
            [
                "category_id" => $catKepalangmerahan->id,
                "question_text" => "Tingkatan PMR di Indonesia yang benar adalah...",
                "options" => ["Mula, Madya, Wira","Junior, Senior, Utama","Dasar, Menengah, Lanjut","Muda, Dewasa, Profesional"],
                "correct_index" => 0,
            ],
            [
                "category_id" => $catKepalangmerahan->id,
                "question_text" => "PMR tingkat Wira diperuntukkan bagi...",
                "options" => ["Siswa SD","Siswa SMP","Siswa SMA atau sederajat","Mahasiswa saja"],
                "correct_index" => 2,
            ],
            [
                "category_id" => $catKepalangmerahan->id,
                "question_text" => "Salah satu tujuan utama Gerakan Palang Merah adalah...",
                "options" => ["Mendukung pihak yang menang perang","Meringankan penderitaan manusia","Menguasai wilayah konflik","Menggantikan fungsi pemerintah"],
                "correct_index" => 1,
            ],
            [
                "category_id" => $catKepalangmerahan->id,
                "question_text" => "Prinsip kemandirian berarti...",
                "options" => ["Gerakan Palang Merah harus mandiri dalam bertindak sesuai prinsipnya","Gerakan Palang Merah tidak boleh bekerja sama","Gerakan Palang Merah hanya bekerja sendiri","Gerakan Palang Merah bebas dari semua hukum"],
                "correct_index" => 0,
            ],
            [
                "category_id" => $catKepalangmerahan->id,
                "question_text" => "Prinsip kesatuan mengandung arti bahwa...",
                "options" => ["Dalam satu negara hanya ada satu Perhimpunan Palang Merah atau Bulan Sabit Merah","Semua negara harus memiliki satu organisasi yang sama","Seluruh anggota harus memiliki satu pendapat","Organisasi tidak boleh memiliki cabang"],
                "correct_index" => 0,
            ],
            [
                "category_id" => $catKepalangmerahan->id,
                "question_text" => "Prinsip kesemestaan berarti...",
                "options" => ["Gerakan hanya berlaku di negara tertentu","Semua Perhimpunan memiliki kedudukan setara dan saling membantu","Bantuan hanya untuk masyarakat perkotaan","Gerakan hanya bekerja saat perang"],
                "correct_index" => 1,
            ],
            [
                "category_id" => $catKepalangmerahan->id,
                "question_text" => "Tugas utama relawan Palang Merah saat terjadi bencana adalah...",
                "options" => ["Menentukan siapa yang bersalah","Mengutamakan korban dari kelompok tertentu","Memberikan pertolongan sesuai kebutuhan korban","Mengambil alih seluruh tugas pemerintah"],
                "correct_index" => 2,
            ],
            [
                "category_id" => $catHpi->id,
                "question_text" => "HPI terutama berlaku dalam situasi...",
                "options" => ["Pemilihan umum","Konflik bersenjata","Persaingan ekonomi","Bencana alam tanpa konflik"],
                "correct_index" => 1,
            ],
            [
                "category_id" => $catHpi->id,
                "question_text" => "Tujuan utama HPI adalah...",
                "options" => ["Menghapus seluruh peperangan secara langsung","Membatasi penderitaan akibat konflik bersenjata","Memperkuat persenjataan negara","Menentukan negara pemenang perang"],
                "correct_index" => 1,
            ],
            [
                "category_id" => $catHpi->id,
                "question_text" => "Konvensi Jenewa pertama kali diadopsi pada tahun...",
                "options" => ["1864","1907","1919","1949"],
                "correct_index" => 0,
            ],
            [
                "category_id" => $catHpi->id,
                "question_text" => "Berapa jumlah Konvensi Jenewa tahun 1949?",
                "options" => ["Dua","Tiga","Empat","Lima"],
                "correct_index" => 2,
            ],
            [
                "category_id" => $catHpi->id,
                "question_text" => "Konvensi Jenewa I mengatur tentang perlindungan...",
                "options" => ["Tawanan perang di laut","Korban luka dan sakit dari angkatan bersenjata di darat","Penduduk sipil di wilayah pendudukan","Senjata kimia"],
                "correct_index" => 1,
            ],
            [
                "category_id" => $catHpi->id,
                "question_text" => "Konvensi Jenewa II mengatur perlindungan korban luka, sakit, dan korban karam dari...",
                "options" => ["Angkatan bersenjata di laut","Angkatan bersenjata di darat","Penduduk sipil","Organisasi kemanusiaan"],
                "correct_index" => 0,
            ],
            [
                "category_id" => $catHpi->id,
                "question_text" => "Konvensi Jenewa III mengatur tentang perlindungan...",
                "options" => ["Pengungsi","Tawanan perang","Tenaga medis sipil saja","Anak-anak di sekolah"],
                "correct_index" => 1,
            ],
            [
                "category_id" => $catHpi->id,
                "question_text" => "Konvensi Jenewa IV berfokus pada perlindungan...",
                "options" => ["Penduduk sipil dalam perang","Tentara yang sedang bertugas","Kapal perang","Senjata militer"],
                "correct_index" => 0,
            ],
            [
                "category_id" => $catHpi->id,
                "question_text" => "Prinsip pembedaan dalam HPI mengharuskan pihak yang bertikai membedakan antara...",
                "options" => ["Negara kaya dan miskin","Tentara senior dan junior","Kombatan dan penduduk sipil","Negara maju dan berkembang"],
                "correct_index" => 2,
            ],
            [
                "category_id" => $catHpi->id,
                "question_text" => "Serangan yang secara sengaja ditujukan kepada penduduk sipil merupakan...",
                "options" => ["Tindakan yang diperbolehkan","Pelanggaran HPI","Bentuk pertahanan yang sah","Tindakan netral"],
                "correct_index" => 1,
            ],
            [
                "category_id" => $catHpi->id,
                "question_text" => "Siapakah yang termasuk kombatan dalam konflik bersenjata internasional pada umumnya?",
                "options" => ["Penduduk sipil","Anggota angkatan bersenjata pihak yang bertikai, kecuali kategori tertentu","Semua relawan kemanusiaan","Semua wartawan"],
                "correct_index" => 1,
            ],
            [
                "category_id" => $catHpi->id,
                "question_text" => "Orang yang sudah tidak ikut serta dalam pertempuran karena terluka atau menyerah disebut...",
                "options" => ["Hors de combat","Kombatan aktif","Milisi sipil","Pasukan cadangan"],
                "correct_index" => 0,
            ],
            [
                "category_id" => $catHpi->id,
                "question_text" => "Lambang Palang Merah, Bulan Sabit Merah, dan Kristal Merah digunakan untuk...",
                "options" => ["Menunjukkan kekuatan militer","Mengidentifikasi dan melindungi layanan medis serta gerakan kemanusiaan sesuai ketentuan","Menunjukkan negara pemenang","Menandai lokasi persenjataan"],
                "correct_index" => 1,
            ],
            [
                "category_id" => $catHpi->id,
                "question_text" => "Apakah tenaga medis boleh diserang ketika sedang menjalankan tugas kemanusiaan sesuai HPI?",
                "options" => ["Boleh setiap saat","Boleh jika berasal dari pihak lawan","Tidak boleh, selama mereka menjalankan fungsi medis yang dilindungi","Boleh jika berada di medan perang"],
                "correct_index" => 2,
            ],
            [
                "category_id" => $catHpi->id,
                "question_text" => "Prinsip proporsionalitas dalam HPI melarang serangan apabila...",
                "options" => ["Serangan dilakukan pada malam hari","Kerugian terhadap warga sipil yang diperkirakan berlebihan dibandingkan keuntungan militer konkret dan langsung","Serangan dilakukan menggunakan kendaraan","Serangan dilakukan oleh tentara profesional"],
                "correct_index" => 1,
            ],
            [
                "category_id" => $catServerAccess->id,
                "question_text" => "Server adalah...",
                "options" => ["Perangkat yang hanya digunakan untuk bermain game","Sistem komputer yang menyediakan layanan atau sumber daya bagi perangkat lain","Aplikasi untuk mengedit foto","Perangkat yang hanya berfungsi sebagai layar"],
                "correct_index" => 1,
            ],
            [
                "category_id" => $catServerAccess->id,
                "question_text" => "Server access berarti...",
                "options" => ["Proses menghapus seluruh data server","Proses mengakses atau masuk ke server dengan hak tertentu","Proses mematikan jaringan internet","Proses mengganti perangkat keras"],
                "correct_index" => 1,
            ],
            [
                "category_id" => $catServerAccess->id,
                "question_text" => "Kepanjangan dari IP Address adalah...",
                "options" => ["Internet Protocol Address","Internal Program Access","Internet Personal Account","Information Process Address"],
                "correct_index" => 0,
            ],
            [
                "category_id" => $catServerAccess->id,
                "question_text" => "Fungsi utama username dan password saat mengakses server adalah...",
                "options" => ["Mempercepat koneksi internet","Mengidentifikasi pengguna dan memverifikasi aksesnya","Menghapus virus otomatis","Memperbesar kapasitas server"],
                "correct_index" => 1,
            ],
            [
                "category_id" => $catServerAccess->id,
                "question_text" => "Port default untuk SSH adalah...",
                "options" => ["21","22","80","443"],
                "correct_index" => 1,
            ],
            [
                "category_id" => $catServerAccess->id,
                "question_text" => "SSH digunakan untuk...",
                "options" => ["Mengakses server secara remote dengan koneksi terenkripsi","Mengedit dokumen offline","Menghapus akun pengguna","Mengganti alamat IP secara otomatis"],
                "correct_index" => 0,
            ],
            [
                "category_id" => $catServerAccess->id,
                "question_text" => "HTTP memiliki port default...",
                "options" => ["22","25","80","110"],
                "correct_index" => 2,
            ],
            [
                "category_id" => $catServerAccess->id,
                "question_text" => "HTTPS memiliki port default...",
                "options" => ["53","80","443","8080"],
                "correct_index" => 2,
            ],
            [
                "category_id" => $catServerAccess->id,
                "question_text" => "Tindakan paling aman saat membuat password server adalah...",
                "options" => ["Menggunakan tanggal lahir","Menggunakan password sama di semua akun","Menggunakan password panjang dan unik","Membagikan password kepada teman"],
                "correct_index" => 2,
            ],
            [
                "category_id" => $catServerAccess->id,
                "question_text" => "Apa yang dimaksud dengan autentikasi dua faktor (2FA)?",
                "options" => ["Menggunakan dua username","Menggunakan dua metode verifikasi identitas","Memiliki dua server","Menggunakan dua alamat IP"],
                "correct_index" => 1,
            ],
            [
                "category_id" => $catServerAccess->id,
                "question_text" => "Firewall berfungsi untuk...",
                "options" => ["Mengatur dan memfilter lalu lintas jaringan berdasarkan aturan keamanan","Memperbesar ukuran file","Menghapus semua data server","Mematikan sistem operasi"],
                "correct_index" => 0,
            ],
            [
                "category_id" => $catServerAccess->id,
                "question_text" => "Hak akses administrator biasanya memiliki...",
                "options" => ["Hak akses paling terbatas","Hak untuk mengelola sistem dan konfigurasi server","Hak hanya untuk membaca file","Hak hanya untuk membuka browser"],
                "correct_index" => 1,
            ],
            [
                "category_id" => $catServerAccess->id,
                "question_text" => "Jika mendapatkan pesan login server yang mencurigakan, tindakan yang tepat adalah...",
                "options" => ["Membagikan password kepada pengirim","Mengabaikan semua sistem keamanan","Memverifikasi sumber pesan dan melaporkannya kepada administrator","Mengklik seluruh tautan dalam pesan"],
                "correct_index" => 2,
            ],
            [
                "category_id" => $catServerAccess->id,
                "question_text" => "Backup data server dilakukan untuk...",
                "options" => ["Mengurangi keamanan sistem","Memulihkan data apabila terjadi kehilangan atau kerusakan","Menghapus data lama secara permanen","Membuat server tidak bisa diakses"],
                "correct_index" => 1,
            ],
            [
                "category_id" => $catServerAccess->id,
                "question_text" => "Ketika akses server ditolak (Access Denied), tindakan yang paling tepat adalah...",
                "options" => ["Mencoba membobol sistem","Menghapus akun administrator","Memeriksa kredensial dan izin akses, lalu menghubungi administrator jika perlu","Membagikan password kepada pengguna lain"],
                "correct_index" => 2,
            ],
        ];

        foreach ($data as $item) {
            $question = Question::create([
                "category_id" => $item["category_id"],
                "created_by" => $adminId,
                "question_text" => $item["question_text"],
                "status" => "published",
            ]);

            $labels = ["A", "B", "C", "D"];
            $correctOptionId = null;

            foreach ($item["options"] as $optIdx => $optText) {
                $option = QuestionOption::create([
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
