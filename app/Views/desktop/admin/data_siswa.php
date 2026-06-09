<?= $this->extend('template'); ?>
<?= $this->section('content'); ?>
<div class="row content-row">
  <div class="col-md-12">
    <div class="content-header">
      <div class="title-content">
        <h1><?= strtoupper($title); ?></h1>
      </div>
      <div class="box-button">
        <div id="btn-group" class="btn-group">
          <button id="btn-add" class="btn btn-primary"><i class="bx bx-plus-circle"></i>
            Tambah Data Siswa</button>
        </div>
      </div>
    </div>
    <div id="data">
      <div class="content-filter">
        <div class="row data-filter">
          <div class="col-md-6">
            <div class="filter-container">
              <label>Pilih Angkatan</label>
              <select id="filter-angkatan" class="form-select filternya">
                <option value="-1">Semua</option>
                <?php foreach ($angkatan as $k): ?>
                  <option value="<?php echo $k->tahun_masuk; ?>"><?php echo $k->tahun_masuk; ?></option>
                <?php endforeach; ?>
              </select>
            </div>
          </div>
          <div class="col-md-6">
            <div class="filter-container">
              <label>Pilih Kelas</label>
              <select id="filter-kelas" class="form-select filternya">
                <option value="-1">Semua</option>
                <?php foreach ($kelas as $k): ?>
                  <option value="<?php echo enc($k->id_kelas); ?>"><?php echo $k->nama_kelas; ?></option>
                <?php endforeach; ?>
              </select>
            </div>
          </div>
        </div>
      </div>
      <div class="content-data">
        <div class="box-data">
          <table id="table" class="table table-bordered mt-3">
            <thead>
              <tr>
                <th>No</th>
                <th>Foto</th>
                <th>Data Siswa</th>
                <th>Kelas</th>
                <th>Angkatan</th>
                <th>Status</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
            </tbody>
          </table>
        </div>
      </div>
    </div>
    <div class="sembunyi" id="input">
      <div class="content-data">
        <div class="box-input">
          <form id="form-add" method="post" role="form" class="was-validated" action="#">
            <div class="row">
              <div class="judul-input">
                <h3 id="judul-form">Tambah Data Siswa</h3>
              </div>
              <div class="col-md-6 mb-2">
                <div class="form-group">
                  <label class="col-form-label">Foto</label>
                  <input type="file" class="form-control" name="foto" id="foto" required>
                  <div class="valid-feedback"><i>*valid</i> </div>
                  <div class="invalid-feedback"><i>*required</i> </div>
                </div>
              </div>
              <div class="col-md-6 mb-2">
                <div class="form-group">
                  <label class="col-form-label">Nama</label>
                  <input type="text" class="form-control" name="nama" id="nama" required>
                  <div class="valid-feedback"><i>*valid</i> </div>
                  <div class="invalid-feedback"><i>*required</i> </div>
                </div>
              </div>
              <div class="col-md-6 mb-2">
                <div class="form-group">
                  <label class="col-form-label">Username</label>
                  <input type="text" class="form-control" name="username" id="username" required>
                  <div class="valid-feedback"><i>*valid</i> </div>
                  <div class="invalid-feedback"><i>*required</i> </div>
                </div>
              </div>
              <div class="col-md-6 mb-2">
                <div class="form-group">
                  <label class="col-form-label">Password</label>
                  <input type="password" class="form-control" name="password" id="password" required>
                  <div class="valid-feedback"><i>*valid</i> </div>
                  <div class="invalid-feedback"><i>*required</i> </div>
                </div>
              </div>
              <div class="col-md-6 mb-2">
                <div class="form-group">
                  <label class="col-form-label">Email</label>
                  <input type="email" class="form-control" name="email" id="email" required>
                  <div class="valid-feedback"><i>*valid</i> </div>
                  <div class="invalid-feedback"><i>*required</i> </div>
                </div>
              </div>
              <div class="col-md-6 mb-2">
                <div class="form-group">
                  <label class="col-form-label">Kelas</label>
                  <select class="form-control boot-select" name="id_kelas" id="id_kelas" required>
                    <option value="" selected>Pilih Kelas</option>
                    <?php foreach ($kelas as $k): ?>
                      <option value="<?php echo enc($k->id_kelas); ?>"><?php echo $k->nama_kelas; ?></option>
                    <?php endforeach; ?>
                  </select>
                  <div class="valid-feedback"><i>*valid</i> </div>
                  <div class="invalid-feedback"><i>*required</i> </div>
                </div>
              </div>
              <div class="col-md-6">
                <div class="form-group">
                  <label class="col-form-label">Angkatan</label>
                  <input type="text" class="form-control tahun" name="tahun_masuk" id="tahun_masuk" required>
                  <div class="valid-feedback"><i>*valid</i> </div>
                  <div class="invalid-feedback"><i>*required</i> </div>
                </div>
              </div>
              <div class="col-md-6 mb-2">
                <div class="form-group">
                  <label class="col-form-label">Status</label>
                  <select class="form-control boot-select" name="status" id="status" required>
                    <option value="" selected></option>
                    <option value="aktif">Aktif</option>
                    <option value="nonaktif">Non Aktif</option>
                  </select>
                  <div class="valid-feedback"><i>*valid</i> </div>
                  <div class="invalid-feedback"><i>*required</i> </div>
                </div>
              </div>
            </div>
          </form>
        </div>
      </div>
      <div class="content-button sembunyi" id="buttonku">
        <button type="button" id="btn-reset" class="btn-content-putih" onclick="reset_form()">
          <i class="bx bx-reset"></i> Reset
        </button>
        <button type="button" id="btn-save" class="btn-content-kuning">
          <i class='bx bx-save'></i> Simpan Data
        </button>
      </div>
    </div>
  </div>
