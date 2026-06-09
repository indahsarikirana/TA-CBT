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
  <link rel="stylesheet" href="<?= base_url(); ?>assets/css/custom_swal.css?ts=<?= time() ?>">
  <link rel="stylesheet" href="<?= base_url(); ?>assets/css/mobile.css?ts=<?= time() ?>">

  <script src="<?= base_url(); ?>assets/plugins/jquery/jquery.min.js"></script>
  <script src="<?= base_url(); ?>assets/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="<?= base_url(); ?>assets/plugins/datatables/datatables.min.js"></script>
  <script src="<?= base_url(); ?>assets/plugins/select2/js/select2.min.js"></script>
  <script src="<?= base_url(); ?>assets/plugins/sweetalert2/sweetalert2.js"></script>
  <script src="<?= base_url(); ?>assets/plugins/jquery/jquery.mask.min.js"></script>
  <meta>
</head>

<body>
  <?php
  $role = dec(session()->get('role'));
  ?>
  <div class="page-wrapper">
    <div class="topbar-wrapper">
      <div class="topbar-content">
        <div class="topbar-brand">
          <img class="topbar-brand-icon" src="<?= base_url(); ?>assets/img/logo.png" alt="brand">
          <div class="topbar-brand-text">
            <h1>SMK Al - Munawwir IIBS</h1>
            <h3>CBT System</h3>
          </div>
        </div>
        <div id="icon-topbar">
        </div>
        <div class="separator"></div>
      </div>
    </div>
    <main class="page-content">
      <div class="content">
        <?= $this->renderSection('content'); ?>
      </div>
    </main>
    <nav class="sidebar-wrapper">
      <div class="sidebar-content">
        <?php if ($role == 1): ?>
          <a href="<?= base_url(); ?>admin/data-siswa" class="nav-item <?= menu_active(['admin/data-siswa']); ?>">
            <i class='bx bx-user'></i>
            <span>Data Siswa</span>
          </a>
          <a href="<?= base_url(); ?>admin/data-guru" class="nav-item <?= menu_active(['admin/data-guru']); ?>">
            <i class='bx bx-id-card'></i>
            <span>Data Guru</span>
          </a>
          <a href="<?= base_url(); ?>admin/data-kelas" class="nav-item <?= menu_active(['admin/data-kelas']); ?>">
            <i class='bx bx-building-house'></i>
            <span>Data Kelas</span>
          </a>
          <a href="<?= base_url(); ?>admin/mata-pelajaran" class="nav-item <?= menu_active(['admin/mata-pelajaran']); ?>">
            <i class='bx bx-book'></i>
            <span>Mata Pelajaran</span>
          </a>
          <a href="<?= base_url(); ?>admin/jurusan" class="nav-item <?= menu_active(['admin/jurusan']); ?>">
            <i class='bx bx-sitemap'></i>
            <span>Jurusan</span>
          </a>
          <a href="<?= base_url(); ?>admin/tahun-ajaran" class="nav-item <?= menu_active(['admin/tahun-ajaran']); ?>">
            <i class='bx bx-calendar'></i>
            <span>Tahun Ajaran</span>
          </a>
        <?php endif; ?>
      </div>
    </nav>
    <nav class="bottombar-wrapper">
      <div class="bottombar-content">
        <!-- Admin -->
        <?php if ($role == 1): ?>
          <a href="<?= base_url(); ?>admin/dashboard" class="nav-item <?= menu_active(['admin/dashboard']); ?>">
            <i class='bx bxs-dashboard'></i>
            <span>Dashboard</span>
          </a>
          <a href="javascript:void(0)" id="btn-manajemen" class="nav-item <?= menu_active(['admin/data-siswa', 'admin/data-guru', 'admin/data-kelas', 'admin/mata-pelajaran', 'admin/jurusan', 'admin/tahun-ajaran']); ?>">
            <i class='bx bx-notepad'></i>
            <span>Manajemen</span>
          </a>
          <a href="<?= base_url(); ?>admin/monitoring-ujian" class="nav-item <?= menu_active(['admin/monitoring-ujian']); ?>">
            <i class='bx bx-desktop'></i>
            <span>Monitoring</span>
          </a>
          <a href="<?= base_url(); ?>admin/laporan" class="nav-item <?= menu_active(['admin/laporan']); ?>">
            <i class='bx bx-bar-chart-alt-2'></i>
            <span>Laporan</span>
          </a>
          <a href="<?= base_url(); ?>admin/dataset" class="nav-item <?= menu_active(['admin/dataset']); ?>">
            <i class='bx bx-data'></i>
            <span>Dataset</span>
          </a>
        <?php endif; ?>

        <!-- Guru -->
        <?php if ($role == 2): ?>
          <a href="<?= base_url(); ?>guru/dashboard" class="nav-item <?= menu_active(['guru/dashboard']); ?>">
            <i class='bx bxs-dashboard'></i>
            <span>Dashboard</span>
          </a>
          <a href="<?= base_url(); ?>guru/daftar-ujian" class="nav-item <?= menu_active(['guru/daftar-ujian']); ?>">
            <i class='bx bxs-file-doc'></i>
            <span>Daftar Ujian</span>
          </a>
          <a href="<?= base_url(); ?>guru/susun-soal" class="nav-item <?= menu_active(['guru/susun-soal']); ?>">
            <i class='bx bxs-edit-alt'></i>
            <span>Susun Soal</span>
          </a>
          <a href="<?= base_url(); ?>guru/jawaban-siswa" class="nav-item <?= menu_active(['guru/jawaban-siswa']); ?>">
            <i class='bx bxs-user-check'></i>
            <span>Jawaban Siswa</span>
          </a>
          <a href="<?= base_url(); ?>guru/hasil-ujian" class="nav-item <?= menu_active(['guru/hasil-ujian']); ?>">
            <i class='bx bxs-bar-chart-alt-2'></i>
            <span>Hasil Ujian</span>
          </a>
        <?php endif; ?>

        <!-- Siswa -->
        <?php if ($role == 3): ?>
        <?php endif; ?>
      </div>
    </nav>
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
  <div class="page-overlay"></div>
  <script>
    document.querySelectorAll('.sb-toggle').forEach(item => {
      item.addEventListener('click', function() {
        let parent = this.parentElement;

        document.querySelectorAll('.sb-dropdown').forEach(el => {
          if (el !== parent) {
            el.classList.remove('active');
          }
        });

        parent.classList.toggle('active');
      });
    });

    $(document).ready(function() {

      function renderTopIcon(isOpen) {
        $('#icon-topbar').html(isOpen ? `
      <a href="javascript:void(0)" id="btn-close-sidebar">
        <i class='bx bx-x'></i>
      </a>
    ` : `
      <a href="<?= base_url(); ?>logout" id="btn-logout">
        <i class='bx bx-log-out'></i>
      </a>
    `);
      }

      function setOverlay(isOpen) {
        $('.page-overlay').toggleClass('active', isOpen);
      }

      function updateUI(isOpen) {
        renderTopIcon(isOpen);
        setOverlay(isOpen);
      }

      let sidebarOpen = false;
      updateUI(sidebarOpen);

      $('#btn-manajemen').click(function(e) {
        e.stopPropagation();

        $('.sidebar-wrapper').toggleClass('show');
        sidebarOpen = $('.sidebar-wrapper').hasClass('show');

        updateUI(sidebarOpen);
      });

      $(document).on('click', '#btn-close-sidebar', function() {
        $('.sidebar-wrapper').removeClass('show');
        sidebarOpen = false;

        updateUI(sidebarOpen);
      });

      $(document).on('click', '.page-overlay', function() {
        $('.sidebar-wrapper').removeClass('show');
        sidebarOpen = false;

        updateUI(sidebarOpen);
      });

    });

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

    $(document).ready(function() {
      <?php if (session()->getFlashdata('error')) : ?>
        Swal.fire({
          icon: 'error',
          title: 'Oops...',
          text: '<?= session()->getFlashdata('error') ?>',
          confirmButtonColor: '#1a305b',
        });
      <?php endif; ?>

      <?php if (session()->getFlashdata('success')) : ?>
        Swal.fire({
          icon: 'success',
          title: 'Berhasil!',
          text: '<?= session()->getFlashdata('success') ?>',
          confirmButtonColor: '#1a305b',
        });
      <?php endif; ?>
    });

    $(".boot-select").select2({
      placeholder: "",
      allowClear: false,
    });

    $('.angka').mask('0000000000');
    $('.hari-angka').mask('00', {
      onComplete: function(val, e, field) {
        let num = parseInt(val);

        if (num < 1) field.val('01');
        if (num > 30) field.val('30');
      }
    });
    $('.tahun').mask('0000');
    $('.nip').mask('00000000 000000 000');
    $('.nis').mask('0000000000');
  </script>
  <?= $this->renderSection('js'); ?>
</body>

</html>