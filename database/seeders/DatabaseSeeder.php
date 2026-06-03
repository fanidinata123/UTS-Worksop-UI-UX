<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Book;
use App\Models\Article;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // USERS
        User::create(['name' => 'Fanny Rahmadinata', 'email' => 'fanny@novella.id',  'password' => Hash::make('fanny123'), 'role' => 'user']);
        User::create(['name' => 'Admin Novella',      'email' => 'admin@novella.id',  'password' => Hash::make('admin123'), 'role' => 'admin']);
        User::create(['name' => 'Budi Santoso',       'email' => 'budi@email.com',    'password' => Hash::make('password'), 'role' => 'user']);
        User::create(['name' => 'Citra Dewi',         'email' => 'citra@email.com',   'password' => Hash::make('password'), 'role' => 'user']);

        // BOOKS (20 buku)
        $books = [
            ['title' => 'Laskar Pelangi',          'author' => 'Andrea Hirata',         'genre' => 'Novel',     'price' => 89000,  'original_price' => 105000, 'cover_color' => '#7AADCC', 'rating' => 4.8, 'sold' => 1240, 'stock' => 50,  'description' => 'Kisah persahabatan sepuluh anak Belitung yang luar biasa dalam mengejar mimpi.'],
            ['title' => 'Bumi Manusia',             'author' => 'Pramoedya Ananta T.',   'genre' => 'Sastra',    'price' => 95000,  'original_price' => null,   'cover_color' => '#C06888', 'rating' => 4.9, 'sold' => 980,  'stock' => 40,  'description' => 'Kisah Minke, pemuda pribumi yang jatuh cinta pada Annelies Mellema.'],
            ['title' => 'Atomic Habits',            'author' => 'James Clear',           'genre' => 'Self-Help', 'price' => 115000, 'original_price' => 139000, 'cover_color' => '#2C2C3A', 'rating' => 4.7, 'sold' => 2100, 'stock' => 80,  'description' => 'Panduan membangun kebiasaan baik dan menghapus kebiasaan buruk.'],
            ['title' => 'Tentang Kamu',             'author' => 'Tere Liye',             'genre' => 'Roman',     'price' => 79000,  'original_price' => null,   'cover_color' => '#9A8ABB', 'rating' => 4.6, 'sold' => 876,  'stock' => 60,  'description' => 'Sri Ningsih, perempuan dengan hidup luar biasa di tiga benua.'],
            ['title' => 'Filosofi Teras',           'author' => 'Henry Manampiring',     'genre' => 'Self-Help', 'price' => 88000,  'original_price' => 99000,  'cover_color' => '#A8D4E8', 'rating' => 4.5, 'sold' => 1560, 'stock' => 70,  'description' => 'Filsafat Yunani-Romawi kuno untuk kehidupan modern.'],
            ['title' => 'Senja di Jakarta',         'author' => 'Mochtar Lubis',         'genre' => 'Sastra',    'price' => 72000,  'original_price' => null,   'cover_color' => '#E8A0B8', 'rating' => 4.4, 'sold' => 543,  'stock' => 30,  'description' => 'Potret Jakarta dengan segala permasalahan sosial dan politiknya.'],
            ['title' => 'Rich Dad Poor Dad',        'author' => 'Robert Kiyosaki',       'genre' => 'Finansial', 'price' => 99000,  'original_price' => 115000, 'cover_color' => '#EF9F27', 'rating' => 4.6, 'sold' => 3200, 'stock' => 90,  'description' => 'Pelajaran tentang uang yang tidak diajarkan di sekolah.'],
            ['title' => 'Perahu Kertas',            'author' => 'Dee Lestari',           'genre' => 'Roman',     'price' => 75000,  'original_price' => null,   'cover_color' => '#5DCAA5', 'rating' => 4.7, 'sold' => 1100, 'stock' => 55,  'description' => 'Perjalanan hidup Kugy dan Keenan yang diikat cinta dan seni.'],
            ['title' => 'The Alchemist',            'author' => 'Paulo Coelho',          'genre' => 'Novel',     'price' => 85000,  'original_price' => 98000,  'cover_color' => '#D85A30', 'rating' => 4.8, 'sold' => 2800, 'stock' => 75,  'description' => 'Kisah Santiago dalam mengejar impian dan menemukan takdirnya.'],
            ['title' => 'Dilan 1990',               'author' => 'Pidi Baiq',             'genre' => 'Roman',     'price' => 68000,  'original_price' => null,   'cover_color' => '#C06888', 'rating' => 4.5, 'sold' => 4200, 'stock' => 100, 'description' => '"Aku maumu jadi pacarku." — Dilan.'],
            ['title' => 'Sapiens',                  'author' => 'Yuval Noah Harari',     'genre' => 'Sains',     'price' => 125000, 'original_price' => 145000, 'cover_color' => '#3C3489', 'rating' => 4.9, 'sold' => 1900, 'stock' => 45,  'description' => 'Sejarah singkat umat manusia dari Zaman Batu hingga era modern.'],
            ['title' => 'Negeri 5 Menara',          'author' => 'Ahmad Fuadi',           'genre' => 'Novel',     'price' => 82000,  'original_price' => null,   'cover_color' => '#7AADCC', 'rating' => 4.6, 'sold' => 930,  'stock' => 50,  'description' => 'Kisah enam santri yang bermimpi melihat menara-menara dunia.'],
            ['title' => 'Laut Bercerita',           'author' => 'Leila S. Chudori',      'genre' => 'Sastra',    'price' => 95000,  'original_price' => 109000, 'cover_color' => '#2D4A6E', 'rating' => 4.8, 'sold' => 760,  'stock' => 35,  'description' => 'Kisah aktivis yang hilang di era Orde Baru.'],
            ['title' => 'The Psychology of Money',  'author' => 'Morgan Housel',         'genre' => 'Finansial', 'price' => 108000, 'original_price' => 125000, 'cover_color' => '#4A6741', 'rating' => 4.7, 'sold' => 1450, 'stock' => 60,  'description' => 'Pelajaran abadi tentang kekayaan dan kebahagiaan.'],
            ['title' => 'Pulang',                   'author' => 'Tere Liye',             'genre' => 'Novel',     'price' => 77000,  'original_price' => null,   'cover_color' => '#8B4513', 'rating' => 4.6, 'sold' => 1320, 'stock' => 65,  'description' => 'Petualangan Bujang dalam dunia hitam yang penuh intrik.'],
            ['title' => 'Ikigai',                   'author' => 'Hector Garcia',         'genre' => 'Self-Help', 'price' => 92000,  'original_price' => 105000, 'cover_color' => '#E8734A', 'rating' => 4.5, 'sold' => 980,  'stock' => 55,  'description' => 'Rahasia orang Jepang hidup panjang dan bahagia.'],
            ['title' => 'Gadis Kretek',             'author' => 'Ratih Kumala',          'genre' => 'Sastra',    'price' => 85000,  'original_price' => null,   'cover_color' => '#8B2252', 'rating' => 4.7, 'sold' => 680,  'stock' => 40,  'description' => 'Saga keluarga dan industri kretek di Jawa.'],
            ['title' => 'Zero to One',              'author' => 'Peter Thiel',           'genre' => 'Finansial', 'price' => 118000, 'original_price' => 135000, 'cover_color' => '#1A3A5C', 'rating' => 4.6, 'sold' => 870,  'stock' => 45,  'description' => 'Cara membangun startup dan masa depan.'],
            ['title' => 'Cantik itu Luka',          'author' => 'Eka Kurniawan',         'genre' => 'Sastra',    'price' => 90000,  'original_price' => null,   'cover_color' => '#6B3A6B', 'rating' => 4.8, 'sold' => 820,  'stock' => 38,  'description' => 'Kisah Dewi Ayu dan kutukan yang melingkupi keturunannya.'],
            ['title' => 'Mindset',                  'author' => 'Carol S. Dweck',        'genre' => 'Self-Help', 'price' => 98000,  'original_price' => 112000, 'cover_color' => '#3A7A6B', 'rating' => 4.6, 'sold' => 1100, 'stock' => 60,  'description' => 'Psikologi sukses — cara berpikir menentukan segalanya.'],
        ];
        foreach ($books as $book) { Book::create($book); }

        // ARTICLES (8 artikel)
        $articles = [
            [
                'title'       => '10 Novel Indonesia Terbaik yang Wajib Kamu Baca',
                'category'    => 'Rekomendasi',
                'cover_color' => '#C06888',
                'excerpt'     => 'Dari Pramoedya hingga Dee Lestari, novel yang tidak boleh dilewatkan.',
                'content'     => '
<p>Indonesia memiliki kekayaan sastra yang luar biasa — dari karya-karya era Balai Pustaka hingga novel kontemporer yang mendunia. Namun dengan begitu banyak pilihan, dari mana harus memulai? Daftar ini hadir untuk membantumu menemukan sepuluh novel terbaik yang tidak boleh dilewatkan oleh siapa pun yang mengaku pecinta buku.</p>

<h2>1. Bumi Manusia — Pramoedya Ananta Toer</h2>
<p>Masterpiece sastra Indonesia yang telah diterjemahkan ke lebih dari 40 bahasa. Novel pertama dari Tetralogi Buru ini berkisah tentang Minke, pemuda pribumi terpelajar yang jatuh cinta pada Annelies Mellema di tengah era kolonialisme Belanda. Pramoedya berhasil memotret ketidakadilan zaman dengan bahasa yang begitu indah dan menggugah.</p>

<h2>2. Laskar Pelangi — Andrea Hirata</h2>
<p>Kisah sepuluh anak dari keluarga miskin di Belitung yang berjuang keras demi pendidikan. Novel ini bukan sekadar cerita inspiratif biasa — ia adalah pengingat bahwa semangat dan persahabatan mampu mengalahkan keterbatasan. Terjual lebih dari 5 juta eksemplar dan diadaptasi menjadi film tersukses dalam sejarah sinema Indonesia.</p>

<h2>3. Perahu Kertas — Dee Lestari</h2>
<p>Dee Lestari menulis dengan kepekaan yang jarang dimiliki penulis lain. Perahu Kertas mengikuti perjalanan Kugy dan Keenan — dua jiwa yang terhubung oleh seni dan mimpi, namun dipisahkan oleh keadaan. Novel ini berbicara tentang cinta, kompromi, dan keberanian mengikuti kata hati.</p>

<h2>4. Tentang Kamu — Tere Liye</h2>
<p>Seorang pengacara muda ditugaskan menyelidiki warisan seorang perempuan tua bernama Sri Ningsih yang meninggal di panti jompo London. Penelusurannya membawa ia melintasi tiga benua — dari pedalaman Sumatera, Paris, hingga London — mengungkap kehidupan luar biasa seorang perempuan biasa.</p>

<h2>5. Laut Bercerita — Leila S. Chudori</h2>
<p>Novel yang ditulis dengan riset mendalam tentang tragedi penghilangan paksa aktivis mahasiswa era Orde Baru. Leila berhasil menceritakan kisah yang menyayat hati tanpa kehilangan keindahan sastranya. Wajib dibaca untuk memahami sejarah kelam yang sering terlupakan.</p>

<h2>6. Negeri 5 Menara — Ahmad Fuadi</h2>
<p>Terinspirasi dari kisah nyata sang penulis, novel ini mengikuti kehidupan enam santri di pesantren Gontor yang bermimpi menjelajahi dunia. Motto <em>Man Jadda Wajada</em> — siapa yang bersungguh-sungguh pasti berhasil — menjadi ruh yang menggerakkan seluruh cerita.</p>

<h2>7. Cantik itu Luka — Eka Kurniawan</h2>
<p>Dengan gaya magis realisme yang mengingatkan pada Gabriel Garcia Marquez, Eka Kurniawan membangun saga keluarga yang mencakup beberapa generasi. Kisah Dewi Ayu dan kutukan yang melingkupi keturunannya adalah salah satu karya paling berani dan orisinal dalam sastra Indonesia modern.</p>

<h2>8. Gadis Kretek — Ratih Kumala</h2>
<p>Di balik kepulan asap rokok kretek, tersimpan sejarah cinta dan pengkhianatan keluarga Soeraja selama beberapa dekade. Novel ini juga menjadi dokumentasi yang kaya tentang industri rokok kretek — warisan budaya Jawa yang unik. Kini telah diadaptasi menjadi serial Netflix yang sukses.</p>

<h2>9. Pulang — Tere Liye</h2>
<p>Berbeda dari roman Tere Liye lainnya, Pulang adalah novel aksi-petualangan yang mengisahkan Bujang, seorang anak dari keluarga penguasa "shadow economy" yang paling ditakuti. Penuh dengan adegan menegangkan, namun tetap menyimpan pertanyaan filosofis tentang keluarga dan pilihan hidup.</p>

<h2>10. Dilan 1990 — Pidi Baiq</h2>
<p>Mungkin terasa ringan dibanding novel-novel sebelumnya, tapi Dilan 1990 membuktikan bahwa sastra populer pun bisa meninggalkan kesan mendalam. Dikisahkan dari sudut pandang Milea, novel ini menangkap rasa jatuh cinta pertama dengan cara yang sederhana namun terasa sangat nyata bagi jutaan pembacanya.</p>

<h2>Mulai dari Mana?</h2>
<p>Jika kamu baru mengenal sastra Indonesia, mulailah dari <strong>Laskar Pelangi</strong> atau <strong>Perahu Kertas</strong> — keduanya mudah dicerna namun tetap kaya makna. Jika sudah siap dengan karya yang lebih berat, langsung ambil <strong>Bumi Manusia</strong> dan bersiaplah untuk terkesan.</p>
<p>Semua judul di atas tersedia di Novella. Selamat membaca!</p>
',
            ],
            [
                'title'       => 'Tips Memilih Buku Self-Help yang Benar-Benar Berguna',
                'category'    => 'Tips',
                'cover_color' => '#7AADCC',
                'excerpt'     => 'Tidak semua buku self-help sama. Begini cara memilih yang mengubah hidupmu.',
                'content'     => '
<p>Rak buku self-help adalah yang paling penuh di toko buku mana pun. Setiap minggu ada judul baru yang menjanjikan perubahan hidup dalam 30 hari, rahasia sukses orang-orang terkaya, atau formula kebahagiaan yang selama ini tersembunyi. Tapi jujur saja — berapa banyak dari buku itu yang benar-benar mengubah hidupmu?</p>

<p>Masalahnya bukan pada genre self-help itu sendiri. Ada buku-buku luar biasa dalam kategori ini. Masalahnya adalah kemampuan kita memilih mana yang substansial dan mana yang hanya berisi motivasi kosong. Berikut adalah panduan praktisnya.</p>

<h2>1. Periksa Kredensial Penulisnya</h2>
<p>Apakah penulis berbicara dari pengalaman nyata, penelitian ilmiah, atau sekadar teori? <strong>James Clear</strong> (Atomic Habits) menghabiskan bertahun-tahun meneliti psikologi perilaku sebelum menulis. <strong>Carol Dweck</strong> (Mindset) adalah profesor psikologi Stanford dengan puluhan tahun penelitian. Bandingkan dengan penulis yang satu-satunya kredensial adalah "pernah bangkrut lalu kaya lagi" tanpa penjelasan yang bisa diverifikasi.</p>

<h2>2. Cari Buku yang Menawarkan Framework, Bukan Sekadar Motivasi</h2>
<p>Motivasi itu penting, tapi ia menguap dalam hitungan hari. Yang kamu butuhkan adalah <em>sistem</em> — cara berpikir atau bertindak yang bisa diterapkan secara konsisten. Tanyakan: setelah membaca buku ini, apakah aku tahu apa yang harus aku lakukan besok pagi? Jika jawabannya tidak jelas, mungkin buku itu hanya motivasi sementara.</p>

<h2>3. Waspadai Overpromise</h2>
<p>Judul seperti "Jadi Kaya dalam 7 Hari" atau "Rahasia yang Disembunyikan Orang Sukses" adalah tanda bahaya. Perubahan nyata membutuhkan waktu. Buku self-help yang baik biasanya jujur tentang kesulitan proses — ia tidak menjanjikan jalan pintas, melainkan menawarkan perspektif baru dan alat yang tepat.</p>

<h2>4. Baca Ulasan yang Kritis, Bukan Hanya yang Positif</h2>
<p>Sebelum membeli, cari ulasan satu atau dua bintang di Goodreads. Bukan untuk ikut-ikutan negatif, tapi untuk memahami kelemahan buku tersebut. Apakah kritiknya substantif (misalnya: "penelitiannya lemah" atau "terlalu banyak pengulangan") atau hanya soal selera? Ini membantumu membuat keputusan yang lebih informasi.</p>

<h2>5. Pilih Buku yang Relevan dengan Masalahmu Sekarang</h2>
<p>Membaca buku tentang produktivitas saat kamu sedang berjuang dengan kepercayaan diri adalah pemborosan waktu. Identifikasi dulu satu area dalam hidupmu yang paling perlu perhatian — karier, keuangan, hubungan, kesehatan mental — lalu cari buku yang secara spesifik membahas area itu.</p>

<h2>6. Uji dengan Bab Pertama</h2>
<p>Sebagian besar toko buku — termasuk Novella — memungkinkanmu membaca cuplikan. Jika bab pertama sudah terasa membosankan atau isinya hanya anekdot motivasi tanpa substansi, kemungkinan besar bab-bab selanjutnya tidak akan jauh berbeda.</p>

<h2>Rekomendasi Self-Help yang Telah Teruji</h2>
<p>Berdasarkan kriteria di atas, beberapa buku yang layak masuk daftarmu:</p>
<ul>
  <li><strong>Atomic Habits</strong> — James Clear (kebiasaan dan sistem perilaku)</li>
  <li><strong>Mindset</strong> — Carol S. Dweck (psikologi pertumbuhan)</li>
  <li><strong>Filosofi Teras</strong> — Henry Manampiring (stoisisme untuk konteks Indonesia)</li>
  <li><strong>Ikigai</strong> — Hector Garcia (menemukan tujuan hidup)</li>
  <li><strong>The Psychology of Money</strong> — Morgan Housel (hubungan antara uang dan perilaku)</li>
</ul>

<p>Ingat: buku terbaik adalah yang selesai kamu baca <em>dan</em> kamu terapkan. Satu buku yang benar-benar dijalankan lebih berharga dari sepuluh buku yang hanya menghiasi rak.</p>
',
            ],
            [
                'title'       => 'Mengenal Genre Sastra Indonesia Modern',
                'category'    => 'Edukasi',
                'cover_color' => '#A8D4E8',
                'excerpt'     => 'Apa bedanya sastra kontemporer dan klasik? Panduan untuk pembaca pemula.',
                'content'     => '
<p>Ketika seseorang mengatakan ia suka membaca sastra Indonesia, pertanyaan selanjutnya yang wajar adalah: sastra yang mana? Sebab sastra Indonesia adalah lanskap yang sangat luas — mencakup lebih dari satu abad perjalanan, berbagai genre, dan ratusan penulis dengan suara yang berbeda-beda.</p>

<p>Artikel ini adalah peta sederhana untuk membantumu menavigasi kekayaan sastra Indonesia, khususnya yang modern dan kontemporer.</p>

<h2>Sastra Klasik vs. Sastra Modern</h2>
<p>Sastra Indonesia klasik umumnya merujuk pada karya-karya era Balai Pustaka (1920-an) hingga Angkatan 45. Ciri khasnya adalah bahasa yang lebih formal, tema nasionalisme dan identitas, serta struktur narasi yang cenderung linear. Tokoh-tokohnya antara lain Marah Rusli (<em>Sitti Nurbaya</em>), Chairil Anwar, dan Idrus.</p>

<p>Sastra modern Indonesia — yang mulai berkembang pesat sejak 1990-an hingga kini — jauh lebih eksperimental. Gaya bahasa lebih bebas, tema lebih beragam (dari trauma sejarah hingga kehidupan urban), dan tidak jarang mengadopsi teknik-teknik narasi dari sastra dunia.</p>

<h2>Genre-Genre dalam Sastra Indonesia Modern</h2>

<h3>Sastra Serius (Literary Fiction)</h3>
<p>Ini adalah karya yang mengutamakan kualitas bahasa, kedalaman karakter, dan kompleksitas tema. Contoh terbaik adalah karya-karya <strong>Pramoedya Ananta Toer</strong>, <strong>Leila S. Chudori</strong> (<em>Laut Bercerita</em>), dan <strong>Eka Kurniawan</strong> (<em>Cantik itu Luka</em>). Biasanya membutuhkan kesabaran ekstra, tapi imbalannya adalah pengalaman membaca yang tak terlupakan.</p>

<h3>Sastra Populer (Popular Fiction)</h3>
<p>Ditulis dengan gaya yang lebih mudah dicerna dan bertujuan menjangkau pembaca seluas mungkin. Ini bukan berarti kualitasnya buruk — <strong>Tere Liye</strong> dan <strong>Dee Lestari</strong> adalah contoh penulis populer yang tetap menjaga standar sastra yang tinggi. Genre ini mencakup roman, thriller, dan fiksi petualangan.</p>

<h3>Roman</h3>
<p>Genre paling dominan di pasar buku Indonesia. Dari <em>Dilan 1990</em> yang ringan hingga <em>Perahu Kertas</em> yang lebih kontemplatif, roman Indonesia mencerminkan beragam wajah cinta dan hubungan manusia. Yang membedakan roman Indonesia dari yang lain adalah kuatnya nuansa lokal — setting, humor, dan dinamika sosial yang sangat khas.</p>

<h3>Fiksi Sejarah</h3>
<p>Genre yang semakin populer dalam satu dekade terakhir. Penulis seperti <strong>Leila S. Chudori</strong> dan <strong>Ratih Kumala</strong> (<em>Gadis Kretek</em>) berhasil mengemas sejarah Indonesia yang kompleks ke dalam narasi yang memikat. Fiksi sejarah Indonesia sering kali juga berfungsi sebagai upaya merekam dan meluruskan ingatan kolektif bangsa.</p>

<h3>Sastra Magis Realisme</h3>
<p>Mengikuti tradisi yang dipopulerkan oleh Gabriel Garcia Marquez, beberapa penulis Indonesia mengadopsi gaya ini dengan sangat baik. <strong>Eka Kurniawan</strong> adalah nama paling menonjol. Dalam karya-karyanya, kejadian supernatural berbaur alami dengan kehidupan sehari-hari, menciptakan efek yang sekaligus indah dan menggelisahkan.</p>

<h2>Dari Mana Memulai?</h2>
<p>Untuk pembaca pemula yang ingin menjelajahi sastra Indonesia modern, berikut jalur yang disarankan:</p>
<ol>
  <li>Mulai dengan <strong>Laskar Pelangi</strong> atau <strong>Perahu Kertas</strong> untuk merasakan daya tarik sastra Indonesia tanpa hambatan bahasa atau kompleksitas tema yang berat.</li>
  <li>Lanjutkan ke <strong>Laut Bercerita</strong> atau <strong>Gadis Kretek</strong> untuk merasakan fiksi sejarah yang kaya.</li>
  <li>Setelah itu, siapkan dirimu untuk <strong>Bumi Manusia</strong> — dan bersiaplah terkesan.</li>
</ol>
<p>Sastra Indonesia bukan hanya hiburan. Ia adalah cermin bangsa — penuh retak, keindahan, dan kebenaran yang kadang menyakitkan namun perlu didengar.</p>
',
            ],
            [
                'title'       => 'Review: Atomic Habits — Buku yang Mengubah Rutinitas',
                'category'    => 'Review',
                'cover_color' => '#2C2C3A',
                'excerpt'     => 'James Clear merangkum psikologi perilaku menjadi panduan praktis.',
                'content'     => '
<p><strong>Judul:</strong> Atomic Habits<br>
<strong>Penulis:</strong> James Clear<br>
<strong>Genre:</strong> Self-Help / Psikologi Perilaku<br>
<strong>Rating Novella:</strong> ★★★★★ (4.7/5)</p>

<p>Ada banyak buku tentang kebiasaan. Tapi Atomic Habits berhasil melakukan sesuatu yang jarang dicapai oleh genre self-help: ia mengubah cara kita berpikir tentang perubahan perilaku secara fundamental, bukan hanya memberikan daftar tips yang menguap dalam seminggu.</p>

<h2>Apa yang Membuat Buku Ini Berbeda?</h2>
<p>Premis utama buku ini adalah konsep <em>aggregation of marginal gains</em> — perbaikan 1% setiap hari menghasilkan peningkatan 37 kali lipat dalam setahun. Sebaliknya, kemunduran 1% setiap hari membawamu ke titik nol dalam kurun waktu yang sama. Matematikanya sederhana, tapi implikasinya mengubah cara kita memandang progres.</p>

<p>James Clear juga memperkenalkan <strong>Four Laws of Behavior Change</strong> — kerangka yang bisa diterapkan untuk membangun kebiasaan baik maupun menghapus kebiasaan buruk:</p>
<ol>
  <li><strong>Make it obvious</strong> — jadikan pemicunya terlihat jelas</li>
  <li><strong>Make it attractive</strong> — jadikan prosesnya menarik</li>
  <li><strong>Make it easy</strong> — kurangi hambatan sebisa mungkin</li>
  <li><strong>Make it satisfying</strong> — berikan reward yang segera</li>
</ol>
<p>Untuk menghapus kebiasaan buruk, cukup balik keempat hukum ini: buat pemicunya tidak terlihat, tidak menarik, sulit dilakukan, dan tidak memuaskan.</p>

<h2>Yang Paling Berkesan</h2>
<p>Salah satu konsep yang paling berkesan adalah <strong>identity-based habits</strong>. Clear berargumen bahwa perubahan yang bertahan lama bukan dimulai dari hasil yang ingin dicapai (outcome), tapi dari identitas yang ingin diwujudkan. Bukan "aku ingin berhenti merokok" tapi "aku bukan perokok." Bukan "aku ingin olahraga" tapi "aku adalah orang yang aktif bergerak." Pergeseran naratif internal ini, menurut Clear, adalah kunci keberlanjutan.</p>

<h2>Kekurangan</h2>
<p>Jika ada kritik, buku ini kadang terasa terlalu optimis. Tidak semua kebiasaan buruk bisa diatasi dengan "membuat pemicunya tidak terlihat" — ada kasus-kasus di mana faktor psikologis, trauma, atau kondisi mental membutuhkan pendekatan yang jauh lebih kompleks dari sekadar sistem habit. Clear tidak membahas ini dengan cukup mendalam.</p>

<p>Selain itu, beberapa konsep terasa seperti pengulangan dari buku-buku sebelumnya (terutama <em>The Power of Habit</em> karya Charles Duhigg), meski Clear menyajikannya dengan lebih terstruktur dan mudah dipraktikkan.</p>

<h2>Untuk Siapa Buku Ini?</h2>
<p>Atomic Habits cocok untuk siapa saja yang merasa terjebak dalam siklus "mulai semangat, lalu menyerah" berulang kali. Buku ini tidak akan memberikan motivasi sesaat — ia memberikan sistem. Dan sistem yang baik jauh lebih bertahan lama dari motivasi terbaik sekalipun.</p>

<h2>Kesimpulan</h2>
<p>Atomic Habits adalah salah satu buku self-help terbaik yang pernah ditulis — bukan karena isinya revolusioner, tapi karena ia berhasil mengemas pengetahuan psikologi perilaku yang kompleks menjadi sesuatu yang bisa langsung diterapkan oleh siapa saja. Jika kamu hanya akan membaca satu buku self-help tahun ini, jadikan ini pilihannya.</p>
',
            ],
            [
                'title'       => 'Kenapa Membaca Buku Fisik Lebih Baik dari E-book?',
                'category'    => 'Opini',
                'cover_color' => '#E8A0B8',
                'excerpt'     => 'Di era digital, buku fisik masih punya keunggulan yang tidak tergantikan.',
                'content'     => '
<p>Setiap kali seseorang terlihat membaca buku fisik di kafe atau transportasi umum, hampir selalu ada yang berkomentar: "Kenapa tidak pakai e-book saja? Lebih praktis." Dan ya, mereka tidak salah — e-book memang praktis. Tapi praktis bukan satu-satunya parameter yang penting dalam membaca.</p>

<p>Sebagai seseorang yang pernah beralih sepenuhnya ke e-book selama dua tahun, lalu kembali lagi ke buku fisik, aku punya perspektif dari kedua sisi. Dan inilah alasan mengapa buku fisik, bagiku dan bagi banyak pembaca lainnya, tetap tak tergantikan.</p>

<h2>1. Retensi Informasi yang Lebih Baik</h2>
<p>Beberapa penelitian di bidang kognitif — termasuk studi dari University of Stavanger, Norwegia — menunjukkan bahwa pembaca teks fisik cenderung memiliki pemahaman dan daya ingat yang lebih baik dibanding pembaca layar. Diduga ini berkaitan dengan <em>haptic feedback</em> — sensasi fisik memegang buku, membolak-balik halaman, dan merasakan seberapa tebal bagian yang sudah dan belum dibaca — yang membantu otak membentuk "peta spasial" dari teks.</p>
<p>Dengan e-book, semua halaman terasa sama. Tidak ada sensasi fisik yang memperkuat ingatan tentang di mana kamu membaca sesuatu yang penting.</p>

<h2>2. Minim Distraksi</h2>
<p>Membaca di tablet atau smartphone berarti notifikasi WhatsApp, Instagram, dan email selalu mengintai. Bahkan e-reader khusus seperti Kindle sekalipun sering menggiurkan untuk mengecek kamus, menambahkan highlight, atau berpindah ke buku lain. Buku fisik memaksamu untuk hadir sepenuhnya — tidak ada pilihan lain kecuali membaca.</p>

<h2>3. Tidak Ada Kelelahan Mata dari Layar</h2>
<p>Delapan jam menatap layar komputer saat bekerja, lalu malam harinya melanjutkan membaca di layar lagi? Matamu akan protes. Buku fisik — dengan cahaya lampu yang cukup — jauh lebih ramah untuk mata, terutama menjelang tidur. Ini bukan sekadar perasaan: blue light dari layar memang terbukti mengganggu produksi melatonin dan kualitas tidur.</p>

<h2>4. Pengalaman Membaca yang Lebih Kaya Secara Sensoris</h2>
<p>Aroma kertas buku baru — atau buku lama sekalipun — adalah pengalaman yang tidak bisa direplikasi oleh teknologi. Suara halaman yang dibolak-balik, rasa buku di tangan, coretan catatan kecil di margin — ini semua adalah bagian dari pengalaman membaca yang membuat aktivitas ini terasa bermakna dan personal.</p>

<h2>5. Tidak Bergantung pada Baterai atau Sinyal</h2>
<p>Ini terdengar sepele, tapi sungguh menyebalkan ketika sedang di titik paling menegangkan sebuah novel, lalu bateraimu habis. Buku fisik selalu "menyala" — tidak peduli apakah kamu di pegunungan, di dalam pesawat, atau di tengah pemadaman listrik.</p>

<h2>Tapi E-book Juga Ada Nilainya</h2>
<p>Tentu saja, ini bukan argumen bahwa e-book tidak berguna. E-book unggul dalam portabilitas (membawa satu perangkat yang berisi ratusan buku adalah kemudahan nyata), aksesibilitas (fitur penyesuaian font sangat membantu bagi pembaca dengan gangguan penglihatan), dan harga (banyak judul klasik tersedia gratis).</p>
<p>Bagi mereka yang sering bepergian atau punya keterbatasan ruang penyimpanan, e-book adalah solusi yang masuk akal.</p>

<h2>Kesimpulan</h2>
<p>Debat buku fisik vs. e-book sebenarnya tidak perlu dimenangkan oleh salah satu pihak. Yang paling penting adalah kamu membaca — dalam format apa pun. Namun jika kamu punya pilihan dan punya ruang untuk koleksi fisik, cobalah kembali ke buku cetak untuk beberapa waktu. Mungkin kamu akan menemukan pengalaman membaca yang lebih dalam dari yang kamu ingat.</p>
',
            ],
            [
                'title'       => 'Daftar Buku Finansial untuk Mahasiswa',
                'category'    => 'Rekomendasi',
                'cover_color' => '#EF9F27',
                'excerpt'     => 'Mulai belajar finansial dari sekarang — cocok untuk usia 20-an.',
                'content'     => '
<p>Tidak ada yang mengajarkan kita cara mengelola uang di bangku sekolah. Padahal, keputusan finansial yang diambil di usia 20-an — menabung atau tidak, berinvestasi atau menunda, memahami hutang baik dan buruk — memiliki dampak yang bergemuruh hingga puluhan tahun ke depan.</p>

<p>Kabar baiknya: kamu tidak perlu kursus mahal untuk mulai melek finansial. Beberapa buku berikut bisa menjadi mentormu — dan semuanya tersedia di Novella.</p>

<h2>1. Rich Dad Poor Dad — Robert Kiyosaki</h2>
<p>Buku wajib pertama untuk siapa pun yang baru memulai perjalanan finansial. Kiyosaki membandingkan dua perspektif tentang uang — "ayah miskin" yang bekerja keras untuk uang, dan "ayah kaya" yang membuat uang bekerja untuknya. Konsep aset vs. liabilitas yang ia perkenalkan sederhana namun mengubah cara pandang banyak orang. Catatan: ambil idenya, bukan semua sarannya secara literal.</p>

<h2>2. The Psychology of Money — Morgan Housel</h2>
<p>Ini mungkin buku finansial terbaik yang ditulis dalam dekade terakhir. Housel berargumen bahwa keputusan finansial kita bukan soal angka dan logika — ia soal psikologi, emosi, dan pengalaman masa lalu. Dengan 19 esai pendek yang masing-masing bisa dibaca mandiri, buku ini sangat cocok untuk mahasiswa yang punya waktu terbatas.</p>

<h2>3. Filosofi Teras — Henry Manampiring</h2>
<p>Mungkin terlihat tidak relevan untuk daftar ini, tapi stoisisme adalah fondasi mental yang sangat berguna untuk kesehatan finansial. Kemampuan membedakan apa yang dalam kendalimu dan apa yang tidak — termasuk fluktuasi pasar — adalah keterampilan yang sering diabaikan di buku finansial konvensional.</p>

<h2>4. Zero to One — Peter Thiel</h2>
<p>Lebih fokus pada entrepreneurship daripada keuangan personal, tapi sangat relevan bagi mahasiswa yang berpikir tentang karier atau membangun bisnis. Thiel mempertanyakan asumsi-asumsi konvensional tentang kompetisi dan nilai — bacaan yang memprovokasi pikiran dengan cara terbaik.</p>

<h2>5. Atomic Habits — James Clear</h2>
<p>Lagi, bukan buku finansial secara langsung — tapi kebiasaan finansial yang baik (mencatat pengeluaran, menabung otomatis, menghindari pembelian impulsif) adalah kebiasaan perilaku. Dan tidak ada buku yang lebih baik dari Atomic Habits untuk membangun kebiasaan yang bertahan lama.</p>

<h2>Bonus: Prinsip Finansial Sederhana untuk Mahasiswa</h2>
<p>Sambil membaca buku-buku di atas, ada beberapa prinsip dasar yang bisa langsung diterapkan:</p>
<ul>
  <li><strong>50/30/20 rule</strong>: 50% untuk kebutuhan, 30% keinginan, 20% tabungan/investasi</li>
  <li>Catat pengeluaran selama 30 hari — kamu akan terkejut ke mana uangmu pergi</li>
  <li>Dana darurat minimal 3x pengeluaran bulanan sebelum mulai investasi</li>
  <li>Mulai reksa dana atau saham meski dengan Rp 10.000 — yang penting mulai dan konsisten</li>
</ul>

<p>Literasi finansial bukan tentang menjadi kaya cepat. Ia tentang membuat keputusan yang tenang dan sadar dengan uang yang kamu miliki — berapapun jumlahnya.</p>
',
            ],
            [
                'title'       => 'Pramoedya Ananta Toer: Penulis yang Mengubah Sastra Asia',
                'category'    => 'Edukasi',
                'cover_color' => '#9A8ABB',
                'excerpt'     => 'Mengenal sosok Pramoedya, penulis Indonesia paling banyak diterjemahkan.',
                'content'     => '
<p>Dalam sejarah sastra Asia, sangat sedikit penulis yang meninggalkan jejak sedalam Pramoedya Ananta Toer. Karya-karyanya telah diterjemahkan ke lebih dari 40 bahasa, dibaca di lebih dari 50 negara, dan ia sempat beberapa kali masuk nominasi Nobel Sastra — sebuah pencapaian yang belum pernah dicapai penulis Indonesia lainnya.</p>

<p>Namun di negeri sendiri, ia justru sempat dilarang. Buku-bukunya dibakar. Ia dipenjara tanpa pengadilan selama 14 tahun. Dan ironisnya, justru dari penjara itulah lahir karyanya yang paling agung.</p>

<h2>Masa Muda dan Awal Karier</h2>
<p>Pramoedya lahir pada 6 Februari 1925 di Blora, Jawa Tengah. Ia tumbuh dalam keluarga sederhana — ayahnya seorang guru, ibunya pedagang. Sejak muda ia sudah gemar menulis, dan ketika Indonesia dijajah Jepang, ia sempat bekerja sebagai juru ketik untuk kantor berita Jepang — pengalaman yang kelak banyak mewarnai tulisan-tulisannya tentang kolonialisme.</p>

<p>Karya pertamanya, <em>Kranji-Bekasi Jatuh</em>, terbit tahun 1947 — ia tulis saat berusia 22 tahun, ketika masih aktif sebagai pejuang kemerdekaan. Sejak itu, ia tidak pernah berhenti menulis.</p>

<h2>Tetralogi Buru: Mahakarya dari Balik Jeruji</h2>
<p>Pada 1965, setelah peristiwa G30S, Pramoedya ditangkap oleh rezim Orde Baru dan diasingkan ke Pulau Buru selama 14 tahun tanpa proses pengadilan. Di sana, tanpa akses ke pena dan kertas dalam waktu lama, ia <em>mendongengkan</em> cerita-ceritanya kepada sesama tahanan — sebuah tradisi oral yang kemudian berhasil dituliskan ketika ia akhirnya mendapat akses ke kertas.</p>

<p>Hasilnya adalah <strong>Tetralogi Buru</strong> — empat novel yang kini diakui sebagai puncak sastra Indonesia:</p>
<ul>
  <li><em>Bumi Manusia</em> (1980)</li>
  <li><em>Anak Semua Bangsa</em> (1980)</li>
  <li><em>Jejak Langkah</em> (1985)</li>
  <li><em>Rumah Kaca</em> (1988)</li>
</ul>
<p>Keempat novel ini mengikuti perjalanan Minke, pemuda pribumi terpelajar yang menyadari ketidakadilan kolonialisme dan perlahan menemukan kesadarannya sebagai bangsa.</p>

<h2>Pengaruh dan Warisan</h2>
<p>Pengaruh Pramoedya melampaui sastra. Ia mengajarkan generasi penulis Indonesia untuk tidak takut berhadapan dengan kebenaran yang tidak nyaman — bahwa sastra bisa dan harus menjadi bentuk perlawanan. Penulis-penulis seperti Leila S. Chudori dan Eka Kurniawan mengakui besarnya utang mereka kepada Pramoedya.</p>

<p>Di luar Indonesia, ia dibandingkan dengan Tolstoy, Garcia Marquez, dan Ngugi wa Thiong\'o. Edward Said, pemikir post-kolonialisme terkemuka, menyebut <em>Bumi Manusia</em> sebagai salah satu novel terpenting abad ke-20.</p>

<h2>Warisan yang Hidup</h2>
<p>Pramoedya meninggal pada 30 April 2006 di Jakarta, pada usia 81 tahun. Tapi karya-karyanya terus hidup — semakin relevan di era ketika pertanyaan tentang identitas, keadilan, dan kekuasaan kembali mengemuka.</p>
<p>Jika kamu belum pernah membaca Pramoedya, mulailah dari <em>Bumi Manusia</em>. Satu halaman pertamanya saja sudah cukup untuk menjelaskan mengapa ia adalah penulis Indonesia terbesar sepanjang masa.</p>
',
            ],
            [
                'title'       => '5 Cara Membangun Kebiasaan Membaca Setiap Hari',
                'category'    => 'Tips',
                'cover_color' => '#5DCAA5',
                'excerpt'     => 'Tidak punya waktu membaca? Begini cara realistis membangun kebiasaannya.',
                'content'     => '
<p>"Aku ingin lebih banyak membaca" adalah salah satu resolusi yang paling sering diucapkan — dan paling sering gagal. Bukan karena orangnya malas, tapi karena cara membangun kebiasaannya salah. Sebagian besar orang memulai dengan target yang terlalu besar: "aku akan membaca satu jam setiap hari." Lalu ketika satu hari terlewat, seluruh sistem runtuh.</p>

<p>Berikut adalah lima pendekatan yang lebih realistis dan terbukti efektif.</p>

<h2>1. Mulai dari 10 Halaman Sehari — Bukan Lebih</h2>
<p>Sepuluh halaman terdengar terlalu sedikit? Justru itu kuncinya. Target yang terlalu kecil menghilangkan hambatan mental untuk memulai. Setelah kamu duduk dan membaca 10 halaman, sering kali kamu akan melanjutkan — karena sudah dalam "mode membaca." Tapi meski tidak lanjut, 10 halaman sehari berarti sekitar 3.650 halaman setahun, atau setara 12-15 buku. Itu lebih dari rata-rata orang membaca dalam hidupnya.</p>

<h2>2. Gantikan Scroll Media Sosial dengan Membaca</h2>
<p>Rata-rata orang Indonesia menghabiskan lebih dari 3 jam sehari di media sosial. Kamu tidak perlu menghapus semua itu — cukup ganti 20 menitnya dengan membaca. Taruh buku (atau e-reader) di tempat ponselmu biasa berada. Ketika tanganmu refleks ingin scrolling, jangkau buku itu sebagai gantinya. Habit stacking: gantikan pemicu yang sama dengan respons yang berbeda.</p>

<h2>3. Tetapkan "Waktu Membaca" yang Spesifik</h2>
<p>Kebiasaan yang bertahan adalah kebiasaan yang terikat pada waktu dan tempat tertentu. "Aku akan membaca sebelum tidur" jauh lebih kuat dari "aku akan membaca kalau ada waktu." Beberapa slot waktu yang bekerja dengan baik: 15 menit setelah bangun tidur (sebelum membuka ponsel), di perjalanan menuju kampus/kerja, atau 30 menit sebelum tidur sebagai ritual pengganti layar.</p>

<h2>4. Pilih Buku yang Memang Kamu Ingin Baca — Bukan yang "Seharusnya" Dibaca</h2>
<p>Salah satu sabotase terbesar terhadap kebiasaan membaca adalah membaca buku yang terasa seperti kewajiban. Jika kamu tidak menikmatinya di halaman 50, berhentilah dan pilih yang lain. Tidak ada aturan yang mengharuskanmu menyelesaikan buku yang membosankan. Temukan genre atau penulis yang membuatmu tidak sabar untuk melanjutkan — itu adalah fondasi kebiasaan yang berkelanjutan.</p>

<h2>5. Buat Lingkungan yang Mendukung</h2>
<p>Lingkungan membentuk perilaku lebih dari niat. Beberapa hal praktis yang bisa dilakukan:</p>
<ul>
  <li>Taruh buku di meja makan, meja kerja, atau di samping tempat tidur — di mana pun kamu sering berada</li>
  <li>Matikan notifikasi ponsel selama sesi membaca, meski hanya 20 menit</li>
  <li>Bergabung dengan komunitas baca atau tantangan membaca (misalnya Goodreads Reading Challenge) — akuntabilitas sosial sangat ampuh</li>
  <li>Beli buku yang ingin kamu baca sebelum selesai membaca yang sekarang, sehingga selalu ada "antrian" yang menggoda</li>
</ul>

<h2>Bonus: Tentang "Tidak Punya Waktu"</h2>
<p>Jika kamu benar-benar merasa tidak punya waktu, coba hitung: berapa menit sehari yang kamu habiskan menunggu — antrian, lampu merah, loading aplikasi? Itu semua adalah waktu yang bisa diisi dengan membaca. Audiobook juga bisa menjadi solusi untuk waktu-waktu seperti olahraga, memasak, atau commute.</p>

<p>Membaca bukan soal punya waktu. Ia soal menjadikan membaca sebagai prioritas yang mendapat waktu. Dan seperti semua kebiasaan baik, ia dimulai dari satu langkah kecil yang konsisten — bukan lompatan besar yang tidak bertahan.</p>
',
            ],
        ];
        foreach ($articles as $article) { Article::create($article); }
    }
}