</div>
<?= $this->endsection(); ?>
<?= $this->section('js'); ?>
<script>
  $(".filternya").select2({
    placeholder: "",
    allowClear: false,
  });

  var ind = 0;
  var ubah = 0;

  $('#btn-add').click(function(e) {
    if (ind == 0) {
      add();
    } else {
      hilang();
    }
  })

  function add() {
    $('.loading').fadeIn('fast');
    reset_form();
    ind = 1;
    $('#data').fadeOut('fast', function() {
      $(this).addClass('sembunyi');
      $('#input').fadeIn('fast', function() {
        $(this).removeClass('sembunyi');
        $('#buttonku').removeClass('sembunyi');
        $('.loading').fadeOut('fast');
      })
    })
    $('#btn-add').html('<i class="bx bx-x-circle"></i> Kembali').removeClass("btn-primary").addClass(
      "btn-danger");
    $('#judul-form').text("Tambah Data Siswa");
    $('#foto').focus();
  }

  function hilang() {
    $('.loading').fadeIn('fast');
    ind = 0;
    $('#input').fadeOut('fast', function() {
      $(this).addClass('sembunyi');
      $('#data').fadeIn('fast', function() {
        $(this).removeClass('sembunyi');
        $('#buttonku').addClass('sembunyi');
        $('.loading').fadeOut('fast');
      });
    });
    $('#btn-add').html('<i class="bx bx-plus-circle"></i> Tambah Data Siswa').removeClass("btn-danger").addClass(
      "btn-primary");
  }

  function reset_form() {
    ubah = 0;
    $('#form-add')[0].reset();
    $('.boot-select').val('').trigger('change');
    $('#btn-save').html('<i class = "bx bxs-save"></i> Simpan Data');
    $('#form-add').attr('action', "<?= base_url(); ?>admin/data-siswa/save");
    $('#foto').prop('required', true);
  }

  var table = $("#table").DataTable({
    searching: true,
    processing: false,
    responsive: true,
    serverSide: true,
    paging: true,
    lengthChange: true,
    ordering: false,
    info: false,
    autoWidth: false,
    language: {
      paginate: {
        first: '<i class="bx bx-chevrons-left"></i>',
        previous: '<i class="bx bxs-chevron-left"></i>',
        next: '<i class="bx bxs-chevron-right"></i>',
        last: '<i class="bx bx-chevrons-right"></i>',
      },
    },
    aLengthMenu: [
      [10, 25, 50],
      [10, 25, 50],
    ],
    ajax: {
      url: "<?= base_url(); ?>admin/data-siswa/list-data",
      type: "POST",
      data: function(d) {
        d.tahun = $("#filter-angkatan").val();
        d.id_kelas = $("#filter-kelas").val();
      },
    },
    columnDefs: [{
        className: "text-center",
        targets: [0],
        width: "5%",
        orderable: false,
        createdCell: function(td, cellData, rowData, row, col) {
          $(td).css({
            "vertical-align": "middle",
          });
        },
      },
      {
        targets: 1,
        width: '120',
        orderable: false,
        createdCell: function(td, cellData, rowData, row, col) {
          $(td).css({
            "vertical-align": "middle",
          });
          $(td).find('img').css({
            'width': '90px',
            'height': '100px',
            'object-fit': 'cover',
            'display': 'block',
            'margin': '0 auto',
            'border-radius': '3px',
            'padding': '5px',
            'border': 'solid 1px #edededff',
            'box-shadow': '0px 0px 5px #e5e5e5ff'
          });
        },
      },
      {
        targets: 2,
        orderable: false,
        createdCell: function(td, cellData, rowData, row, col) {
          $(td).css({
            "vertical-align": "middle",
          });
        },
      },
      {
        targets: 3,
        className: "text-center",
        orderable: false,
        createdCell: function(td, cellData, rowData, row, col) {
          $(td).css({
            "vertical-align": "middle",
          });
        },
      },
      {
        targets: 4,
        className: "text-center",
        orderable: false,
        createdCell: function(td, cellData, rowData, row, col) {
          $(td).css({
            "vertical-align": "middle",
          });
        },
      },
      {
        targets: 5,
        className: "text-center",
        orderable: false,
        createdCell: function(td, cellData, rowData, row, col) {
          $(td).css({
            "vertical-align": "middle",
          });
        },
      },
      {
        targets: 6,
        className: "text-center",
        orderable: false,
        createdCell: function(td, cellData, rowData, row, col) {
          $(td).css({
            "vertical-align": "middle",
          });
        },
      },
    ],
  });

  function reload() {
    table.ajax.reload(null, false);
  }

  $("#filter-angkatan, #filter-kelas").on("change", function() {
    table.ajax.reload();
  });

  $(document).on('click', '#btn-save', function(e) {
    e.preventDefault();
    $('#form-add').submit();
  });

  $(function() {
    $('#form-add').submit(function(evt) {
      let form = this;
      if (!form.checkValidity()) {
        form.reportValidity();
        return false;
      }

      evt.preventDefault();
      $('.loading').fadeIn('fast');
      var url = $(this).attr('action');
      var formData = new FormData(form);
      $.ajax({
        url: url,
        type: "POST",
        dataType: "JSON",
        data: formData,
        processData: false,
        contentType: false,
        success: function(data) {
          $('.loading').fadeOut('fast');
          if (data.status) {
            hilang();
            reset_form();
            reload();
          } else {
            Swal.fire({
              title: "GAGAL SIMPAN",
              text: data.message ? data.message : "Data Siswa Gagal Disimpan!",
              icon: "error",
              confirmButtonText: "Close",
              confirmButtonColor: '#1a305b',
            });
          }
        },
        error: function(jqXHR, textStatus, errorThrown) {
          $('.loading').fadeOut('fast');
          error_jaringan();
        }
      });
    });
  });

  function edit_data(id) {
    $('.loading').fadeIn('fast');
    $.ajax({
      url: "<?= base_url(); ?>admin/data-siswa/edit",
      type: "POST",
      data: {
        q: id
      },
      dataType: "JSON",
      success: function(data) {
        $('.loading').fadeOut('fast');
        add();
        ubah = 1;
        $('#form-add').attr('action', "<?= base_url(); ?>admin/data-siswa/update?q=" + id);
        $('#foto').removeAttr('required');
        $('#nama').val(data.nama);
        $('#username').val(data.username);
        $('#email').val(data.email);
        $('#password').val(data.password);
        $('#id_kelas').val(data.id_kelas).trigger('change');
        $('#tahun_masuk').val(data.tahun_masuk);
        $('#status').val(data.status).trigger('change');
        $('#btn-save').html('<i class = "bx bxs-save" ></i>Ubah Data');
        $('#nis').focus();
        $('#judul-form').text("Ubah Data Siswa");
      },
      error: function(jqXHR, textStatus, errorThrown) {
        $('.loading').fadeOut('fast');
        error_jaringan();
      }
    });
  }

  function delete_data(x) {
    Swal.fire({
      title: "MOHON DIBACA!",
      text: "Menghapus data ini akan menyebabkan hilangnya data lain yang terkait data ini. Apakah anda yakin akan melanjutkan?",
      icon: "info",
      showCancelButton: true,
      confirmButtonText: 'Yes, Hapus!',
      confirmButtonColor: '#1a305b',
      cancelButtonText: "No, Batalkan!",
      cancelButtonColor: '#6c757d'
    }).then((result) => {
      if (result.value) {
        $('.loading').fadeIn('fast');
        $.ajax({
          url: "<?= base_url(); ?>admin/data-siswa/delete",
          type: "POST",
          data: {
            q: x
          },
          dataType: "JSON",
          success: function(data) {
            $('.loading').fadeOut('fast');
            if (data.status) {
              reload();
            } else {
              Swal.fire({
                title: "GAGAL HAPUS",
                text: "Data Siswa Gagal Dihapus!",
                icon: "error",
                confirmButtonText: "Close",
                confirmButtonColor: '#1a305b',
              });
            }
          },
          error: function(jqXHR, textStatus, errorThrown) {
            $('.loading').fadeOut('fast');
            error_jaringan();
          }
        });
      }
    });
  }
</script>
<?= $this->endsection(); ?>