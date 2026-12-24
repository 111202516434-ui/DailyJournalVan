<?php
include "koneksi.php";
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>My Car Spot Journal</title>
    <link rel="icon" href="img/gambarivan1.png" />
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css"
    />
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
      rel="stylesheet"
      integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
      crossorigin="anonymous"
    />
  </head>
  <body>
    <nav class="navbar navbar-expand-lg bg-body-tertiary sticky-top">
      <div class="container">
        <a class="navbar-brand" href="#">My Car Spot Journal</a>
        <button
          class="navbar-toggler"
          type="button"
          data-bs-toggle="collapse"
          data-bs-target="#navbarSupportedContent"
          aria-controls="navbarSupportedContent"
          aria-expanded="false"
          aria-label="Toggle navigation"
        >
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
          <ul class="navbar-nav ms-auto mb-2 mb-lg-0 text-dark">
            <li class="nav-item">
              <a class="nav-link" href="#">Home</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="#article">Article</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="#gallery">Gallery</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="#schedule">Schedule</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="#about-me">About Me</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="login.php" target="_blank">Login</a>
            </li>
            <li class="nav-item">
              <button id="btnDark" class="btn btn-dark">
                <i class="bi bi-moon-stars-fill" title="Dark"></i>
              </button>
            </li>
            <li class="nav-item">
              <button id="btnLight" class="btn btn-danger">
                <i class="bi bi-brightness-high" title="Light"></i>
              </button>
            </li>
          </ul>
        </div>
      </div>
    </nav>
    <section id="hero" class="text-center p-5 bg-primary-subtle text-sm-start">
      <div class="container">
        <div class="d-sm-flex flex-sm-row-reverse align-items-center">
          <img src="img/gambarivan2.png" class="img-fluid" width="300" />
          <div>
            <h1 class="fw-bold display-4">
              Find your favorite cars and photos of them here
            </h1>
            <h4 class="lead display-6">
              Semua Mobil Favorit Saya, saya masukan di sini silahkan di lihat
            </h4>
            <span id="tanggal"></span>
            <span id="jam"></span>
          </div>
        </div>
      </div>
    </section>
    <?php
    $sql = "SELECT * FROM article ORDER BY tanggal DESC";
    $hasil = $conn->query($sql);
    ?>
    <section id="article" class="text-center p-5">
      <div class="container">
        <h1 class="fw-bold display-4 pb-3">article</h1>
        <div
          class="row row-cols-1 row-cols-md-3 g-4 justify-content-center"
        >
          <?php
          while ($row = $hasil->fetch_assoc()) {
          ?>
          <div class="col">
            <div class="card h-100">
              <img src="img/<?= $row['gambar'] ?>" class="card-img-top" alt="..." />
              <div class="card-body">
                <h5 class="card-title"><?= $row['judul'] ?></h5>
                <p class="card-text">
                  <?= $row['isi'] ?>
                </p>
              </div>
              <div class="card-footer">
                <small class="text-body-secondary"><?= $row['tanggal'] ?></small>
              </div>
            </div>
          </div>
          <?php
          }
          ?>
        </div>
      </div>
    </section>
    <section id="gallery" class="text-center p-5 bg-primary-subtle">
      <div class="container">
        <h1 class="fw-bold display-4 pb-3">gallery</h1>
        <div id="carouselExample" class="carousel slide">
          <div class="carousel-inner">
            <div class="carousel-item active">
              <img src="img/gambarivan8.jpg" class="d-block w-100" alt="...">
            </div>
            <div class="carousel-item">
              <img src="img/gambarivan9.jpg" class="d-block w-100" alt="...">
            </div>
            <div class="carousel-item">
              <img src="img/gambarivan10.jpg" class="d-block w-100" alt="...">
            </div>
            <div class="carousel-item">
              <img src="img/gambarivan11.jpg" class="d-block w-100" alt="...">
            </div>
            <div class="carousel-item">
              <img src="img/gambarivan12.jpg" class="d-block w-100" alt="...">
            </div>
          </div>
          <button
            class="carousel-control-prev"
            type="button"
            data-bs-target="#carouselExample"
            data-bs-slide="prev"
          >
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
          </button>
          <button
            class="carousel-control-next"
            type="button"
            data-bs-target="#carouselExample"
            data-bs-slide="next"
          >
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
          </button>
        </div>
      </div>
    </section>
    <section id="schedule" class="text-center p-5">
      <div class="container">
        <h1 class="fw-bold display-4 pb-3">schedule</h1>
        <div class="row row-cols-2 row-cols-sm-3 g-4">
          <div class="col">
            <div class="card h-100 shadow-sm">
              <div class="card-body">
                <h5 class="card-title text-danger">Senin</h5>
                <p class="card-text">
                  Kuliah pagi, lalu belajar di kampus bersama teman lanjut jalan-jalan untuk melihat mobil
                </p>
              </div>
            </div>
          </div>
          <div class="col">
            <div class="card h-100 shadow-sm">
              <div class="card-body">
                <h5 class="card-title text-danger">Selasa</h5>
                <p class="card-text">
                  Kuliah dan praktikum, sore hari cari foto mobil dan coba-coba mobil yang boleh di coba
                </p>
              </div>
            </div>
          </div>
          <div class="col">
            <div class="card h-100 shadow-sm">
              <div class="card-body">
                <h5 class="card-title text-danger">Rabu</h5>
                <p class="card-text">
                  Belajar kelompok bersama teman dan mengerjakan tugas bersama teman setelah itu lanjut melihat-lihat mobil
                </p>
              </div>
            </div>
          </div>
          <div class="col col-sm-8">
            <div class="card h-100 shadow-sm">
              <div class="card-body">
                <h5 class="card-title text-danger">Kamis-Jumat</h5>
                <p class="card-text">
                  Kuliah seperti biasa, sore hari mampir ke tempat kumpul mobil untuk mengambil foto-foto
                </p>
              </div>
            </div>
          </div>
          <div class="col">
            <div class="card h-100 shadow-sm">
              <div class="card-body">
                <h5 class="card-title text-danger">Sabtu</h5>
                <p class="card-text">
                  Waktunya santai, ke acara komunitas mobil atau jalan-jalan di kota untuk melihat mobil-mobil modifikasi yang unik-unik
                </p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
    <section id="about-me" class="text-center p-5 bg-primary-subtle">
      <div class="container">
        <h1 class="fw-bold display-4 pb-3">about me</h1>
        <div class="d-sm-flex align-items-center">
          <img
            src="img/gambarivan13.png"
            class="img-fluid rounded-circle mb-4 mb-sm-0 me-sm-5"
            width="250"
          />
          <div>
            <p>
              Halo, nama saya Geovanni Ivan Setiawan, mahasiswa Teknik Informatika dengan nim A11.2025. Saya senang sekali melihat dan memotret mobil yang saya temui di jalan, Website ini saya buat sebagai tempat menyimpan semua mobil favorit saya jika kalian ingin mengambilnya silahkan saja
            </p>
          </div>
        </div>
      </div>
    </section>
    <footer class="text-center p-5">
      <div>
        <a href="#"><i class="bi bi-instagram h2 p-2 text-dark"></i></a>
        <a href="#"><i class="bi bi-twitter h2 p-2 text-dark"></i></a>
        <a href="#"><i class="bi bi-whatsapp h2 p-2 text-dark"></i></a>
      </div>
      <div>Geovanni &copy; 2026</div>
    </footer>
    <!-- Tombol Back to Top -->
    <button
      id="backToTop"
      class="btn btn-danger rounded-circle position-fixed bottom-0 end-0 m-3 d-none"
    >
      <i class="bi bi-arrow-up" title="Back to Top"></i>
    </button>
    <script
      src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
      integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
      crossorigin="anonymous"
    ></script>
    <script type="text/javascript">
      function tampilWaktu() {
        const waktu = new Date();

        const tanggal = waktu.getDate();
        const bulan = waktu.getMonth();
        const tahun = waktu.getFullYear();
        const jam = waktu.getHours();
        const menit = waktu.getMinutes();
        const detik = waktu.getSeconds();

        const arrBulan = ["1", "2", "3", "4", "5", "6", "7", "8", "9", "10", "11", "12"];

        const tanggal_full = tanggal + "/" + arrBulan[bulan] + "/" + tahun;
        const jam_full = jam + ":" + menit + ":" + detik;

        document.getElementById("tanggal").innerHTML = tanggal_full;
        document.getElementById("jam").innerHTML = jam_full;
      }

      setInterval(tampilWaktu, 1000);
    </script>
    <script type="text/javascript">
      const backToTop = document.getElementById("backToTop");

      window.addEventListener("scroll", function () {
        if (window.scrollY > 300) {
          backToTop.classList.remove("d-none");
          backToTop.classList.add("d-block");
        } else {
          backToTop.classList.remove("d-block");
          backToTop.classList.add("d-none");
        }
      });

      backToTop.addEventListener("click", function () {
        window.scrollTo({ top: 0, behavior: "smooth" });
      });
    </script>
    <script type="text/javascript">
      document.getElementById("btnDark").onclick = function () {
        document.body.classList.add("bg-dark", "text-white");

        document.getElementById("hero").classList.remove("bg-primary-subtle");
        document.getElementById("hero").classList.add("bg-secondary");
        document.getElementById("gallery").classList.remove("bg-primary-subtle");
        document.getElementById("gallery").classList.add("bg-secondary");
        document.getElementById("about-me").classList.remove("bg-primary-subtle");
        document.getElementById("about-me").classList.add("bg-secondary");

        const card = document.getElementsByClassName("card");
        for (let i = 0; i < card.length; i++) {
          card[i].classList.add("bg-secondary", "text-white");
        }

        const cardFooter = document.getElementsByClassName("card-footer");
        for (let i = 0; i < cardFooter.length; i++) {
          cardFooter[i].classList.add("bg-secondary-subtle");
        }

        const ikon = document.getElementsByClassName("h2");
        for (let i = 0; i < ikon.length; i++) {
          ikon[i].classList.remove("text-dark");
          ikon[i].classList.add("text-white");
        }
      };

      document.getElementById("btnLight").onclick = function () {
        document.body.classList.remove("bg-dark");
        document.body.classList.remove("text-white");

        document.getElementById("hero").classList.remove("bg-secondary");
        document.getElementById("hero").classList.add("bg-primary-subtle");
        document.getElementById("gallery").classList.remove("bg-secondary");
        document.getElementById("gallery").classList.add("bg-primary-subtle");
        document.getElementById("about-me").classList.remove("bg-secondary");
        document.getElementById("about-me").classList.add("bg-primary-subtle");

        const card = document.getElementsByClassName("card");
        for (let i = 0; i < card.length; i++) {
          card[i].classList.remove("bg-secondary");
          card[i].classList.remove("text-white");
        }

        const cardFooter = document.getElementsByClassName("card-footer");
        for (let i = 0; i < cardFooter.length; i++) {
          cardFooter[i].classList.remove("bg-secondary-subtle");
        }

        const ikon = document.getElementsByClassName("h2");
        for (let i = 0; i < ikon.length; i++) {
          ikon[i].classList.remove("text-white");
          ikon[i].classList.add("text-dark");
        }
      };
    </script>
  </body>
</html>