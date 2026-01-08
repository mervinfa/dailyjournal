<?php
include "koneksi.php"; 
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>UTS PBW 15679</title>
    <link rel="icon" href="assets/mervinatkly.webp">
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
      rel="stylesheet"
    />
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css"
    />
    <style>
      html {
        scroll-behavior: smooth;
      }
      .navbar-nav .nav-link.active {
        font-weight: bold;
        color: #0d6efd !important;
      }
      .navbar {
        background-color: #fff;
      }
      
    </style>
  </head>

  <!-- LINK VIDEO : https://drive.google.com/drive/folders/11e1d2bDu2_1zVRigXDDPI9TH2UrHlGiD?usp=sharing -->


  <body>
    <!-- Header -->
    <header class="sticky-top">
      <nav id="navbar" class="navbar navbar-expand-lg bg-body-tertiary shadow-sm">
        <div class="container-fluid">
          <a class="navbar-brand fw-bold" href="#">Mervin Pages</a>

          <!-- Tombol mode -->
          <div class="d-flex align-items-center ms-auto me-2">
            <button id="darkBtn" class="btn btn-sm bg-info-subtle rounded-3 me-2">
              <i class="bi bi-moon"></i>
            </button>
            <button id="lightBtn" class="btn btn-sm bg-danger-subtle rounded-3">
              <i class="bi bi-brightness-low-fill"></i>
            </button>
          </div>

          <!-- Toggler -->
          <button
            class="navbar-toggler"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#navbarNav"
            aria-controls="navbarNav"
            aria-expanded="false"
            aria-label="Toggle navigation"
          >
            <span class="navbar-toggler-icon"></span>
          </button>

          <!-- Menu -->
          <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto text-center">
              <li class="nav-item"><a class="nav-link active" href="#hero"><b>Home</b></a></li>
              <li class="nav-item"><a class="nav-link" href="#schedule">Schedule</a></li>
              <li class="nav-item"><a class="nav-link" href="#profile">Profile</a></li>
              <li class="nav-item"><a class="nav-link" href="login.php">LOGIN</a></li>
            </ul>
          </div>
        </div>
      </nav>
    </header>

    <!-- Hero -->
    <section id="hero" class="text-center p-5 bg-danger text-white">
      <div class="container">
        <div class="d-sm-flex flex-sm-row-reverse align-items-center">
          <img src="assets/kanyewest.webp" class="img-fluid mb-3 mb-sm-0" width="300" />
          <div>
            <h1 class="fw-bold display-4">Welcome to Mervin Web!</h1>
            <h4 class="lead display-6">
              Lorem ipsum dolor sit amet consectetur adipisicing elit. Eligendi
              assumenda impedit quis tempora debitis neque ullam dolor sint
              culpa id quia soluta laudantium numquam quasi eaque, sunt
              reiciendis aliquid quo.
            </h4>
            <h6>
              <span id="jam"></span>
              <span id="tanggal"></span>
            </h6>
          </div>
        </div>
      </div>
    </section>

    <!-- Article -->
   <!-- article begin -->
<section id="article" class="text-center p-5">
  <div class="container">
    <h1 class="fw-bold display-4 pb-3">article</h1>
    <div class="row row-cols-1 row-cols-md-3 g-4 justify-content-center">
      <?php
      $sql = "SELECT * FROM article ORDER BY tanggal DESC";
      $hasil = $conn->query($sql); 

      while($row = $hasil->fetch_assoc()){
      ?>
        <div class="col">
          <div class="card h-100">
            <img src="img/<?= $row["gambar"]?>" class="card-img-top" alt="..." />
            <div class="card-body">
              <h5 class="card-title"><?= $row["judul"]?></h5>
              <p class="card-text">
                <?= $row["isi"]?>
              </p>
            </div>
            <div class="card-footer">
              <small class="text-body-secondary">
                <?= $row["tanggal"]?>
              </small>
            </div>
          </div>
        </div>
        <?php
      }
      ?> 
    </div>
  </div>
