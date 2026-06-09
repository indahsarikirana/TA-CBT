<?= $this->extend('template_mobile'); ?>
<?= $this->section('content'); ?>
<div class="row content-row">
  <div class="col-md-12">
    <div class="content-header mb-4">
      <div class="title-content">
        <h1><?= $title; ?></h1>
      </div>
      <div class="box-button">
        <div id="btn-group" class="btn-group">
          <button id="btn-add" class="btn btn-primary"><i class="bx bx-plus-circle"></i>
            Tambah Tahun Ajaran</button>
        </div>
      </div>
    </div>
    <div class="content-data">
      <div class="box-data" id="data">
        <table id="table" class="table table-bordered mt-3">
          <thead>
            <tr>
              <th>No</th>
              <th>Tahun</th>
              <th>Semester</th>
              <th>Status</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
          </tbody>
        </table>
      </div>
      <div class="box-input sembunyi" id="input">
        <form id="form-add" method="post" role="form" class="was-validated" action="#">
          <div class="row">
            <div class="judul-input">
              <h3 id="judul-form">Tambah Tahun Ajaran</h3>
            </div>
            <div class="col-md-6 mb-2">
              <div class="form-group">
                <label class="col-form-label">Tahun Mulai</label>
                <input type="number" max="9999" class="form-control" name="tahun_mulai" id="tahun_mulai" required>
                <div class="valid-feedback"><i>*valid</i> </div>
                <div class="invalid-feedback"><i>*required</i> </div>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group">
                <label class="col-form-label">Tahun Selesai</label>
                <input type="number" max="9999" class="form-control" name="tahun_selesai" id="tahun_selesai" required>
                <div class="valid-feedback"><i>*valid</i> </div>
                <div class="invalid-feedback"><i>*required</i> </div>
              </div>
            </div>
            <div class="col-md-6 mb-3">
              <div class="form-group">
                <label class="col-form-label">Semester</label>
                <select class="form-control boot-select" name="semester" id="semester" required>
                  <option value="" selected></option>
                  <option value="ganjil">Ganjil</option>
                  <option value="genap">Genap</option>
                </select>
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
<?= $this->endsection(); ?>
<?= $this->section('js'); ?>
<script>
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
        $('.loading').fadeOut('fast');
        $('#buttonku').removeClass('sembunyi');
      })
    })
    $('#btn-add').html('<i class="bx bx-x-circle"></i> Kembali').removeClass("btn-primary").addClass(
      "btn-danger");
    $('#judul-form').text("Tambah Tahun Ajaran");
    $('#tahun_mulai').focus();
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
    $('#btn-add').html('<i class="bx bx-plus-circle"></i> Tambah Tahun Ajaran').removeClass("btn-danger").addClass(
      "btn-primary");
  }

  function reset_form() {
    ubah = 0;
    $('#form-add')[0].reset();
    $('.boot-select').val('').trigger('change');
    $('#btn-save').html('<i class = "bx bxs-save"></i> Simpan Data');
    $('#form-add').attr('action', "<?= base_url(); ?>admin/tahun-ajaran/save");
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
      url: "<?= base_url(); ?>admin/tahun-ajaran/list-data",
      type: "POST",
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
        className: "text-center",
        orderable: false,
        createdCell: function(td, cellData, rowData, row, col) {
          $(td).css({
            "vertical-align": "middle",
          });
        },
      },
      {
        targets: 2,
        className: "text-center",
        orderable: false,
        createdCell: function(td, cellData, rowData, row, col) {
          $(td).css({
            "vertical-align": "middle",
          });
        },
      },
      {
        targets: [3],
        className: "text-center",
        orderable: false,
        createdCell: function(td, cellData, rowData, row, col) {
          $(td).css({
            "vertical-align": "middle",
          });
        },
      },
      {
        targets: [4],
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
              text: data.message ? data.message : "Tahun Ajaran Gagal Disimpan!",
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
      url: "<?= base_url(); ?>admin/tahun-ajaran/edit",
      type: "POST",
      data: {
        q: id
      },
      dataType: "JSON",
      success: function(data) {
        $('.loading').fadeOut('fast');
        add();
        ubah = 1;
        $('#form-add').attr('action', "<?= base_url(); ?>admin/tahun-ajaran/update?q=" + id);
        $('#tahun_mulai').val(data.tahun_mulai);
        $('#tahun_selesai').val(data.tahun_selesai);
        $('#semester').val(data.semester).trigger('change');
        $('#status').val(data.status).trigger('change');
        $('#btn-save').html('<i class = "bx bxs-save" ></i>Ubah Data');
        $('#tahun_mulai').focus();
        $('#judul-form').text("Ubah Tahun Ajaran");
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
          url: "<?= base_url(); ?>admin/tahun-ajaran/delete",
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
                text: "Tahun Ajaran Gagal Dihapus!",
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