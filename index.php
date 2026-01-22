<?php ?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Fraksi PDI Perjuangan DPRD</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
  body {
    font-family: Arial, Helvetica, sans-serif;
    background: #f8f9fa;
  }

  /* Semua section sampai aspirasi */
  .red-bg-section {
    background-color: #b11226;
    color: white;
  }

  .red-bg-section h3,
  .red-bg-section h5 {
    color: white;
  }

  .red-bg-section p {
    color: #f0f0f0;
  }

  .red-bg-section .card {
    background-color: #fff;
    color: #000;
  }

  .nav-red a:hover {
    text-decoration: underline;
  }

  .border-left-white {
    border-left: 5px solid #fff;
    padding-left: 10px;
  }
</style>
</head>

<body>

<<!-- TOP LINK -->
<div style="background:#ffffff;border-bottom:1px solid #ddd;">
  <div class="container py-2 d-flex justify-content-between">
    <!-- Instagram kiri -->
    <a href="https://www.instagram.com/fraksi.pdipdiy?igsh=OW9hNmxucDhoM3p2" target="_blank"
       style="font-size:13px;color:#333;text-decoration:none;">
      Instagram Fraksi PDIP
    </a>

    <!-- Website kanan -->
    <a href="https://www.dprd-diy.go.id/" target="_blank"
       style="font-size:13px;color:#333;text-decoration:none;">
      Website Resmi DPRD DIY
    </a>
  </div>
</div>


<!-- HEADER -->
<div style="background:#ffffff;">
  <div class="container py-3 d-flex align-items-center">
    <img src="assets/Logo_jogja.jpg" style="height:55px;margin-right:15px;">
    <div>
      <div style="font-size:14px;color:#555;">Fraksi DPRD</div>
      <div style="font-size:22px;font-weight:bold;color:#000;">
        PDI Perjuangan
      </div>
    </div>
  </div>
</div>

<!-- NAV -->
<div class="nav-red" style="background:#b11226;">
  <div class="container d-flex">
    <a href="#" class="text-white px-3 py-2 text-decoration-none">Beranda</a>
    <a href="#profil" class="text-white px-3 py-2 text-decoration-none">Profil</a>
    <a href="#aspirasi" class="text-white px-3 py-2 text-decoration-none">Aspirasi</a>
    <a href="admin/login.php" class="text-white ms-auto px-3 py-2 text-decoration-none">Login Admin</a>
  </div>
</div>

<!-- HERO, PROFIL, ASPIRASI WRAPPER -->
<div class="red-bg-section">

  <!-- HERO -->
  <div class="container my-4">
    <div class="row align-items-center">

      <!-- FOTO MEGA -->
      <div class="col-md-3 text-center mb-3 mb-md-0">
        <img src="assets/ibumega.jpg" class="img-fluid rounded shadow">
        <small class="d-block mt-2">
          Ketua Umum PDI Perjuangan
        </small>
      </div>

      <!-- GEDUNG DPRD -->
      <div class="col-md-6 text-center mb-3 mb-md-0">
        <h3 class="fw-bold mb-2">
          Fraksi PDI Perjuangan DPRD
        </h3>
        <p class="mb-3">
          Menyerap dan memperjuangkan aspirasi rakyat
          secara bertanggung jawab
        </p>
        <img src="assets/kantor_dpr.jpg"
             class="img-fluid rounded shadow"
             style="max-height:280px;object-fit:cover;">
      </div>

      <!-- LOGO -->
      <div class="col-md-3 text-center">
        <img src="assets/banteng.jpg" class="img-fluid" style="max-height:220px;">
      </div>

    </div>
  </div>

  <!-- PROFIL -->
  <div class="container my-5" id="profil">
    <h5 class="border-left-white">Profil Fraksi</h5>
    <p class="mt-2">
      Fraksi PDI Perjuangan DPRD merupakan wadah perjuangan politik
      di lembaga legislatif yang berkomitmen memperjuangkan
      kepentingan rakyat melalui fungsi legislasi, anggaran,
      dan pengawasan.
    </p>
  </div>

  <!-- ASPIRASI -->
  <div class="container my-5" id="aspirasi">
    <h5 class="border-left-white">Aspirasi & Pengaduan Masyarakat</h5>

    <div class="card mt-3 shadow-sm">
      <div class="card-body">

        <form action="simpan_aspirasi.php" method="POST">

          <div class="mb-3">
            <label class="form-label">Nama Lengkap</label>
            <input type="text" name="nama" class="form-control" required>
          </div>

          <div class="mb-3">
            <label class="form-label">Kategori</label>
            <select name="kategori" class="form-select" required>
              <option value="">-- Pilih --</option>
              <option>Aspirasi</option>
              <option>Pengaduan</option>
            </select>
          </div>

          <div class="mb-3">
            <label class="form-label">Isi Aspirasi / Pengaduan</label>
            <textarea name="isi" rows="4" class="form-control" required></textarea>
          </div>

          <button class="btn btn-danger px-4">Kirim Aspirasi</button>

        </form>

      </div>
    </div>
  </div>

</div> <!-- END RED SECTION -->

<!-- FOOTER -->
<div style="background:#222;">
  <div class="container py-3 text-center text-white">
    <small>
      © <?= date('Y') ?> Fraksi PDI Perjuangan DPRD  
      <br>
      Website Aspirasi Masyarakat
    </small>
  </div>
</div>

</body>
</html>
