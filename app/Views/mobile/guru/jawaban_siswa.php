<?= $this->extend('template_mobile'); ?>
<?= $this->section('content'); ?>
<div class="row content-row">
  <div class="col-md-12">
    <div class="content-header mb-4">
      <div class="title-content">
        <h1><?= $title; ?></h1>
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
        <h2>Daftar Jawaban</h2>
      </div>
      <div class="box-data">
        <table id="table" class="table table-bordered">
          <thead>
            <tr>
              <th>No</th>
              <th>Nama Siswa</th>
              <th>Waktu Submit</th>
              <th>Nilai</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
<div class="modal fade" id="modalJawaban" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body detail-jawaban">
        <h2 id="nama_siswa"></h2>
        <div class="header-detail-jawaban">
          <h6>Detail Jawaban</h6>
          <div class="total-skor">
            <p>Total Skor :</p>
            <span id="total_skor">85/100</span>
          </div>
        </div>
        <div id="detail_jawaban"></div>
      </div>
    </div>
  </div>
</div>
<?= $this->endsection(); ?>
<?= $this->section('js'); ?>
<script>
  let table;

  $('#filter-tahun-ajaran').select2({
    allowClear: false
  });

  $('#filter-kelas').select2({
    placeholder: "Pilih Kelas",
  });

  $('#filter-ujian').select2({
    placeholder: "Pilih Ujian",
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
      url: "<?= base_url(); ?>guru/jawaban-siswa/get-kelas",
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

    resetSelect('#filter-ujian');

    if (!id_kelas) return;

    loadingSelect('#filter-ujian');

    $.ajax({
      url: "<?= base_url(); ?>guru/jawaban-siswa/get-ujian",
      type: "POST",
      dataType: "JSON",
      data: {
        q: id_kelas,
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
    let id_ujian = $(this).val();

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
        url: "<?= base_url(); ?>guru/jawaban-siswa/list-data",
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

  function detail_data(id_ujian, tipe_ujian, id_siswa) {
    $('.loading').fadeIn('fast');

    $.ajax({
      url: "<?= base_url(); ?>guru/jawaban-siswa/detail",
      type: "POST",
      data: {
        q: id_ujian,
        y: tipe_ujian,
        s: id_siswa
      },
      dataType: "JSON",
      success: function(res) {
        $('.loading').fadeOut('fast');

        $('#modalJawaban').modal('show');
        $('#nama_siswa').text('Jawaban : ' + (res.nama_siswa ?? 'Siswa'));
        $('#total_skor').text((res.total_skor ?? 0) + '/100');

        let html = ``;
        let no = 1;

        if (res.data_pg && res.data_pg.length > 0) {
          res.data_pg.forEach(function(item) {
            let htmlOpsi = '';
            let isJawabanBenar = false;

            item.opsi_jawaban.forEach(function(opsi) {
              let statusClass = '';

              if (opsi.id_pilihan_jawaban == item.id_pilihan_terpilih) {
                if (opsi.is_benar == 1) {
                  statusClass = 'hijau';
                  isJawabanBenar = true;
                } else {
                  statusClass = 'merah';
                }
              } else if (opsi.is_benar == 1) {
                statusClass = 'hijau';
              }

              htmlOpsi += `
                <div class="pilihan">
                    <div class="kiri ${statusClass}">${opsi.label}</div>
                    <div class="kanan ${statusClass}">${opsi.isi_jawaban}</div>
                </div>`;
            });

            let bobot = item.bobot ?? 0;
            let skorDapat = isJawabanBenar ? bobot : 0;

            html += `
            <div class="card-jawaban">
                <div class="header-card-jawaban">
                    <h3>Soal #${no}</h3>
                    <span class="badge-skor">${skorDapat}/${bobot}</span>
                </div>
                <div class="body-card-jawaban">
                    <p class="soal">${item.pertanyaan}</p>
                    <div class="list-opsi">
                        ${htmlOpsi}
                    </div>
                </div>
            </div>`;
            no++;
          });
        }

        if (res.data_esai && res.data_esai.length > 0) {
          res.data_esai.forEach(function(item) {
            let skor = item.skor_aes !== null ? parseFloat(item.skor_aes).toFixed(2) : '0.00';

            html += `
            <div class="card-jawaban">
              <div class="header-card-jawaban">
                <h3>Soal #${no}</h3>
                <span class="badge-skor">Skor: ${skor}</span>
              </div>
              <div class="body-card-jawaban">
                <p class="soal">${item.pertanyaan}</p>
                <p class="jawaban-essai"> ${item.jawaban_teks ?? '<i class="text-muted">Tidak ada jawaban</i>'}</p>
              </div>
            </div>
          `;
            no++;
          });
        }

        if (no === 1) {
          html = '<div class="alert alert-warning">Belum ada data jawaban untuk siswa ini.</div>';
        }

        $('#detail_jawaban').html(html);
      },
      error: function() {
        $('.loading').fadeOut('fast');
        error_jaringan();
      }
    });
  }
</script>
<?= $this->endsection(); ?>