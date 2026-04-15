<?php

namespace App\Controllers;

class Artikel extends BaseController
{
    private $artikel = [
        [
            'id' => 1,
            'judul' => 'Eksplorasi CodeIgniter 4',
            'gambar' => 'https://images.unsplash.com/photo-1599507593499-a3f7d7d97667?auto=format&fit=crop&w=800&q=80',
            'kategori' => 'Backend',
            'isi' => "CodeIgniter 4 adalah framework PHP yang ringan, cepat, dan sangat direkomendasikan untuk pengembangan web modern dengan performa tinggi. Dibandingkan dengan versi pendahulunya, CI4 telah ditulis ulang sepenuhnya untuk mendukung PHP 7.4+ dan memanfaatkan fitur-fitur modern seperti namespaces dan autoloading yang efisien.\n\n" .
                     "Salah satu keunggulan utama dari CodeIgniter adalah konfigurasinya yang sangat minim (zero-configuration). Anda bisa langsung mulai ngoding beberapa menit setelah mengunduhnya tanpa harus dipusingkan dengan setup environment yang rumit. Dokumentasinya pun sangat lengkap dan mudah dipahami, menjadikannya pilihan favorit bagi pemula maupun profesional.\n\n" .
                     "Selain itu, CI4 memiliki footprint yang sangat kecil, sehingga aplikasi yang dihasilkan berjalan sangat mulus bahkan di server dengan spesifikasi rendah. Dengan arsitektur MVC (Model-View-Controller) yang ketat, keamanan bawaan seperti perlindungan CSRF dan XSS, CI4 membuktikan bahwa framework ringan juga bisa sangat tangguh."
        ],
        [
            'id' => 2,
            'judul' => 'Ekosistem Laravel Modern',
            'gambar' => 'https://images.unsplash.com/photo-1533709752211-118fcaf03314?auto=format&fit=crop&w=800&q=80',
            'kategori' => 'Backend',
            'isi' => "Laravel telah memantapkan dirinya sebagai rajanya framework PHP di era modern. Dengan sintaks yang elegan dan ekspresif, Laravel mengubah proses penulisan kode backend yang tadinya melelahkan menjadi sebuah pengalaman yang menyenangkan bagi developer.\n\n" .
                     "Fitur andalannya, Eloquent ORM, memungkinkan interaksi dengan database menggunakan pendekatan *Object-Oriented* yang sangat intuitif. Kita tidak perlu lagi menulis query SQL mentah yang panjang, cukup gunakan *method chaining* yang mudah dibaca. Belum lagi fitur Blade Templating Engine yang membuat penulisan tampilan (view) menjadi sangat bersih.\n\n" .
                     "Namun, yang membuat Laravel benar-benar bersinar adalah ekosistemnya. Mulai dari Laravel Forge untuk deployment, Horizon untuk antrian (queue), hingga Sanctum untuk autentikasi API. Semuanya sudah disediakan. Menguasai Laravel berarti Anda memiliki alat yang lengkap untuk membangun aplikasi dari skala kecil hingga enterprise."
        ],
        [
            'id' => 3,
            'judul' => 'Mastering JavaScript ES6',
            'gambar' => 'https://images.unsplash.com/photo-1579468118864-1b9ea3c0db4a?auto=format&fit=crop&w=800&q=80',
            'kategori' => 'Frontend',
            'isi' => "JavaScript saat ini bukan lagi sekadar bahasa untuk membuat animasi sederhana di browser. Ia telah berevolusi menjadi salah satu bahasa pemrograman paling kuat dan serbaguna di dunia. Rilisnya ECMAScript 2015 (ES6) adalah tonggak sejarah yang mengubah cara kita menulis JavaScript selamanya.\n\n" .
                     "Fitur-fitur baru seperti Arrow Functions (`=>`) membuat penulisan fungsi menjadi jauh lebih ringkas. *Destructuring assignment* memudahkan kita membongkar isi array atau objek ke dalam variabel terpisah hanya dengan satu baris kode. Lalu ada *Template Literals* yang membuat penggabungan string dan variabel menjadi sangat rapi tanpa perlu menggunakan tanda tambah berulang kali.\n\n" .
                     "Pemahaman yang kuat tentang ES6+ adalah syarat mutlak sebelum Anda terjun ke framework modern seperti React, Vue, atau Angular. Menguasai *Promises* dan *Async/Await* juga sangat krusial untuk menangani operasi asinkronus seperti mengambil data dari API, yang merupakan inti dari web modern saat ini."
        ],
        [
            'id' => 4,
            'judul' => 'Masa Depan React.js',
            'gambar' => 'https://images.unsplash.com/photo-1633356122544-f134324a6cee?auto=format&fit=crop&w=800&q=80',
            'kategori' => 'Frontend',
            'isi' => "Sejak diperkenalkan oleh Facebook (sekarang Meta), React.js telah merevolusi cara kita memikirkan antarmuka pengguna (UI). Konsep utamanya adalah membagi antarmuka web yang kompleks menjadi komponen-komponen kecil yang independen dan dapat digunakan kembali (reusable).\n\n" .
                     "Kunci dari performa kilat React adalah Virtual DOM. Alih-alih memperbarui seluruh halaman web setiap kali ada perubahan data, React hanya memperbarui bagian (komponen) spesifik yang datanya berubah. Ini membuat aplikasi terasa sangat cepat dan responsif layaknya aplikasi native di smartphone.\n\n" .
                     "Dengan diperkenalkannya *React Hooks* pada versi 16.8, developer kini bisa menggunakan *state* dan fitur React lainnya tanpa harus menulis *Class*. Hal ini membuat kode menjadi jauh lebih bersih dan fungsional. Ditambah dengan kehadiran framework seperti Next.js yang menangani *Server-Side Rendering* (SSR), masa depan ekosistem React terlihat semakin solid dan tak tertandingi."
        ],
        [
            'id' => 5,
            'judul' => 'Desain Modern dengan Tailwind CSS',
            'gambar' => 'https://images.unsplash.com/photo-1587620962725-abab7fe55159?auto=format&fit=crop&w=800&q=80',
            'kategori' => 'Design',
            'isi' => "Jika Anda lelah memikirkan nama class CSS yang unik (seperti `wrapper-inner-box-v2`) atau bolak-balik antara file HTML dan CSS, maka Tailwind CSS adalah jawabannya. Tailwind mengusung konsep *Utility-First*, yang berarti mereka menyediakan class kecil-kecil yang langsung mengatur *style* spesifik (seperti `flex`, `pt-4`, `text-center`).\n\n" .
                     "Awalnya, melihat HTML yang dipenuhi oleh belasan class Tailwind mungkin terasa mengintimidasi dan terkesan berantakan. Namun, setelah mencoba menggunakannya dalam satu atau dua proyek, produktivitas Anda akan meningkat drastis. Anda bisa mendesain UI secara utuh langsung dari dalam file HTML atau file komponen (seperti React/Vue).\n\n" .
                     "Keuntungan terbesarnya adalah konsistensi *design system*. Tailwind membatasi pilihan warna, ukuran font, dan jarak (spacing) pada nilai-nilai yang sudah dikurasi dan harmonis secara visual. Hasilnya? Aplikasi web Anda akan terlihat dirancang oleh desainer profesional, meskipun Anda hanya seorang developer backend."
        ],
        [
            'id' => 6,
            'judul' => 'Optimalisasi Database MySQL',
            'gambar' => 'https://images.unsplash.com/photo-1544383835-bda2bc66a55d?auto=format&fit=crop&w=800&q=80',
            'kategori' => 'Database',
            'isi' => "Membangun aplikasi yang berjalan cepat saat jumlah datanya masih sedikit itu mudah. Namun, ujian sesungguhnya bagi seorang web developer adalah ketika tabel di dalam database mulai dipenuhi oleh ratusan ribu hingga jutaan baris data. Di sinilah optimasi database, khususnya MySQL, menjadi sangat penting.\n\n" .
                     "Teknik pertama dan paling krusial adalah *Indexing*. Tanpa index, database harus memindai seluruh tabel baris per baris (Full Table Scan) untuk mencari satu data. Dengan menambahkan index pada kolom yang sering dicari atau digunakan dalam relasi (Foreign Key), kecepatan pencarian bisa meningkat ribuan kali lipat. Namun hati-hati, index yang berlebihan justru akan memperlambat proses Insert dan Update.\n\n" .
                     "Selain itu, hindari kebiasaan mengambil data yang tidak perlu. Menggunakan `SELECT *` saat Anda hanya butuh kolom `nama` dan `email` adalah pemborosan memori. Pahami juga bagaimana cara mengatasi N+1 Query Problem menggunakan *Eager Loading* di framework Anda, agar aplikasi tidak melakukan query berulang ke database dalam sebuah looping."
        ]
    ];

    public function index()
    {
        return view('home', [
            'artikel' => $this->artikel,
            'title' => 'Home'
        ]);
    }

    public function detail($id)
    {
        $data = null;

        foreach ($this->artikel as $a) {
            if ($a['id'] == $id) {
                $data = $a;
            }
        }

        if (!$data) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound("Artikel tidak ditemukan");
        }

        return view('detail', [
            'artikel' => $data,
            'title' => $data['judul']
        ]);
    }

    public function tentang()
    {
        return view('tentang', ['title' => 'Tentang']);
    }

    public function tambah()
    {
        return view('tambah', ['title' => 'Tambah Artikel']);
    }
}