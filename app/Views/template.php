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
  <link rel="stylesheet" href="<?= base_url(); ?>assets/css/style.css?ts=<?= time() ?>">

  <script src="<?= base_url(); ?>assets/plugins/jquery/jquery.min.js"></script>
  <script src="<?= base_url(); ?>assets/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="<?= base_url(); ?>assets/plugins/datatables/datatables.min.js"></script>
  <script src="<?= base_url(); ?>assets/plugins/select2/js/select2.min.js"></script>
  <script src="<?= base_url(); ?>assets/plugins/sweetalert2/sweetalert2.js"></script>
  <script src="<?= base_url(); ?>assets/plugins/jquery/jquery.mask.min.js"></script>
  <meta>
</head>

<body>
  <div class="page-wrapper">
    <nav class="sidebar-wrapper">
      <div class="sidebar-header">
        <div class="sidebar-brand">
          <img class="sidebar-brand-icon" src="<?= base_url(); ?>assets/img/logo.png" alt="brand">
          <div class="sidebar-brand-text">
            <h1>SMK Al - Munawwir IIBS</h1>
            <h3>CBT System</h3>
          </div>
        </div>
      </div>
      <div class="sidebar-menu">
        <ul class="navigasi">
          <?php
          $role = dec(session()->get('role'));
          ?>
          <!-- Admin -->
          <?php if ($role == 1): ?>
            <li>
              <a class="<?= menu_active(['admin/dashboard']); ?>" href="<?= base_url(); ?>admin/dashboard">
                <i class='bx bxs-dashboard'></i>
                <span>Dashboard</span>
              </a>
            </li>
            <li class="sb-dropdown <?= menu_open(['admin/data-siswa', 'admin/data-guru', 'admin/data-kelas', 'admin/mata-pelajaran', 'admin/jurusan', 'admin/tahun-ajaran']); ?>">
              <a href="javascript:void(0)" class="sb-toggle <?= menu_active(['admin/data-siswa', 'admin/data-guru', 'admin/data-kelas', 'admin/mata-pelajaran', 'admin/jurusan', 'admin/tahun-ajaran']); ?>">
                <i class='bx bx-notepad'></i>
                <span>Manajemen Data</span>
                <i class='bx bx-chevron-down sb-arrow'></i>
              </a>
              <ul class="sb-menu">
                <li>
                  <a class="<?= menu_active(['admin/data-siswa']); ?>" href="<?= base_url(); ?>admin/data-siswa">
                    <i class='bx bx-user'></i>
                    <span>Data Siswa</span>
                  </a>
                </li>
                <li>
                  <a class="<?= menu_active(['admin/data-guru']); ?>" href="<?= base_url(); ?>admin/data-guru">
                    <i class='bx bx-id-card'></i>
                    <span>Data Guru</span>
                  </a>
                </li>
                <li>
                  <a class="<?= menu_active(['admin/data-kelas']); ?>" href="<?= base_url(); ?>admin/data-kelas">
                    <i class='bx bx-building-house'></i>
                    <span>Data Kelas</span>
                  </a>
                </li>
                <li>
                  <a class="<?= menu_active(['admin/mata-pelajaran']); ?>" href="<?= base_url(); ?>admin/mata-pelajaran">
                    <i class='bx bx-book'></i>
                    <span>Mata Pelajaran</span>
                  </a>
                </li>
                <li>
                  <a class="<?= menu_active(['admin/jurusan']); ?>" href="<?= base_url(); ?>admin/jurusan">
                    <i class='bx bx-sitemap'></i>
                    <span>Jurusan</span>
                  </a>
                </li>
                <li>
                  <a class="<?= menu_active(['admin/tahun-ajaran']); ?>" href="<?= base_url(); ?>admin/tahun-ajaran">
                    <i class='bx bx-calendar'></i>
                    <span>Tahun Ajaran</span>
                  </a>
                </li>
              </ul>
            </li>
            <li>
              <a class="<?= menu_active(['admin/monitoring-ujian']); ?>" href="<?= base_url(); ?>admin/monitoring-ujian">
                <i class='bx bx-desktop'></i>
                <span>Monitoring Ujian</span>
              </a>
            </li>
            <li>
              <a class="<?= menu_active(['admin/laporan']); ?>" href="<?= base_url(); ?>admin/laporan">
                <i class='bx bx-bar-chart-alt-2'></i>
                <span>Laporan</span>
              </a>
            </li>
            <li>
              <a class="<?= menu_active(['admin/dataset']); ?>" href="<?= base_url(); ?>admin/dataset">
                <i class='bx bx-data'></i>
                <span>Dataset</span>
              </a>
            </li>
          <?php endif; ?>

          <!-- Guru -->
          <?php if ($role == 2): ?>
            <li>
              <a class="<?= menu_active(['guru/dashboard']); ?>" href="<?= base_url(); ?>guru/dashboard">
                <i class='bx bxs-dashboard'></i>
                <span>Dashboard</span>
              </a>
            </li>

            <li>
              <a class="<?= menu_active(['guru/daftar-ujian']); ?>" href="<?= base_url(); ?>guru/daftar-ujian">
                <i class='bx bxs-notepad'></i>
                <span>Daftar Ujian</span>
              </a>
            </li>

            <li>
              <a class="<?= menu_active(['guru/susun-soal']); ?>" href="<?= base_url(); ?>guru/susun-soal">
                <i class='bx bxs-edit-alt'></i>
                <span>Susun Soal</span>
              </a>
            </li>

            <li>
              <a class="<?= menu_active(['guru/jawaban-siswa']); ?>" href="<?= base_url(); ?>guru/jawaban-siswa">
                <i class='bx bxs-user-detail'></i>
                <span>Jawaban Siswa</span>
              </a>
            </li>

            <li>
              <a class="<?= menu_active(['guru/hasil-ujian']); ?>" href="<?= base_url(); ?>guru/hasil-ujian">
                <i class='bx bxs-bar-chart-alt-2'></i>
                <span>Hasil Ujian</span>
              </a>
            </li>
          <?php endif; ?>

          <!-- Siswa -->
          <?php if ($role == 3): ?>
            <li>
              <a class="<?= menu_active(['siswa/dashboard']); ?>" href="<?= base_url(); ?>siswa/dashboard">
                <i class='bx bxs-dashboard'></i>
                <span>Dashboard</span>
              </a>
            </li>

            <li>
              <a class="<?= menu_active(['siswa/daftar-ujian']); ?>" href="<?= base_url(); ?>siswa/daftar-ujian">
                <i class='bx bxs-book-open'></i>
                <span>Daftar Ujian</span>
              </a>
            </li>

            <li>
              <a class="<?= menu_active(['siswa/nilai-saya']); ?>" href="<?= base_url(); ?>siswa/nilai-saya">
                <i class='bx bxs-award'></i>
                <span>Nilai Saya</span>
              </a>
            </li>
          <?php endif; ?>
        </ul>
      </div>
      <div class="sidebar-footer">
        <a href="<?= base_url(); ?>logout">
          <i class='bx bx-log-out'></i>
          <span>Logout</span>
        </a>
      </div>
    </nav>
    <main class="page-content">
      <div class="header-content">
        <a class="profile-menu">
          <img src="<?= base_url(); ?>assets/img/user.png" alt="">
          <h3><?= explode(' ', session()->get('nama'))[0] ?></h3>
        </a>
        <div class="separator"></div>
      </div>
      <div class="content">
        <?= $this->renderSection('content'); ?>
      </div>
    </main>
  </div>
  <div id="progres-upload" class="progres-upload">
    <div class="progres-upload-container">
      <div class="icon-upload">
        <i id="iconProgress" class="bx bx-cloud-upload"></i>
      </div>
      <div class="isi-upload">
        <h1 id="judulProgress"></h1>
        <div class="progress">
          <div id="progressUpload" class="progress-bar progress-bar-striped bg-danger" style="width:0%"></div>
        </div>
        <h2 id="persenUpload">0%</h2>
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

    function showProgressUpload(judul, icon) {
      $('#judulProgress').text(judul);
      $('#iconProgress').attr('src', icon);

      $('#progressUpload').css('width', '0%');
      $('#persenUpload').text('0%');

      $('#progres-upload').fadeIn('fast');
    }

    function hideProgressUpload() {
      $('#progres-upload').fadeOut('fast');
    }

    function updateProgress(percent) {
      $('#progressUpload').css('width', percent + '%');
      $('#persenUpload').text(percent + '%');
    }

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