</section>
<!-- article end -->
    <!-- Carousel -->
   <div id="carouselExample" class="carousel slide">
        <div class="carousel-inner">
          <div class="carousel-item active">
            <img src="assets/lh.webp" class="d-block w-100" alt="...">
          </div>
          <div class="carousel-item">
            <img src="assets/kanyewest.webp" class="d-block w-100" alt="...">
          </div>
          <div class="carousel-item">
            <img src="assets/ryangosling.webp" class="d-block w-100" alt="...">
          </div>
          <div class="carousel-item">
            <img src="assets/lh.webp" class="d-block w-100" alt="...">
          </div>
          <div class="carousel-item">
            <img src="assets/kanyewest.webp" class="d-block w-100" alt="...">
          </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#carouselExample" data-bs-slide="prev">
          <span class="carousel-control-prev-icon" aria-hidden="true"></span>
          <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#carouselExample" data-bs-slide="next">
          <span class="carousel-control-next-icon" aria-hidden="true"></span>
          <span class="visually-hidden">Next</span>
        </button>
      </div>

    <!-- Schedule -->
    <section id="schedule" class="container py-5 text-center">
       <div class="container py-5 text-center">
          <h2 class="fw-bold mb-4">Jadwal Kuliah & Kegiatan Mahasiswa</h2>
          <div class="row g-4 ">
            <!-- Senin -->
            <div class="col-md-3 col-sm-6">
              <div class="border border-primary rounded-3 overflow-hidden shadow-sm">
                <div class="bg-primary text-white py-2 fw-semibold">Senin</div>
                <div class="p-3">
                  <b>09:00 - 10:30</b><br>
                  Basis Data<br>
                  Ruang H.3.4
                  <hr class="my-2">
                  <b>13:00 - 15:00</b><br>
                  Dasar Pemrogramman<br>
                  Ruang H.3.1
                </div>
              </div>
            </div>

            <!-- Selasa -->
            <div class="col-md-3 col-sm-6">
              <div class="border border-success rounded-3 overflow-hidden shadow-sm">
                <div class="bg-success text-white py-2 fw-semibold">Selasa</div>
                <div class="p-3">
                  <b>08:00 - 09:30</b><br>
                  Pemrograman Berbasis Web<br>
                  Ruang D.2.J
                  <hr class="my-2">
                  <b>14:00 - 16:00</b><br>
                  Basis Data<br>
                  Ruang D.3.M
                </div>
              </div>
            </div>

            <!-- Rabu -->
            <div class="col-md-3 col-sm-6">
              <div class="border border-danger rounded-3 overflow-hidden shadow-sm">
                <div class="bg-danger text-white py-2 fw-semibold">Rabu</div>
                <div class="p-3">
                  <b>10:00 - 12:00</b><br>
                  Pemrograman Berbasis Object<br>
                  Ruang D.2.A
                  <hr class="my-2">
                  <b>13:00 - 15:00</b><br>
                  Pemrograman Sisi Server<br>
                  Ruang D.2.A
                </div>
              </div>
            </div>

            <!-- Kamis -->
            <div class="col-md-3 col-sm-6">
              <div class="border border-warning rounded-3 overflow-hidden shadow-sm">
                <div class="bg-warning py-2 fw-semibold">Kamis</div>
                <div class="p-3">
                  <b>08:00 - 10:00</b><br>
                  Pengantar Teknologi Informasi<br>
                  Ruang D.3.N
                  <hr class="my-2">
                  <b>11:00 - 13:00</b><br>
                  Rapat Koordinasi DOSCOM<br>
                  Ruang Rapat G.1
                </div>
              </div>
            </div>

            <!-- Jumat -->
            <div class="col-md-3 col-sm-6">
              <div class="border border-info rounded-3 overflow-hidden shadow-sm">
                <div class="bg-info text-white py-2 fw-semibold">Jumat</div>
                <div class="p-3">
                  <b>09:00 - 11:00</b><br>
                  Data Mining<br>
                  Ruang G.2.3
                  <hr class="my-2">
                  <b>13:00 - 15:00</b><br>
                  Information Retrieval<br>
                  Ruang G.2.4
                </div>
              </div>
            </div>

            <!-- Sabtu -->
            <div class="col-md-3 col-sm-6">
              <div class="border border-secondary rounded-3 overflow-hidden shadow-sm">
                <div class="bg-secondary text-white py-2 fw-semibold">Sabtu</div>
                <div class="p-3">
                  <b>08:00 - 10:00</b><br>
                  Bimbingan Karier<br>
                  Online
                  <hr class="my-2">
                  <b>10:30 - 12:00</b><br>
                  Bimbingan Skripsi<br>
                  Online
                </div>
              </div>
            </div>

            <!-- Minggu -->
            <div class="col-md-3 col-sm-6">
              <div class="border border-dark rounded-3 overflow-hidden shadow-sm">
                <div class="bg-dark text-white py-2 fw-semibold">Minggu</div>
                <div class="p-3">
                  Tidak ada Jadwal
                <br><br><br>
                  <br>
                <br><br><br>
                </div>
              </div>
            </div>
          </div>
        </div>
    </section>

    <!-- Profile -->
    <section id="profile" class="container my-5">
      <div class="container my-5">
          <!-- Judul Halaman -->
          <h3 class="fw-bold mb-4 text-center">Profil Mahasiswa</h3>

          <!-- Card Profil -->
          <div class="card shadow-sm border-0 rounded-4 overflow-hidden">
            <div class="card-body">

              <div class="row align-items-center">
                <!-- Foto -->
                <div class="col-md-3 text-center mb-3 mb-md-0">
                  <img src="img/kanyewest.webp" 
                      alt="Foto Mahasiswa" 
                      class="rounded-circle border border-3 border-primary img-fluid" 
                      style="width: 150px; height: 150px; object-fit: cover;">
                </div>

                <!-- Data -->
                <div class="col-md-9">
                  <h5 class="fw-semibold mb-1 d-flex justify-content-center justify-content-xl-start">Mervin Fauzhan Atkly</h5>
                  <table class="table-borderless mb-0" >
                    <tbody class="">
                      <tr>
                        <th class="text-start" style="width: 150px;">NIM</th>
                        <td>: A11.2024.15679</td>
                      </tr>
                      <tr>
                        <th class="text-start">Program Studi</th>
                        <td>: Teknik Informatika</td>
                      </tr>
                      <tr>
                        <th class="text-start">Email</th>
                        <td>: 111202415679@mhs.dinus.ac.id</td>
                      </tr>
                      <tr>
                        <th class="text-start">Telepon</th>
                        <td>: +62 813 5498 5075</td>
                      </tr>
                      <tr>
                        <th class="text-start align-top" >Alamat</th>
                        <td class="align-top">: Jl. Diponegoro 24B, Tegalsari, Candisari, Semarang, Jawa Tengah</td>
                      </tr>
                    </tbody>
                  </table>
                </div>
              </div>

            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Footer -->
    <footer class="text-center p-5">
      <div class="text-decoration-none">
        <a href="https://www.instagram.com/mvtkly/"> <i class="bi bi-instagram"></i></a>
        <a href="https://x.com/employeestress"><i class="bi bi-twitter-x"></i></a>
        <a href="https://www.youtube.com/@mervinfauzhanatkly7955"><i class="bi bi-youtube"></i></a>
      </div>
      <div>
        Mervin Fauzhan Atkly &copy;2025
      </div>
    </footer>

    <script src="main.js" defer></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>
