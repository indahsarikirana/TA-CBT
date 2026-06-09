<?= $this->extend('template'); ?>
<?= $this->section('content'); ?>
<div class="row content-row">
  <div class="col-md-12">
    <div class="content-header">
      <div class="title-content">
        <h1><?= $title; ?></h1>
      </div>
    </div>
    <div class="content-filter">
      <div class="row data-filter">
        <div class="col-md-4">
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
        <div class="col-md-4">
          <div class="filter-container">
            <label>Pilih Kelas</label>
            <select id="filter-kelas" class="form-select" disabled>
              <option value=""></option>
            </select>
          </div>
        </div>
        <div class="col-md-4">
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
        <table id="table" class="table table-bordered mt-2">
          <thead>
            <tr>
              <th>No</th>
              <th>Nama Siswa</th>
              <th>Waktu Submit</th>
              <th>Nilai</th>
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
</div>
<div class="modal fade" id="modalJawaban" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-xl">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" onclick="reset_form()" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body detail-jawaban">
        <div id="detail">
          <div class="detail-identitas">
            <div class="header-detail-identitas">
              <div class="kiri">
                <h2 id="nama_siswa"></h2>
                <h3 id="nama_ujian"></h3>
              </div>
              <div class="kanan">
                <h2>Total Skor</h2>
                <h3 id="total_skor"></h3>
              </div>
            </div>
            <div class="status-identitas" id="status-identitas">
            </div>
          </div>
          <div class="detail-soal">
            <div class="header-detail-soal">
              <h2>Detail Jawaban per Soal</h2>
            </div>
            <div id="detail_soal"></div>
          </div>
          <div class="detail-button" id="tempat-btn-validasi">
          </div>
        </div>
        <div class="sembunyi" id="validasi">
          <div class="validasi-nilai">
            <div class="btn-group">
              <button type="button" class="btn btn-danger" id="btn-back"><i class="bx bx-x-circle"></i> Kembali</button>
            </div>
            <div class="atas-validasi">
              <div class="header-atas-validasi">
                <h2 id="nama_siswa_validasi"></h2>
                <h3 id="nama_ujian_validasi"></h3>
              </div>
              <div class="body-atas-validasi">
                <div class="kotak">
                  <h4>Nili AES (Otomatis)</h4>
                  <h2 id="nilai_aes_validasi"></h2>
                  <h4>Dari 100</h4>
                </div>
                <div class="kotak">
                  <h4>Nilai Manual Guru</h4>
                  <h2 id="nilai_manual_guru">_ _</h2>
                  <h4>Dari 100</h4>
                </div>
              </div>
            </div>
            <div class="tengah-validasi">
              <div class="header-tengah-validasi">
                <h2>Keputusan Guru</h2>
              </div>
              <div class="body-tengah-validasi">
                <div class="form-keputusan">
                  <input type="radio" id="setuju" name="keputusan_guru" value="setuju">
                  <label for="setuju" class="card-radio card-setuju">
                    <div class="icon-wrapper">
                      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                        <polyline points="22 4 12 14.01 9 11.01"></polyline>
                      </svg>
                    </div>
                    <div class="text-wrapper">
                      <span class="title">Setuju</span>
                      <span class="subtitle">Nilai AES diterima</span>
                    </div>
                  </label>
                  <input type="radio" id="tidak_setuju" name="keputusan_guru" value="tidak_setuju">
                  <label for="tidak_setuju" class="card-radio card-tidak-setuju">
                    <div class="icon-wrapper">
                      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="12" cy="12" r="10"></circle>
                        <line x1="15" y1="9" x2="9" y2="15"></line>
                        <line x1="9" y1="9" x2="15" y2="15"></line>
                      </svg>
                    </div>
                    <div class="text-wrapper">
                      <span class="title">Tidak Setuju</span>
                      <span class="subtitle">Input Nilai Manual</span>
                    </div>
                  </label>
                </div>
              </div>
            </div>
            <div class="sembunyi" id="penilaian-manual">
              <form id="form-manual" method="post" role="form" class="was-validated" action="<?= base_url(); ?>guru/jawaban-siswa/validasi">
                <div class="tengah-validasi">
                  <div class="header-tengah-validasi">
                    <h2>Input Nilai Manual</h2>
                  </div>
                  <div id="dataku">
                  </div>
                </div>
                <div class="tengah-validasi">
                  <div class="header-tengah-validasi">
                    <h2>Catatan Guru (Opsional)</h2>
                  </div>
                  <div class="body-tengah-validasi-3">
                    <textarea class="form-control" name="catatan_guru" id="catatan_guru" placeholder="Tulis Catatan Disini" style="height: 150px;"></textarea>
                  </div>
                </div>
              </form>
            </div>
            <div class="bawah-validasi" id="tempat-btn-simpan-validasi">
            </div>
          </div>
        </div>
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
  let id_ujian;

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

  };

  function reload() {
    table.ajax.reload(null, false);
  }

  let id_siswaku;
  let id_ujianku;
  let is_setuju = 0;
  let pg = [];
  let esai = [];
  let total_nilai = 0;
  let catatanku;
  let status_validasi;
  let is_edit = 0;
  let is_campuran = 0;
  let nilai_aes = 0;
  let nilai_pg = 0;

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
        $('#nama_siswa').text((res.nama_siswa ?? 'Siswa'));
        $('#nama_ujian').text((res.judul_ujian ?? 'Ujian') + ' - ' + (res.kelas_ujian ?? 'Kelas'));
        $('#total_skor').text((res.total_skor ?? 0) + ' / 100');
        $('#nama_siswa_validasi').text('Validasi Nilai - ' + (res.nama_siswa ?? 'Siswa'));
        $('#nama_ujian_validasi').text((res.judul_ujian ?? 'Ujian') + ' - ' + (res.kelas_ujian ?? 'Kelas'));

        if (res.is_campuran == 1) {
          nilai_aes = parseFloat(res.nilai_aes) || 0;
          nilai_pg = parseFloat(res.nilai_pg) || 0;

          $('#nilai_aes_validasi').text(formatNilai(nilai_aes + nilai_pg));
        } else {
          $('#nilai_aes_validasi').text(formatNilai(parseFloat(res.nilai_aes) || 0));
        }

        status_validasi = res.status_validasi;

        $('#status-identitas').removeClass('status-belum status-otomatis status-disetujui status-direvisi');
        if (status_validasi == 'belum') {
          $('#status-identitas')
            .addClass('status-belum')
            .html(`
            <i class='bx bx-loader-circle'></i>
            <span>Menunggu Validasi Guru</span>
              `);
        } else if (status_validasi == 'otomatis') {
          $('#status-identitas')
            .addClass('status-otomatis')
            .html(`
              <i class='bx bx-calculator'></i>
              <span>Dinilai Otomatis Sistem</span>
              `);
        } else if (status_validasi == 'disetujui') {
          $('#status-identitas')
            .addClass('status-disetujui')
            .html(`
              <i class='bx bx-check-circle'></i>
              <span>Disetujui Guru</span>
            `);
        } else if (status_validasi == 'direvisi') {
          $('#status-identitas')
            .addClass('status-direvisi')
            .html(`
            <i class='bx bx-edit-alt'></i>
            <span>Direvisi Guru</span>
          `);
        } else {
          $('#status-identitas').html(`
            <i class='bx bx-question-mark'></i>
            <span>Status Tidak Diketahui</span>
          `);
        }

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
                </div>
              `;
            });

            let bobot = parseFloat(item.bobot) || 0;
            let skorDapat = isJawabanBenar ? bobot : 0;

            let badgeClass = 'badge-skor-belum';

            if (res.status_validasi == 'otomatis') {
              badgeClass = 'badge-skor-otomatis';
            } else if (res.status_validasi == 'disetujui') {
              badgeClass = 'badge-skor-disetujui';
            } else if (res.status_validasi == 'direvisi') {
              badgeClass = 'badge-skor-direvisi';
            }

            html += `
              <div class="card-jawaban">
                <div class="header-card-jawaban">
                  <h3>Soal #${no}</h3>
                  <span class="badge-skor ${badgeClass}">
                    ${formatNilai(skorDapat)}/${formatNilai(bobot)}
                  </span>
                </div>

                <div class="body-card-jawaban">
                  <p class="soal">${item.pertanyaan}</p>

                  <div class="list-opsi">
                    ${htmlOpsi}
                  </div>
                </div>
              </div>
            `;
            no++;
          });
        }

        if (res.data_esai && res.data_esai.length > 0) {
          res.data_esai.forEach(function(item) {
            let skor = '0';

            if (res.status_validasi == 'direvisi' && item.nilai_manual !== null) {
              skor = formatNilai(item.nilai_manual);
            } else {
              skor = item.skor_aes !== null ?
                formatNilai(item.skor_aes) :
                '0';
            }

            let tulisan_skor;

            if (res.status_validasi == 'direvisi') {
              tulisan_skor = `<span class="badge-skor badge-skor-direvisi">Skor Guru: ${skor}</span>`;
            } else if (res.status_validasi == 'disetujui') {
              tulisan_skor = `<span class="badge-skor badge-skor-disetujui">Skor AES: ${skor}</span>`;
            } else if (res.status_validasi == 'belum') {
              tulisan_skor = `<span class="badge-skor badge-skor-belum">Skor AES: ${skor}</span>`;

            }

            html += `
            <div class="card-jawaban">
              <div class="header-card-jawaban">
                <h3>Soal #${no}</h3>
                ${tulisan_skor}
              </div>
              <div class="body-card-jawaban">
                <p class="soal">${item.pertanyaan}</p>
                <p class="jawaban-essai">
                  ${item.jawaban_teks ?? '<i class="text-muted">Tidak ada jawaban</i>'}
                </p>
              </div>
            </div>
          `;
            no++;
          });
        }

        if (no === 1) {
          html = '<div class="alert alert-warning">Belum ada data jawaban untuk siswa ini.</div>';
        }

        id_siswaku = res.id_siswa;
        id_ujianku = res.id_ujian;
        pg = res.data_pg;
        esai = res.data_esai;
        catatanku = res.catatan;
        is_campuran = res.is_campuran;

        $('#detail_soal').html(html);

        if (status_validasi == 'otomatis') {
          $('#tempat-btn-validasi').empty();
          $('#tempat-btn-simpan-validasi').empty();
        } else {
          if (status_validasi != 'belum') {
            $('#tempat-btn-validasi').html(`
              <div class="btn-group w-100">
                <button type="button"
                        class="btn btn-warning"
                        id="btn-validasi"
                        data-edit="1">
                  Edit Validasi Nilai
                </button>
              </div>`);

            $('#tempat-btn-simpan-validasi').html(`
              <div class="btn-group w-100">
                <button type="button"
                        class="btn btn-warning"
                        id="btn-simpan-validasi"
                        data-edit="1">
                  Update Validasi
                </button>
              </div>`);
          } else {
            $('#tempat-btn-validasi').html(`
              <div class="btn-group w-100">
                <button type="button"
                        class="btn btn-warning"
                        id="btn-validasi"
                        data-edit="0">
                  Validasi Nilai
                </button>
              </div>`);

            $('#tempat-btn-simpan-validasi').html(`
              <div class="btn-group w-100">
                <button type="button"
                        class="btn btn-warning"
                        id="btn-simpan-validasi"
                        data-edit="0">
                  Simpan Validasi
                </button>
              </div>`);
          }
        }
      },
      error: function() {
        $('.loading').fadeOut('fast');
        error_jaringan();
      }
    });
  }

  function formatNilai(nilai) {
    return Number.isInteger(parseFloat(nilai)) ?
      parseInt(nilai) :
      parseFloat(nilai).toFixed(2);
  }

  $(document).ready(function() {
    $(document).on('click', '#btn-validasi', function(e) {
      e.preventDefault();
      is_edit = $(this).data('edit');

      $('#detail').fadeOut('fast', function() {
        $(this).addClass('sembunyi');
        $('#validasi').removeClass('sembunyi').hide().fadeIn('fast');
      });

      $('#dataku').empty();

      if (is_campuran == 1) {
        $('#dataku').html(`
            <div class="body-tengah-validasi-2">
              <h2>1. Pilihan Ganda (Dinilai Otomatis)</h2>
              <table class="table">
                <thead>
                  <tr>
                    <th>No</th>
                    <th>Pertanyaan</th>
                    <th>Jawaban Siswa</th>
                    <th>Kunci Jawaban</th>
                    <th>Status</th>
                    <th>Nilai</th>
                  </tr>
                </thead>
                <tbody id="data-soal-pg"></tbody>
              </table>
            </div>

            <div class="body-tengah-validasi-2">
              <h2>2. Esai (Perlu Validasi Guru)</h2>
              <table class="table">
                <thead>
                  <tr>
                    <th>No</th>
                    <th>Pertanyaan</th>
                    <th>Jawaban</th>
                    <th>Skor AES</th>
                    <th>Nilai Manual</th>
                  </tr>
                </thead>
                <tbody id="data-soal-esai"></tbody>
              </table>
            </div>
          `);
      } else {
        $('#dataku').html(`
          <div class="body-tengah-validasi-2">
            <table class="table">
              <thead>
                <tr>
                  <th>No</th>
                  <th>Pertanyaan</th>
                  <th>Jawaban</th>
                  <th>Skor AES</th>
                  <th>Nilai Manual</th>
                </tr>
              </thead>
              <tbody id="data-soal-esai"></tbody>
            </table>
          </div>
        `);
      }

      if (is_edit == 1) {
        if (status_validasi == 'disetujui') {
          $('#setuju').prop('checked', true).trigger('change');
        } else if (status_validasi == 'direvisi') {
          $('#tidak_setuju').prop('checked', true).trigger('change');
        }
      }
    });

    $(document).on('click', '#btn-back', function(e) {
      e.preventDefault();
      $('#validasi').fadeOut('fast', function() {
        $(this).addClass('sembunyi');
        $('#detail').removeClass('sembunyi').hide().fadeIn('fast');
      });
    });
  });

  function reset_form() {
    is_setuju = 0;
    pg = [];
    esai = [];
    total_nilai = 0;
    is_edit = 0;
    is_campuran = 0;
    nilai_aes = 0;
    nilai_pg = 0;

    $('#form-manual')[0].reset();
    $('input[name="keputusan_guru"]').prop('checked', false);

    $('#penilaian-manual').addClass('sembunyi');

    $('#nilai_manual_guru').text('0');
    $('#dataku').empty();

    $('#validasi').fadeOut('fast', function() {
      $(this).addClass('sembunyi');
      $('#detail').removeClass('sembunyi').hide().fadeIn('fast');
    });
  }

  $(document).ready(function() {
    $('input[name="keputusan_guru"]').on('change', function() {
      let keputusan = $(this).val();
      if (keputusan == 'tidak_setuju') {
        $('#penilaian-manual').removeClass('sembunyi');

        let htmlPg = '';

        if (pg && pg.length > 0) {
          pg.forEach((item, index) => {

            let jawabanSiswa = '-';
            let kunciJawaban = '-';
            let status = 'Salah';
            let nilai = 0;

            item.opsi_jawaban.forEach(function(opsi) {

              if (opsi.id_pilihan_jawaban == item.id_pilihan_terpilih) {
                jawabanSiswa = opsi.label + '. ' + opsi.isi_jawaban;
              }

              if (opsi.is_benar == 1) {
                kunciJawaban = opsi.label + '. ' + opsi.isi_jawaban;

                if (opsi.id_pilihan_jawaban == item.id_pilihan_terpilih) {
                  status = 'Benar';
                  nilai = item.bobot;
                }
              }
            });

            htmlPg += `
            <tr>
              <td class="text-center">${index + 1}</td>
              <td>${item.pertanyaan}</td>
              <td>${jawabanSiswa}</td>
              <td>${kunciJawaban}</td>
              <td class="text-center">
                <span class="${status == 'Benar' ? 'text-green' : 'text-red'}">
                  ${status}
                </span>
              </td>
              <td class="text-center">${formatNilai(nilai)}</td>
            </tr>
          `;
          });

          $('#data-soal-pg').html(htmlPg);
        }

        /* =========================
           TABEL ESAI
        ========================= */

        let htmlEsai = '';

        esai.forEach((item, index) => {

          let nilaiManual = item.nilai_manual !== null ?
            item.nilai_manual :
            '';

          htmlEsai += `
          <tr>
            <td class="text-center" width="5%">${index + 1}</td>
            <td width="35%">${item.pertanyaan}</td>
            <td width="40%">${item.jawaban_teks}</td>
            <td class="text-center" width="10%">
              ${formatNilai(item.skor_aes ?? 0)}
            </td>
            <td width="10%">
              <input
                type="text"
                class="form-control"
                name="nilai_manual[${item.id_soal}]"
                data-bobot="${item.bobot}"
                value="${nilaiManual !== '' ? formatNilai(nilaiManual) : ''}"
                required>
              <div class="valid-feedback"><i>*valid</i></div>
              <div class="invalid-feedback"><i>*required</i></div>
            </td>
          </tr>
        `;
        });

        $('#data-soal-esai').html(htmlEsai);

        /* =========================
           TOTAL NILAI MANUAL
        ========================= */

        total_nilai = 0;

        if (is_campuran == 1) {
          total_nilai = nilai_pg;
        }

        $('input[name^="nilai_manual"]').each(function() {
          total_nilai += parseFloat($(this).val()) || 0;
        });
        $('#nilai_manual_guru').text(formatNilai(total_nilai));
        if (catatanku) {
          $('#catatan_guru').val(catatanku);
        }
        is_setuju = 0;
      } else {
        $('#penilaian-manual').addClass('sembunyi');
        $('#data-soal').empty();
        $('#data-soal-pg').empty();
        $('#data-soal-esai').empty();
        is_setuju = 1;
      }
    });
  });

  $(document).on('input', 'input[name^="nilai_manual"]', function() {
    total_nilai = 0;

    if (is_campuran == 1) {
      total_nilai = nilai_pg;
    }

    $('input[name^="nilai_manual"]').each(function() {
      let nilai = parseFloat($(this).val()) || 0;
      let bobot = parseFloat($(this).data('bobot')) || 0;

      if (nilai > bobot) {
        Swal.fire({
          icon: 'warning',
          title: 'Nilai Melebihi Bobot',
          text: 'Nilai maksimal untuk soal ini adalah ' + bobot,
          confirmButtonColor: '#3085d6'
        });
        $(this).val(bobot);
        nilai = bobot;
      }
      total_nilai += nilai;
    });
    $('#nilai_manual_guru').text(total_nilai);
  });

  $(document).on('click', '#btn-simpan-validasi', function(e) {
    e.preventDefault();
    $('#form-manual').submit();
  });

  $(function() {
    $('#form-manual').submit(function(evt) {
      let form = this;
      if (!form.checkValidity()) {
        form.reportValidity();
        return false;
      }

      evt.preventDefault();
      $('.loading').fadeIn('fast');
      var url = $(this).attr('action');
      var formData = new FormData(form);

      formData.append('id_siswa', id_siswaku);
      formData.append('id_ujian', id_ujianku);
      formData.append('is_setuju', is_setuju);
      formData.append('total_nilai', total_nilai);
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
            reset_form();
            load_data(id_ujian);
            $('#modalJawaban').modal('hide');
          } else {
            Swal.fire({
              title: "GAGAL SIMPAN",
              text: data.message ? data.message : "Validasi Gagal Disimpan!",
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

  $('#modalJawaban').on('hidden.bs.modal', function() {
    reset_form();
  });
</script>
<?= $this->endsection(); ?>