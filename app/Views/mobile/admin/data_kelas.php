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
            Tambah Data Kelas</button>
        </div>
      </div>
    </div>
    <div id="data">
      <div class="content-filter">
        <div class="row data-filter">
          <div class="col-md-6">
            <div class="filter-container">
              <label>Pilih Tahun Ajaran</label>
              <select id="filter-tahun-ajaran" class="form-select filternya">
                <?php foreach ($tahun_ajaran as $k): ?>
                  <?php
                  $selected = ($k->status === 'aktif') ? 'selected' : '';
                  ?>
                  <option value="<?php echo enc($k->id_tahun_ajaran); ?>" <?php echo $selected; ?>>
                    <?php echo $k->tahun_mulai . '/' . $k->tahun_selesai . ' (' . ucfirst($k->semester) . ')'; ?>
                  </option>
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
                <th>Nama Kelas</th>
                <th>Wali Kelas</th>
                <th>Jumlah Siswa</th>
                <th>Mapel Kelas</th>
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
        <div class="box-input sembunyi" id="kelas">
          <form id="form-add" method="post" role="form" class="was-validated" action="#">
            <div class="row">
              <div class="judul-input">
                <h3 id="judul-form">Tambah Data Kelas</h3>
              </div>
              <div class="col-md-6 mb-2">
                <div class="form-group">
                  <label class="col-form-label">Nama Kelas</label>
                  <input type="text" class="form-control" name="nama_kelas" id="nama_kelas" required>
                  <div class="valid-feedback"><i>*valid</i> </div>
                  <div class="invalid-feedback"><i>*required</i> </div>
                </div>
              </div>
              <div class="col-md-6">
                <div class="form-group">
                  <label class="col-form-label">Jurusan</label>
                  <select class="form-control boot-select" name="id_jurusan" id="id_jurusan" required>
                    <option value="" selected></option>
                    <?php foreach ($jurusan as $k): ?>
                      <option value="<?php echo enc($k->id_jurusan); ?>"><?php echo $k->nama_jurusan; ?></option>
                    <?php endforeach; ?>
                  </select>
                  <div class="valid-feedback"><i>*valid</i> </div>
                  <div class="invalid-feedback"><i>*required</i> </div>
                </div>
              </div>
              <div class="col-md-6 mb-2">
                <div class="form-group">
                  <label class="col-form-label">Wali Kelas</label>
                  <select class="form-control boot-select" name="id_wali" id="id_wali" required>
                    <option value="" selected></option>
                  </select>
                  <div class="valid-feedback"><i>*valid</i> </div>
                  <div class="invalid-feedback"><i>*required</i> </div>
                </div>
              </div>
            </div>
          </form>
        </div>
        <div class="box-input sembunyi" id="mapel">
          <form id="form-add-mapel" method="post" role="form" class="was-validated" action="#">
            <div class="row">
              <div class="judul-input">
                <h3 id="judul-form">Tambah Mata Pelajaran</h3>
              </div>
              <div class="col-md-12">
                <div class="form-group">
                  <label class="col-form-label">Mata Pelajaran</label>
                  <select class="form-control boot-select" name="id_mata_pelajaran" id="id_mata_pelajaran" required>
                  </select>
                  <div class="valid-feedback"><i>*valid</i> </div>
                  <div class="invalid-feedback"><i>*required</i> </div>
                </div>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>
    <div class="content-button sembunyi" id="buttonku">
    </div>
  </div>
