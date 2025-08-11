<?php 
// Sertakan file koneksi ke database
require 'koneksi.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Validasi input
    if (empty($_POST['name']) || empty($_POST['email']) || empty($_POST['message'])) {
        $message = "Mohon isi semua kolom.";
    } else {
        $name = htmlspecialchars($_POST['name']);
        $email = htmlspecialchars($_POST['email']);
        $userMessage = htmlspecialchars($_POST['message']);

        // Simpan data ke database
        try {
            $stmt = $pdo->prepare("INSERT INTO contact (name, email, message) VALUES (:name, :email, :message)");
            $stmt->execute([
                'name' => $name,
                'email' => $email,
                'message' => $userMessage
            ]);
            $message = "Terima kasih, $name! Anda telah mengirimkan pesan melalui menu kontak di website sekolah kami.";
        } catch (Exception $e) {
            $message = "Terjadi kesalahan: " . $e->getMessage();
        }

        // Menggunakan alert box untuk menampilkan pesan
        echo "<script>
            alert('$message');
        </script>";
        
        $stmt = $pdo->query("SELECT * FROM contact");
        $contact = $stmt->fetchAll();
    }
}
?> 

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>SMK NEGERI 4 BOJONEGORO</title>
        <style>@import url('https://fonts.googleapis.com/css2?family=Indie+Flower&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap');</style>
        <link rel="stylesheet" href="css/styles.css">
    </head>

    <body>
        <!-- header -->
        <header id="home">
            <nav>
                <img src="img/logo-smkn-4-bojonegoro.png" alt="logo">
                <ul class="nav-links">
                    <li><a href="#about">About</a></li>
                    <li><a href="#achievements">Achievements</a></li>
                    <li><a href="#location">Location</a></li>
                    <li><a href="#proli">Proli</a></li>
                    <li><a href="#contact-section">Contact</a></li>
                </ul>
                <a href="tampildata.php" class="register-now">Lihat Data</a>
            </nav>
            <div class="hero-section">
                <h1>SMK <span>NEGERI</span> 4 BOJONEGORO</h1>
                <p>Selamat datang di SMKN 4 Bojonegoro, pusat pendidikan vokasi unggulan yang mencetak generasi berprestasi, siap kerja, dan berkarakter. Bersama kami, raih masa depan cerah dan wujudkan impianmu!</p>
            </div>
        </header>

        <!-- about section -->
        <section id="about">
            <h1>Tentang Kami</h1>
            <p>Pendidikan adalah kunci menghadapi dinamika perubahan dunia, dan pemerintah, termasuk Pemerintah Provinsi Jawa Timur, sangat mendukung sektor ini sebagai investasi jangka panjang. SMK Negeri 4 Bojonegoro turut berkontribusi dalam dunia pendidikan dengan tanggung jawab besar. Berlokasi di Bojonegoro, sekolah ini berdiri di lahan 12.000 m², memiliki lebih dari 100 tenaga pendidik dan kependidikan, serta didukung berbagai fasilitas untuk pembelajaran kompetensi keahlian. Sebagai sekolah kejuruan, SMK ini dikenal dengan segudang prestasi yang diraihnya.</p>
            <div class="features">
                <div class="feature-item">
                    <h2>Visi</h2>
                    <p>Mencetak Lulusan yang Berprestasi, Trampil Dengan Iman dan Taqwa Kepada Allah SWT, Berbudi Luhur Dan Menjunjung Tinggi Nilai-Nilai Budaya Bangsa Serta Siap Bersaing Menghadapi Era Globalisasi Berbasis Informasi Dan Teknologi.</p>
                </div>
                <div class="feature-item misi">
                    <h2>Misi</h2>
                    <ul>
                        <li>Menciptakan lingkungan pembelajaran yang kondusif.</li>
                        <li>Menumbuh kembangkan semangat keunggulan dan bernalar sehat kepada peserta didik.</li>
                        <li>Mengembangkan bidang Rekayasa Perangkat Lunak guna menyongsong era Globalisasi Berbasis Informasi dan Teknologi dengan ruh kewirausahaan dan kemandirian.</li>
                    </ul>
                </div>
                <div class="feature-item">
                    <h2>Sejarah</h2>
                    <p>SMKN 4 Bojonegoro didirikan pada 18 Mei 2004 berdasarkan SK Bupati Bojonegoro nomor 188/143/KEP/412.42.2004. Awalnya, sekolah ini hanya memiliki dua jurusan, yaitu Geologi Pertambangan dan Teknik Pengelasan, dengan fasilitas gedung yang masih terbatas. Pada 2006, di bawah kepemimpinan Bapak Yusuf Sudarmawan, SMKN 4 Bojonegoro memperoleh gedung baru dan mulai meraih prestasi di berbagai tingkat.</p>
                </div>
            </div>
        </section>

        <!-- achievements section -->
        <section id="achievements">
        <h1>Prestasi</h1>
        <div class="prestasi-slider">
            <div class="prestasi-item">
                <img src="img/lomba01.jpg" alt="lomba MTQ">
                <div class="hover-content">
                    <h3>Juara 1</h3>
                    <p>MTQ Kabupaten Tuban</p>
                </div>
            </div>
            <div class="prestasi-item">
                <img src="img/lomba02.jpg" alt="lomba panggung budaya">
                <div class="hover-content">
                    <h3>Juara 1</h3>
                    <p>Panggung Budaya 2024</p>
                </div>
            </div>
            <div class="prestasi-item">
                <img src="img/lomba03.jpg" alt="lomba welding">
                <div class="hover-content">
                    <h3>Juara 3</h3>
                    <p>Welding Kategori 3G</p>
                </div>
            </div>
            <div class="prestasi-item">
                <img src="img/lomba04.jpg" alt="lomba karate">
                <div class="hover-content">
                    <h3>Juara 1</h3>
                    <p>Kejuaraan Karate Piala DANDIM 0813 Bojonegoro Kategori SMK - 60kg Putra</p>
                </div>
            </div>
        </div>
        </section>

        <!-- lokasi section -->
        <section id="location">
            <div class="card">
                <div class="card-map">
                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3949.329290412996!2d111.9054519!3d-7.1806395!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e77810651b96081%3A0xf1720c99ff09edce!2sSMK%20Negeri%204%20Bojonegoro!5e0!3m2!1sid!2sid!4v1692701371442!5m2!1sid!2sid" allowfullscreen></iframe>
                </div>
                <div class="card-info">
                    <h1>Lokasi</h1>
                    <div class="location-info">
                        <h3>SMK Negeri 4 Bojonegoro</h3>
                        <p>Jalan Raya Surabaya, Sukowati, Kapas, Sukolilo, Sukowati, Kec. Kapas, Kabupaten Bojonegoro, Jawa Timur 62181</p>
                        <p>Rating: 4.5 ⭐ (158 ulasan)</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- proli section -->
        <section class="proli" id="proli">
            <div class="container">
                <h1>Program Keahlian</h1>
                <div class="proli-slider">
                    <div class="proli-item">
                        <img src="img/logo_gp.png" alt="Geologi Pertambangan">
                        <h3>Geologi Pertambangan</h3>
                    </div>
                    <div class="proli-item">
                        <img src="img/logo_tp.png" alt="Teknik Pengelasan">
                        <h3>Teknik Pengelasan</h3>
                    </div>
                    <div class="proli-item">
                        <img src="img/logo_rpl.png" alt="Rekayasa Perangkat Lunak">
                        <h3>Rekayasa Perangkat Lunak</h3>                    
                    </div>
                </div>
                <div class="proli-slider">
                    <div class="proli-item">
                        <img src="img/logo_kl.png" alt="Kuliner">
                        <h3>Kuliner</h3>
                    </div>
                    <div class="proli-item">
                        <img src="img/logo_atr.png" alt="Agribisnis Teknik Ruminansia">
                        <h3>Agribisnis Teknik Ruminansia</h3>
                    </div>
                    <div class="proli-item">
                        <img src="img/logo_ph.png" alt="Perhotelan">
                        <h3>Perhotelan</h3>                    
                    </div>
                </div>
            </div>
        </section>

        <!-- contact section -->
        <section class="contact" id="contact-section">
        <div class="main">
            <h1>Contact Us</h1>
            <form action="" method="POST">
                <div class="name">
                    <label for="name">Name</label><br/>
                    <input type="text" name="name" id="name" required><br/>
                </div>
                <div class="email">
                    <label for="email">Email</label><br/>
                    <input type="email" name="email" id="email" required><br/>
                </div>
                <div class="clear"></div>
                <label for="message">Message</label><br/>
                <textarea name="message" id="message" required></textarea><br />
                <button class="submit" type="submit">Send Message</button>
                <button class="reset" type="reset">Reset</button>
            </form>
        </div>
        </section>

        <!-- footer -->
        <footer>
            <div class="footer-info">
                <div class="company-info">
                    <p>Kunjungi Kami</p>
                    <p>Jalan Raya Surabaya, Sukowati, Kapas, Sukolilo, Sukowati</p>
                    <p>Bojonegoro, Jawa Timur, 62181</p>
                    <p>(0353) 892418</p>
                    <p>smkn4bjn@gmail.com</p>
                </div>
                <div class="footer-links">
                    <ul>
                        <li><a href="#home">Home</a></li>
                        <li><a href="#about">About</a></li>
                        <li><a href="#achievements">Achievements</a></li>
                        <li><a href="#location">Location</a></li>
                        <li><a href="#proli">Proli</a></li>
                        <li><a href="#contact-section">Contact</a></li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
                <p>Made with ❤️ by Arkhan Hardian Ramadhani</p>
            </div>
        </footer>

        <script src="script.js"></script>
    </body>
</html>
