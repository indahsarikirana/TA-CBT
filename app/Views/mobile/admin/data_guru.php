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
            Tambah Data Guru</button>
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
        <div class="box-data" id="data">
          <table id="table" class="table table-bordered mt-3">
            <thead>
              <tr>
                <th>No</th>
                <th>Foto</th>
                <th>Data Guru</th>
                <th>Guru Pengampu</th>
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
        <div class="box-input sembunyi" id="guru">
          <form id="form-add" method="post" role="form" class="was-validated" action="#">
            <div class="row">
              <div class="judul-input">
                <h3 id="judul-form">Tambah Data Guru</h3>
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
                  <label class="col-form-label">NIP</label>
                  <input type="text" class="form-control nip" name="nip" id="nip" required>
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
                  <label class="col-form-label">Email</label>
                  <input type="email" class="form-control" name="email" id="email" required>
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
        <div class="box-input sembunyi" id="guru_mapel">
          <form id="form-add-guru-mapel" method="post" role="form" class="was-validated" action="#">
            <div class="row">
              <div class="judul-input">
                <h3 id="judul-form">Tambah Pengampu Guru</h3>
              </div>
              <div class="col-md-6 mb-2">
                <div class="form-group">
                  <label class="col-form-label">Mata Pelajaran</label>
                  <select class="form-control boot-select" name="id_mata_pelajaran" id="id_mata_pelajaran" required>
                    <option value="" selected></option>
                    <?php foreach ($mapel as $k): ?>
                      <option value="<?php echo enc($k->id_mata_pelajaran); ?>"><?php echo $k->nama_mapel; ?></option>
                    <?php endforeach; ?>
                  </select>
                  <div class="valid-feedback"><i>*valid</i> </div>
                  <div class="invalid-feedback"><i>*required</i> </div>
                </div>
              </div>
              <div class="col-md-6">
                <div class="form-group">
                  <label class="col-form-label">Kelas</label>
                  <select class="form-control boot-select" name="id_kelas" id="id_kelas" disabled required>
                    <option value="" selected></option>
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
      hilang_guru_mapel();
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
        $('#guru').removeClass('sembunyi');
        $('#buttonku').removeClass('sembunyi');
        $('.loading').fadeOut('fast');
      })
    })
    $('#btn-add').html('<i class="bx bx-x-circle"></i> Kembali').removeClass("btn-primary").addClass(
      "btn-danger");
    $('#judul-form').text("Tambah Data Guru");
    $('#foto').focus();
  }

  function hilang() {
    $('.loading').fadeIn('fast');
    ind = 0;
    $('#input').fadeOut('fast', function() {
      $(this).addClass('sembunyi');
      $('#data').fadeIn('fast', function() {
        $(this).removeClass('sembunyi');
        $('#guru').addClass('sembunyi');
        $('#buttonku').empty();
        $('#buttonku').addClass('sembunyi');
        $('.loading').fadeOut('fast');
      });
    });
    $('#btn-add').html('<i class="bx bx-plus-circle"></i> Tambah Data Guru').removeClass("btn-danger").addClass(
      "btn-primary");
  }

  function hilang_guru_mapel() {
    $('.loading').fadeIn('fast');
    ind = 0;
    $('#guru_mapel').fadeOut('fast', function() {
      $(this).addClass('sembunyi');
      $('#data').fadeIn('fast', function() {
        $(this).removeClass('sembunyi');
        $('#guru_mapel').addClass('sembunyi');
        $('#buttonku').empty();
        $('#buttonku').addClass('sembunyi');
        $('.loading').fadeOut('fast');
      });
    });
    $('#btn-add').html('<i class="bx bx-plus-circle"></i> Tambah Data Guru').removeClass("btn-danger").addClass(
      "btn-primary");
  }

  function reset_form() {
    ubah = 0;
    $('#form-add')[0].reset();
    $('.boot-select').val('').trigger('change');
    $('#btn-save').html('<i class = "bx bxs-save"></i> Simpan Data');
    $('#form-add').attr('action', "<?= base_url(); ?>admin/data-guru/save");
    $('#foto').prop('required', true);
  }

  function reset_form_guru_mapel() {
    ubah = 0;
    $('#form-add-guru-mapel')[0].reset();
    $('.boot-select').val('').trigger('change');
    $('#btn-save-guru-mapel').html('<i class = "bx bxs-save"></i> Simpan Data');
    $('#form-add-guru-mapel').attr('action', "<?= base_url(); ?>admin/data-guru/save-guru-mapel");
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
      url: "<?= base_url(); ?>admin/data-guru/list-data",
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
    ],
  });

  function reload() {
    table.ajax.reload(null, false);
  }


  $("#filter-tahun-ajaran").on("change", function() {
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
              text: data.message ? data.message : "Data Guru Gagal Disimpan!",
              icon: "error",
              confirmButtonText: "Close",
            });
          }
        },
        error: function() {
          $('.loading').fadeOut('fast');
          error_jaringan();
        }
      });
    });
  });

  function edit_data(id) {
    $('.loading').fadeIn('fast');
    $.ajax({
      url: "<?= base_url(); ?>admin/data-guru/edit",
      type: "POST",
      data: {
        q: id
      },
      dataType: "JSON",
      success: function(data) {
        $('.loading').fadeOut('fast');
        add();
        ubah = 1;
        $('#form-add').attr('action', "<?= base_url(); ?>admin/data-guru/update?q=" + id);
        $('#foto').removeAttr('required');
        $('#nip').val(data.nip);
        $('#nama').val(data.nama);
        $('#email').val(data.email);
        $('#status').val(data.status).trigger('change');
        $('#btn-save').html('<i class = "bx bxs-save" ></i>Ubah Data');
        $('#nip').focus();
        $('#judul-form').text("Ubah Data Guru");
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
          url: "<?= base_url(); ?>admin/data-guru/delete",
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
                text: "Data Guru Gagal Dihapus!",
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

  var id_guru;

  function tambah_guru_mapel(x) {
    $('.loading').fadeIn('fast');
    reset_form_guru_mapel();
    ind = 2;
    $('#data').fadeOut('fast', function() {
      $(this).addClass('sembunyi');
      $('#input').fadeIn('fast', function() {
        $(this).removeClass('sembunyi');
        $('#buttonku').html(`      
          <button type="button" id="btn-reset-guru-mapel" class="btn-content-putih" onclick="reset_form_guru_mapel()">
          <i class="bx bx-reset"></i> Reset
          </button>
          <button type="button" id="btn-save-guru-mapel" class="btn-content-kuning">
            <i class='bx bx-save'></i> Simpan Data
          </button>`);
        $('#guru_mapel').removeClass('sembunyi');
        $('#buttonku').removeClass('sembunyi');
        $('.loading').fadeOut('fast');
      })
    })
    $('#btn-add').html('<i class="bx bx-x-circle"></i> Kembali').removeClass("btn-primary").addClass(
      "btn-danger");
    $('#id_mata_pelajaran').focus();
    id_guru = x;
  }

  $('#id_mata_pelajaran').change(function() {
    id_mapel = $(this).val();

    $('#id_kelas')
      .prop('disabled', true)
      .html('<option>Loading...</option>')
      .trigger('change.select2');

    if (!id_mapel) {
      $('#id_kelas')
        .html('<option value=""></option>')
        .trigger('change.select2');
      return;
    }

    $.ajax({
      url: "<?= base_url(); ?>admin/data-guru/get-kelas",
      type: "POST",
      data: {
        q: id_mapel,
      },
      dataType: "JSON",
      success: function(res) {
        let html = '<option value=""></option>';

        if (res.length > 0) {
          $.each(res, function(i, v) {
            html += `<option value="${v.id_kelas}">${v.nama_kelas}</option>`;
          });

          $('#id_kelas').prop('disabled', false);
        } else {
          html += '<option value="">Tidak ada kelas</option>';
        }

        $('#id_kelas')
          .html(html)
          .val(null)
          .trigger('change.select2');
      },
      error: function() {
        error_jaringan();
      }
    });
  });

  $(document).on('click', '#btn-save-guru-mapel', function(e) {
    e.preventDefault();
    $('#form-add-guru-mapel').submit();
  });

  $(function() {
    $('#form-add-guru-mapel').submit(function(evt) {
      let form = this;
      if (!form.checkValidity()) {
        form.reportValidity();
        return false;
      }

      evt.preventDefault();
      $('.loading').fadeIn('fast');
      var url = $(this).attr('action');
      var formData = new FormData(form);
      formData.append('id_guru', id_guru);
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
            hilang_guru_mapel();
            reset_form_guru_mapel();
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

  function delete_guru_mapel(x) {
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
          url: "<?= base_url(); ?>admin/data-guru/delete-guru-mapel",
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