</div>
<?= $this->endsection(); ?>
<?= $this->section('js'); ?>
<script>
  $(".filternya").select2({
    allowClear: false,
  });

  var ind = 0;
  var ubah = 0;

  $('#btn-add').click(function(e) {
    if (ind == 0) {
      add();
    } else if (ind == 1) {
      hilang();
    } else {
      hilang_mapel();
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
        $('#buttonku').html(`      
          <button type="button" id="btn-reset" class="btn-content-putih" onclick="reset_form()">
          <i class="bx bx-reset"></i> Reset
          </button>
          <button type="button" id="btn-save" class="btn-content-kuning">
            <i class='bx bx-save'></i> Simpan Data
          </button>`);
        $('#kelas').removeClass('sembunyi');
        $('#buttonku').removeClass('sembunyi');
        $('.loading').fadeOut('fast');
      })
    })
    $('#btn-add').html('<i class="bx bx-x-circle"></i> Kembali').removeClass("btn-primary").addClass(
      "btn-danger");
    $('#judul-form').text("Tambah Data Kelas");
    $('#nama_kelas').focus();
  }

  function hilang() {
    $('.loading').fadeIn('fast');
    ind = 0;
    $('#input').fadeOut('fast', function() {
      $(this).addClass('sembunyi');
      $('#data').fadeIn('fast', function() {
        $(this).removeClass('sembunyi');
        $('#kelas').addClass('sembunyi');
        $('#buttonku').empty();
        $('#buttonku').addClass('sembunyi');
        $('.loading').fadeOut('fast');
      });
    });
    $('#btn-add').html('<i class="bx bx-plus-circle"></i> Tambah Data Kelas').removeClass("btn-danger").addClass(
      "btn-primary");
  }

  function hilang_mapel() {
    $('.loading').fadeIn('fast');
    ind = 0;
    $('#input').fadeOut('fast', function() {
      $(this).addClass('sembunyi');
      $('#data').fadeIn('fast', function() {
        $(this).removeClass('sembunyi');
        $('#mapel').addClass('sembunyi');
        $('#buttonku').empty();
        $('#buttonku').addClass('sembunyi');
        $('.loading').fadeOut('fast');
      });
    });
    $('#btn-add').html('<i class="bx bx-plus-circle"></i> Tambah Data Kelas').removeClass("btn-danger").addClass(
      "btn-primary");
  }

  function reset_form() {
    ubah = 0;
    $('#form-add')[0].reset();
    $('.boot-select').val('').trigger('change');
    $('#btn-save').html('<i class = "bx bxs-save"></i> Simpan Data');
    $('#form-add').attr('action', "<?= base_url(); ?>admin/data-kelas/save");
  }

  function reset_form_mapel() {
    ubah = 0;
    $('#form-add-mapel')[0].reset();
    $('.boot-select').val('').trigger('change');
    $('#btn-save-mapel').html('<i class = "bx bxs-save"></i> Simpan Data');
    $('#form-add-mapel').attr('action', "<?= base_url(); ?>admin/data-kelas/save-mapel");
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
      url: "<?= base_url(); ?>admin/data-kelas/list-data",
      type: "POST",
      data: function(d) {
        d.tahun_ajaran = $("#filter-tahun-ajaran").val();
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
    ],
  });

  function reload() {
    table.ajax.reload(null, false);
  }

  $("#filter-tahun-ajaran").on("change", function() {
    table.ajax.reload();
  });

  $('#id_wali').select2({
    placeholder: "",
    allowClear: true,
    ajax: {
      url: "<?= base_url(); ?>admin/data-kelas/get-guru",
      type: "POST",
      dataType: "json",
      delay: 250,
      data: function(params) {
        return {
          search: params.term
        };
      },
      processResults: function(data) {
        return {
          results: data.map(function(item) {
            return {
              id: item.id_guru,
              text: item.nama
            };
          })
        };
      },
      cache: true,
    },
    minimumInputLength: 0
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
              text: data.message ? data.message : "Data Kelas Gagal Disimpan!",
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
      url: "<?= base_url(); ?>admin/data-kelas/edit",
      type: "POST",
      data: {
        q: id
      },
      dataType: "JSON",
      success: function(data) {
        $('.loading').fadeOut('fast');
        add();
        ubah = 1;
        $('#form-add').attr('action', "<?= base_url(); ?>admin/data-kelas/update?q=" + id);
        $('#nama_kelas').val(data.nama_kelas);
        $('#id_jurusan').val(data.id_jurusan).trigger('change');
        $('#id_wali').val(data.id_wali).trigger('change');
        $('#btn-save').html('<i class = "bx bxs-save" ></i>Ubah Data');
        $('#nama_kelas').focus();
        $('#judul-form').text("Ubah Data Kelas");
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
          url: "<?= base_url(); ?>admin/data-kelas/delete",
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
                text: "Data Kelas Gagal Dihapus!",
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

  var id_kelas;

  function tambah_mapel(x) {
    $('.loading').fadeIn('fast');
    reset_form_mapel();
    ind = 2;
    $('#data').fadeOut('fast', function() {
      $(this).addClass('sembunyi');
      $('#input').fadeIn('fast', function() {
        $(this).removeClass('sembunyi');
        $('#buttonku').html(`      
          <button type="button" id="btn-reset-mapel" class="btn-content-putih" onclick="reset_form_mapel()">
          <i class="bx bx-reset"></i> Reset
          </button>
          <button type="button" id="btn-save-mapel" class="btn-content-kuning">
            <i class='bx bx-save'></i> Simpan Data
          </button>`);
        $('#mapel').removeClass('sembunyi');
        $('#buttonku').removeClass('sembunyi');
        $('.loading').fadeOut('fast');
      })
    })
    $('#btn-add').html('<i class="bx bx-x-circle"></i> Kembali').removeClass("btn-primary").addClass(
      "btn-danger");
    $('#id_mata_pelajaran').focus();
    id_kelas = x;
  }

  $('#id_mata_pelajaran').select2({
    placeholder: "",
    allowClear: false,
    ajax: {
      url: "<?= base_url(); ?>admin/data-kelas/get-mapel",
      type: "POST",
      dataType: "json",
      delay: 250,
      data: function(params) {
        return {
          q: id_kelas,
          search: params.term
        };
      },
      processResults: function(data) {
        return {
          results: data.map(function(item) {
            return {
              id: item.id_mata_pelajaran,
              text: item.nama_mapel
            };
          })
        };
      },
      cache: true,
    },
    minimumInputLength: 0
  });

  $(document).on('click', '#btn-save-mapel', function(e) {
    e.preventDefault();
    $('#form-add-mapel').submit();
  });

  $(function() {
    $('#form-add-mapel').submit(function(evt) {
      let form = this;
      if (!form.checkValidity()) {
        form.reportValidity();
        return false;
      }

      evt.preventDefault();
      $('.loading').fadeIn('fast');
      var url = $(this).attr('action');
      var formData = new FormData(form);
      formData.append('id_kelas', id_kelas);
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
            hilang_mapel();
            reset_form_mapel();
            reload();
          } else {
            Swal.fire({
              title: "GAGAL SIMPAN",
              text: data.message ? data.message : "Data Mapel Gagal Disimpan!",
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

  function delete_mapel(x, z) {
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
          url: "<?= base_url(); ?>admin/data-kelas/delete-mapel",
          type: "POST",
          data: {
            q: x,
            y: z
          },
          dataType: "JSON",
          success: function(data) {
            $('.loading').fadeOut('fast');
            if (data.status) {
              reload();
            } else {
              Swal.fire({
                title: "GAGAL HAPUS",
                text: "Data Mapel Gagal Dihapus!",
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