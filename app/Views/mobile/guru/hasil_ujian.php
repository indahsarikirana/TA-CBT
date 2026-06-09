<?= $this->extend('template_mobile'); ?>
<?= $this->section('content'); ?>
<div class="row content-row">
  <div class="col-md-12">
    <div class="content-header mb-4">
      <div class="title-content">
        <h1><?= $title; ?></h1>
      </div>
      <div class="box-button sembunyi" id="button-ku">
        <div id="btn-group" class="btn-group">
          <button id="btn-pdf" class="btn btn-danger"><i class='bx bxs-file-pdf'></i>
            Export PDF</button>
        </div>
      </div>
    </div>
    <div class="content-filter">
      <div class="row g-3 data-filter">
        <div class="col-md-12">
          <div class="filter-container">
            <label>Pilih Tahun Ajaran</label>
            <select id="filter-tahun-ajaran" class="form-select">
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
        <div class="col-md-12">
          <div class="filter-container">
            <label>Pilih Kelas</label>
            <select id="filter-kelas" class="form-select" disabled>
              <option value=""></option>
            </select>
          </div>
        </div>
        <div class="col-md-12">
          <div class="filter-container">
            <label>Pilih Tahap</label>
            <select id="filter-tahap" class="form-select" disabled>
              <option value=""></option>
              <option value="uh">UH</option>
              <option value="uts">UTS</option>
              <option value="uas">UAS</option>
              <option value="tryout">Tryout</option>
            </select>
          </div>
        </div>
        <div class="col-md-12">
          <div class="filter-container">
            <label>Pilih Ujian</label>
            <select id="filter-ujian" class="form-select" disabled>
              <option value=""></option>
            </select>
          </div>
        </div>
      </div>
    </div>
    <div class="content-data sembunyi" id="data">
      <div class="title-content-data">
        <h2>Daftar Hasil</h2>
      </div>
      <div class="box-data">
        <table id="table" class="table table-bordered">
          <thead>
            <tr>
              <th>No</th>
              <th>NIS</th>
              <th>Nama Siswa</th>
              <th>Nilai</th>
              <th>Keterangan</th>
            </tr>
          </thead>
          <tbody>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
<?= $this->endsection(); ?>
<?= $this->section('js'); ?>
<script>
  let table;
  let id_tahun_ajaran;
  let id_kelas;
  let tahap;
  let id_ujian;

  $('#filter-tahun-ajaran').select2({
    allowClear: false
  });

  $('#filter-kelas').select2({
    placeholder: "Pilih Kelas"
  });

  $('#filter-tahap').select2({
    placeholder: "Pilih Tahap"
  });

  $('#filter-ujian').select2({
    placeholder: "Pilih Ujian"
  });

  $(document).ready(function() {
    id_tahun_ajaran = $('#filter-tahun-ajaran').val();

    resetSelect('#filter-kelas');

    if (id_tahun_ajaran) {
      get_kelas();
    }
  });

  $('#filter-tahun-ajaran').change(function() {
    id_tahun_ajaran = $(this).val();

    resetSelect('#filter-kelas');
    resetSelect('#filter-tahap');
    resetSelect('#filter-ujian');

    if (id_tahun_ajaran) {
      get_kelas();
    }
  });

  function get_kelas() {
    loadingSelect('#filter-kelas');

    $.ajax({
      url: "<?= base_url(); ?>guru/hasil-ujian/get-kelas",
      type: "POST",
      dataType: "JSON",
      data: {
        q: id_tahun_ajaran
      },
      success: function(res) {
        let html = '<option value=""></option>';

        if (res.length > 0) {
          $.each(res, function(i, v) {
            html += `<option value="${v.id_kelas}">${v.label}</option>`;
          });

          enableSelect('#filter-kelas', html);
        } else {
          resetSelect('#filter-kelas');
        }
      },
      error: function() {
        error_jaringan();
      }
    });
  }

  $('#filter-kelas').change(function() {
    id_kelas = $(this).val();

    resetSelect('#filter-tahap');
    resetSelect('#filter-ujian');

    if (!id_kelas) return;

    loadingSelect('#filter-tahap');

    $.ajax({
      url: "<?= base_url(); ?>guru/hasil-ujian/get-tahap",
      type: "POST",
      dataType: "JSON",
      data: {
        q: id_kelas
      },
      success: function(res) {
        let html = '<option value=""></option>';

        if (res.length > 0) {
          $.each(res, function(i, v) {
            html += `<option value="${v.tahap}">${v.label}</option>`;
          });

          enableSelect('#filter-tahap', html);
        } else {
          resetSelect('#filter-tahap');

        }
      },
      error: function() {
        error_jaringan();
      }
    });
  });

  $('#filter-tahap').change(function() {
    tahap = $(this).val();

    resetSelect('#filter-ujian');

    if (!tahap || !id_kelas) return;

    loadingSelect('#filter-ujian');

    $.ajax({
      url: "<?= base_url(); ?>guru/hasil-ujian/get-ujian",
      type: "POST",
      dataType: "JSON",
      data: {
        q: id_kelas,
        y: tahap
      },
      success: function(res) {
        let html = '<option value=""></option>';

        if (res.length > 0) {
          $.each(res, function(i, v) {
            html += `<option value="${v.id_ujian}">${v.judul}</option>`;
          });

          enableSelect('#filter-ujian', html);
        } else {
          resetSelect('#filter-ujian');
        }
      },
      error: function() {
        error_jaringan();
      }
    });
  });

  $('#filter-ujian').change(function() {
    id_ujian = $(this).val();

    if (!id_ujian) return;

    $('#data').fadeOut('fast', function() {
      $(this).removeClass('sembunyi').fadeIn('fast');
      $('#button-ku').removeClass('sembunyi');

      load_data(id_ujian);
    });
  });

  function loadingSelect(el) {
    $(el)
      .prop('disabled', true)
      .html('<option>Loading...</option>')
      .trigger('change.select2');
  }

  function resetSelect(el) {
    $(el)
      .prop('disabled', true)
      .html('<option value=""></option>')
      .val(null)
      .trigger('change.select2');
  }

  function enableSelect(el, html) {
    $(el)
      .prop('disabled', false)
      .html(html)
      .val(null)
      .trigger('change.select2');
  }

  function load_data(id_ujian) {
    if ($.fn.DataTable.isDataTable('#table')) {
      $('#table').DataTable().destroy();
    }
    table = $("#table").DataTable({
      searching: false,
      processing: false,
      responsive: true,
      serverSide: true,
      paging: true,
      lengthChange: false,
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
        url: "<?= base_url(); ?>guru/hasil-ujian/list-data",
        type: "POST",
        data: function(d) {
          d.q = id_ujian;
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
      ],
    });

  };

  function reload() {
    table.ajax.reload(null, false);
  }


  $('#btn-pdf').click(function(e) {
    e.preventDefault();
    window.location.href = 'hasil-ujian/export-pdf?q=' + id_ujian
  });
</script>
<?= $this->endsection(); ?>