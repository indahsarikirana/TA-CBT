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
  <link rel="stylesheet" href="<?= base_url(); ?>assets/css/login_mobile.css?ts=<?= time() ?>">

  <script src="<?= base_url(); ?>assets/plugins/jquery/jquery.min.js"></script>
  <script src="<?= base_url(); ?>assets/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="<?= base_url(); ?>assets/plugins/datatables/datatables.min.js"></script>
  <script src="<?= base_url(); ?>assets/plugins/select2/js/select2.min.js"></script>
  <script src="<?= base_url(); ?>assets/plugins/sweetalert2/sweetalert2.js"></script>
  <meta>
</head>

<body>
  <div class="page-content">
    <div class="top-page">
      <div class="brand">
        <img src="<?= base_url(); ?>assets/img/logo.png" alt="Logo Login">
        <h1>Sistem Ujian Berbasis Komputer</h1>
        <p>Platform CBT modern untuk mendukung integritas dan kualitas evaluasi pembelajaran</p>
      </div>
    </div>
    <div class="bottom-page">
      <div class="row-login">
        <form id="form-login" method="post" role="form" class="was-validated" action="<?= base_url(); ?>siswa/do-login">
          <div class="row">
            <div class="judul-form">
              <h3>Masuk ke Ujian</h3>
              <p>Pilih ujian dan masukkan kredensial anda</p>
            </div>
            <div class="col-md-12">
              <div class="form-group">
                <label class="col-form-label">Pilih Ujian</label>
                <select class="form-control boot-select" name="id_ujian" id="id_ujian" required>
                  <option value="" selected>Pilih Ujian</option>
                  <?php foreach ($ujian as $k): ?>
                    <option value="<?php echo enc($k->id_ujian); ?>"><?php echo $k->judul; ?></option>
                  <?php endforeach; ?>
                </select>
                <div class="valid-feedback"><i>*valid</i> </div>
                <div class="invalid-feedback"><i>*required</i> </div>
              </div>
            </div>
            <div class="col-md-12">
              <div class="form-group">
                <label class="col-form-label">Username</label>
                <input type="text" class="form-control" name="username" id="username" required>
                <div class="valid-feedback"><i>*valid</i> </div>
                <div class="invalid-feedback"><i>*required</i> </div>
              </div>
            </div>
            <div class="col-md-12 mb-3">
              <div class="form-group">
                <label class="col-form-label">Password</label>
                <input type="password" class="form-control" name="password" id="password" required>
                <div class="valid-feedback"><i>*valid</i> </div>
                <div class="invalid-feedback"><i>*required</i> </div>
              </div>
            </div>
            <div class="col-md-12">
              <div id="btn-group" class="btn-group w-100">
                <button id="btn-login" type="submit" class="btn btn-warning modalku">Masuk</button>
              </div>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>
  <div class="modal fade" id="modalToken" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog  modal-dialog-centered modal-xs">
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body modal-body-token">
          <div class="head-token">
            <div class="icon-head-token">
              <i class='bx bx-lock'></i>
            </div>
            <h4>Masukkan Token Ujian</h4>
            <p>Masukkan token yang diberikan oleh pengawas/guru</p>
          </div>
          <div class="body-token">
            <form id="form-token" method="post" role="form" class="was-validated" action="<?= base_url(); ?>siswa/do-login">
              <div class="row">
                <div class="col-md-12 mb-2">
                  <div class="form-group">
                    <input type="text" class="form-control" name="token" id="token" placeholder="Masukkan Token" required>
                    <div class="valid-feedback"><i>*valid</i> </div>
                    <div class="invalid-feedback"><i>*required</i> </div>
                  </div>
                </div>
                <div class="col-md-12">
                  <div id="btn-group" class="btn-group w-100">
                    <button id="btn-batal" type="button" class="btn btn-danger" data-bs-dismiss="modal">Batal</button>
                    <button id="btn-verifikasi" type="submit" class="btn btn-warning">Verifikasi</button>
                  </div>
                </div>
              </div>
            </form>
          </div>
        </div>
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

    var is_token = false;

    $('#id_ujian').on('change', function() {
      let id_ujian = $(this).val();
      if (!id_ujian) return;

      $('.loading').fadeIn('fast');

      $.ajax({
        url: "<?= base_url('siswa/cek-token'); ?>",
        type: "POST",
        dataType: "JSON",
        data: {
          q: id_ujian
        },
        success: function(res) {
          $('.loading').fadeOut('fast');
          is_token = res.is_token === true;
        },
        error: function() {
          $('.loading').fadeOut('fast');
          error_jaringan();
        }
      });
    });


    $('#btn-login').on('click', function(e) {
      e.preventDefault();

      let form = document.getElementById('form-login');

      if (!form.checkValidity()) {
        form.reportValidity();
        return;
      }

      if (is_token) {
        $('#modalToken').modal('show');
      } else {
        submitLogin();
      }
    });


    $('#form-token').on('submit', function(e) {
      e.preventDefault();

      let token = $('#token').val();
      if (!token) return;

      submitLogin(token);
    });


    function submitLogin(token = null) {
      $('.loading').fadeIn('fast');

      let form = $('#form-login')[0];
      let formData = new FormData(form);

      if (token) {
        formData.append('token', token);
      }

      $.ajax({
        url: $('#form-login').attr('action'),
        type: "POST",
        dataType: "JSON",
        data: formData,
        processData: false,
        contentType: false,
        success: function(data) {
          $('.loading').fadeOut('fast');

          if (data.status) {
            window.location.href = "<?= base_url(); ?>" + data.url;
          } else {
            Swal.fire({
              title: data.judul,
              text: data.pesan,
              icon: "info"
            });
          }
        },
        error: function() {
          $('.loading').fadeOut('fast');
          error_jaringan();
        }
      });
    }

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
  </script>
</body>

</html>