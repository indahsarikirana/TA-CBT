<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>CBT | <?= strtoupper($title); ?></title>
  <meta name="description" content="The small framework with powerful features">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="<?= csrf_hash() ?>">
  <link rel="icon" href="<?= base_url(); ?>assets/img/logo.png" type="image/x-icon">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= base_url(); ?>assets/plugins/bootstrap/css/bootstrap.min.css">
  <link href="https://cdn.jsdelivr.net/npm/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
  <link rel="stylesheet" href="<?= base_url(); ?>assets/plugins/datatables/datatables.min.css" />
  <link rel="stylesheet" href="<?= base_url(); ?>assets/plugins/select2/css/select2.min.css" />
  <link rel="stylesheet" href="<?= base_url(); ?>assets/plugins/sweetalert2/sweetalert2.css" />
  <link rel="stylesheet" href="<?= base_url(); ?>assets/css/reset.css?ts=<?= time() ?>">
  <link rel="stylesheet" href="<?= base_url(); ?>assets/css/color.css?ts=<?= time() ?>">
  <link rel="stylesheet" href="<?= base_url(); ?>assets/css/style.css?ts=<?= time() ?>">

  <script src="<?= base_url(); ?>assets/plugins/jquery/jquery.min.js"></script>
  <script src="<?= base_url(); ?>assets/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="<?= base_url(); ?>assets/plugins/datatables/datatables.min.js"></script>
  <script src="<?= base_url(); ?>assets/plugins/select2/js/select2.min.js"></script>
  <script src="<?= base_url(); ?>assets/plugins/sweetalert2/sweetalert2.js"></script>
  <meta>
</head>

<body>
  <div class="page-wrapper">
    <div class="blocked-page">
      <div class="content-block text-center">
        <i class='bx bx-desktop'></i>
        <h2>Akses Tidak Didukung</h2>
        <p>
          Sistem CBT hanya dapat diakses melalui<br><b>Laptop / Komputer</b>.
          <br>Silakan gunakan perangkat yang sesuai untuk melanjutkan.
        </p>
      </div>
    </div>
  </div>
  <div class="loading">
    <div class="isi-loading">
      <div class="loader1"></div>
    </div>
  </div>
  <div class="loading-awal">
    <div class="isi-loading">
      <div class="loader1"></div>
    </div>
  </div>
  <script>
    $(document).ready(function() {
      $('.loading-awal').fadeOut('fast');
    });

    function error_jaringan() {
      $(".loading").fadeOut("fast");
      Swal.fire({
        title: "Upps..",
        text: "Terjadi Kesalahan Jaringan. Jaringan lemot/terputus",
        icon: "error",
        confirmButtonText: "Close",
        confirmButtonColor: '#1a305b',
      });
    }
  </script>
</body>

</html>