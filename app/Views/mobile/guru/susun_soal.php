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
      <div class="row data-filter">
        <div class="col-md-6">
          <div class="pilih-ujian-container">
            <label>Pilih Ujian</label>
            <select id="pilih_ujian" class="form-select pilih-ujian">
              <option value="" selected></option>
              <?php foreach ($ujian as $k): ?>
                <option value="<?php echo enc($k->id_ujian); ?>"><?php echo $k->judul; ?></option>
              <?php endforeach; ?>
            </select>
          </div>
        </div>
      </div>
    </div>
    <div class="row g-3" id="soalku">
    </div>
  </div>
</div>
<?= $this->endsection(); ?>
<?= $this->section('js'); ?>
<script>
  $(".pilih-ujian").select2({
    placeholder: "Pilih Ujian",
    allowClear: false,
  });

  let id_ujian;
  let tipe_ujian;
  let jml_soal;
  let jml_pg;
  let jml_esai;
  let total_bobot;

  $('#pilih_ujian').change(function(e) {
    e.preventDefault();

    id_ujian = $(this).val();

    if (id_ujian) {
      get_soal(id_ujian);
    } else {
      $('#data-soal').html('');
    }
  });

  function get_soal(x) {
    $('.loading').fadeIn('fast');

    $.ajax({
      type: "POST",
      url: "<?= base_url(); ?>guru/susun-soal/list-data",
      data: {
        q: x
      },
      dataType: "JSON",
      success: function(res) {
        $('.loading').fadeOut('fast');
        tipe_ujian = res.tipe_ujian;
        jml_soal = res.jml_soal;
        total_bobot = parseInt(res.total_bobot);

        $('.select-kunci').each(function() {
          if ($(this).hasClass("select2-hidden-accessible")) {
            $(this).select2('destroy');
          }
        });

        $('#soalku').empty();
        $('#data-soal').empty();
        $('#data-soal-campuran-pg').empty();
        $('#data-soal-campuran-esai').empty();

        if (res.tipe_ujian == 'pg' || res.tipe_ujian == 'esai') {
          $('#soalku').html(`
                <div class="col-md-12">
        <form id="form-add" method="post" role="form" action="<?= base_url(); ?>guru/susun-soal/save">
          <div id="data-soal"></div>
        </form>
        <div class="content-button">
          <button type="button" id="btn-tambah" class="btn-content-putih">
            <i class='bx bx-plus'></i> Tambah Soal
          </button>
          <button type="button" id="btn-save" class="btn-content-kuning">
            <i class='bx bx-save'></i> Simpan Soal
          </button>
        </div>
      </div>
      <div class="col-md-12">
        <div class="content-info">
          <div class="header-content-info">
            <h3>Ringkasan Ujian</h3>
          </div>
          <div class="body-content-info">
            <div class="info-item">
              <span class="label">Jumlah Soal</span>
              <span id="jml_soal" class="value">1</span>
            </div>
            <div class="info-item">
              <span class="label">Total Bobot</span>
              <span id="total_bobot" class="value">0 poin</span>
            </div>
            <div class="info-item">
              <span class="label">Durasi</span>
              <span id="durasi" class="value">120 menit</span>
            </div>
            <div class="info-item">
              <span class="label">Penilaian</span>
              <span class="value text-success">Otomatis</span>
            </div>
          </div>
        </div>
      </div>
          `);

          if (res.status) {
            $('#data-soal').html(res.html);
          } else {
            $('#data-soal').html('<p class="text-center">Gagal load data</p>');
          }

          if (total_bobot >= 100) {
            $('#btn-tambah').prop('disabled', true);
          } else {
            $('#btn-tambah').prop('disabled', false);
          }
        } else if (res.tipe_ujian == 'campuran') {
          $('#soalku').html(`
          <div class="col-md-12">
              <div class="page-button-campuran">
                <button type="button" class="active" id="btn-campuran-pg">PG</button>
                <button type="button" id="btn-campuran-esai">Esai</button>
              </div>
              <form id="form-add" method="post" role="form" action="<?= base_url(); ?>guru/susun-soal/save">
                <div class="sembunyi" id="soal-campuran-esai">
                  <div id="data-soal-campuran-esai"></div>
                </div>
                <div id="soal-campuran-pg">
                  <div id="data-soal-campuran-pg"></div>
                </div>
              </form>
              <div class="content-button">
                <button type="button" id="btn-tambah-campuran" class="btn-content-putih">
                  <i class='bx bx-plus'></i> Tambah Soal
                </button>
                <button type="button" id="btn-save" class="btn-content-kuning">
                  <i class='bx bx-save'></i> Simpan Soal
                </button>
              </div>
            </div>
            <div class="col-md-12">
              <div class="content-info">
                <div class="header-content-info">
                  <h3>Ringkasan Ujian</h3>
                </div>
                <div class="body-content-info">
                  <div class="info-item">
                    <span class="label">Jumlah Soal</span>
                    <span id="jml_soal" class="value">1</span>
                  </div>
                  <div class="info-item">
                    <span class="label">Total Bobot</span>
                    <span id="total_bobot" class="value">0 poin</span>
                  </div>
                  <div class="info-item">
                    <span class="label">Durasi</span>
                    <span id="durasi" class="value">120 menit</span>
                  </div>
                  <div class="info-item">
                    <span class="label">Penilaian</span>
                    <span class="value text-success">Otomatis</span>
                  </div>
                </div>
              </div>
            </div>
          `);

          if (res.status) {
            $('#data-soal-campuran-pg').html(res.html_pg);
            $('#data-soal-campuran-esai').html(res.html_esai);
          } else {
            $('#data-soal-campuran-pg').html('<p class="text-center">Gagal load data</p>');
            $('#data-soal-campuran-esai').html('');
          }

          jml_pg = $('#data-soal-campuran-pg .item-soal').length;
          jml_esai = $('#data-soal-campuran-esai .item-soal').length;

          if (total_bobot >= 100) {
            $('#btn-tambah-campuran').prop('disabled', true);
          } else {
            $('#btn-tambah-campuran').prop('disabled', false);
          }
        }

        $('#jml_soal').text(res.jml_soal);
        $('#total_bobot').text(res.total_bobot + ' poin');
        $('#durasi').text(res.durasi + ' menit');

        $('#data-soal .select-kunci').select2({
          placeholder: "Pilih Kunci",
          allowClear: false,
          minimumResultsForSearch: Infinity,
        });
      },
      error: function() {
        $('.loading').fadeOut('fast');
        error_jaringan();
      }
    });
  }


  // Biasa
  $(document).on('click', '#btn-save', function(e) {
    e.preventDefault();
    e.preventDefault();
    $('.loading').fadeIn('fast');
    let form = $('#form-add')[0];
    let formData = new FormData(form);
    formData.append('id_ujian', id_ujian);
    formData.append('tipe_ujian', tipe_ujian);
    $.ajax({
      url: $('#form-add').attr('action'),
      type: "POST",
      dataType: "JSON",
      data: formData,
      processData: false,
      contentType: false,
      success: function(res) {
        $('.loading').fadeOut('fast');
        if (res.status) {
          Swal.fire({
            title: "BERHASIL",
            text: "Soal berhasil disimpan",
            icon: "success",
            confirmButtonText: "OK",
            confirmButtonColor: '#1a305b',
          });
          if (id_ujian) {
            get_soal(id_ujian);
          }
        } else {
          Swal.fire({
            title: "GAGAL SIMPAN",
            text: res.message ? res.message : "Soal gagal disimpan!",
            icon: "error",
            confirmButtonText: "Close",
            confirmButtonColor: '#1a305b',
          });
        }
      },
      error: function() {
        $('.loading').fadeOut('fast');
        error_jaringan();
      }
    });
  });

  $(document).on('change', '.select-kunci', function() {
    let val = $(this).val();

    let parent = $(this).closest('.item-soal');

    parent.find('.btn-pilihan')
      .removeClass('btn-pilihan-hijau')
      .addClass('btn-pilihan-abu');

    parent.find('.btn-pilihan[data-label="' + val + '"]')
      .removeClass('btn-pilihan-abu')
      .addClass('btn-pilihan-hijau');
  });

  $(document).on('click', '.btn-pilihan', function() {
    let label = $(this).data('label');
    let parent = $(this).closest('.item-soal');

    parent.find('.select-kunci').val(label).trigger('change');
  });

  $(document).on('click', '#btn-tambah', function(e) {
    e.preventDefault();
    let html;
    if (tipe_ujian == 'pg') {
      html = `<div class="content-soal mb-3 item-soal">
                <div class="header-susun-soal">
                  <div class="left-header">
                    <h3>Soal PG #<span class="no-urut">1</span></h3>
                  </div>
                  <div class="right-header">
                    <div class="isi-bobot">
                      <label>Bobot:</label>
                      <input type="number" class="form-control" name="bobot[]">
                    </div>
                    <div class="btn-group">
                      <button type="button" class="btn btn-red-table btn-hapus-soal">
                        <i class="bx bx-trash"></i>
                      </button>
                    </div>
                  </div>
                </div>
                <div class="body-susun-soal">
                  <div class="isi-soal">
                    <label>Pertanyaan</label>
                    <textarea class="form-control" name="text_soal[]"></textarea>
                  </div>
                  <div class="row">
                    <div class="col-md-12">
                      <div class="isi-jawaban">
                        <button type="button" class="btn btn-pilihan-abu btn-pilihan" data-label="A">A</button>
                        <input type="text" class="form-control" name="pilihan_a[]">
                      </div>
                      <div class="isi-jawaban">
                        <button type="button" class="btn btn-pilihan-abu btn-pilihan" data-label="B">B</button>
                        <input type="text" class="form-control" name="pilihan_b[]">
                      </div>
                    </div>
                    <div class="col-md-12">
                      <div class="isi-jawaban">
                        <button type="button" class="btn btn-pilihan-abu btn-pilihan" data-label="C">C</button>
                        <input type="text" class="form-control" name="pilihan_c[]">
                      </div>
                      <div class="isi-jawaban">
                        <button type="button" class="btn btn-pilihan-abu btn-pilihan" data-label="D">D</button>
                        <input type="text" class="form-control" name="pilihan_d[]">
                      </div>
                    </div>
                  </div>
                </div>
                <div class="footer-susun-soal">
                  <div class="isi-kunci-jawaban">
                    <label>Kunci Jawaban</label>
                    <select class="form-control select-kunci" name="kunci_jawaban[]">
                      <option value="">Pilih</option>
                     <option value="A">A</option> 
                     <option value="B">B</option> 
                     <option value="C">C</option> 
                     <option value="D">D</option>
                    </select>
                  </div>
                </div>
              </div>`;
    } else if (tipe_ujian == 'esai') {
      html = `<div class="content-soal mb-3 item-soal">
          <div class="header-susun-soal">
            <div class="left-header">
              <h3>Soal Esai #<span class="no-urut">1</span></h3>
            </div>
            <div class="right-header">
              <div class="isi-bobot">
                <label>Bobot:</label>
                <input type="text" class="form-control" name="bobot[]">
              </div>
              <div class="btn-group">
                 <button type="button" class="btn btn-red-table btn-hapus-soal">
                      <i class="bx bx-trash"></i>
                  </button>
              </div>
            </div>
          </div>
          <div class="body-susun-soal">
            <div class="isi-soal">
              <label>Pertanyaan</label>
              <textarea class="form-control" name="text_soal[]"></textarea>
            </div>
            <div class="isi-jawaban-esai">
              <label>Kunci Jawaban / Rubrik Penilaian</label>
              <textarea class="form-control" name="text_rubrik[]"></textarea>
            </div>
          </div>
        </div>
        `;
    }

    $('#data-soal').append(html);

    reNumberSoal();

    let lastSelect = $('#data-soal .select-kunci').last();

    lastSelect.select2({
      placeholder: "Pilih Kunci",
      allowClear: false,
      minimumResultsForSearch: Infinity,
    });

    jml_soal = jml_soal + 1;
    $('#jml_soal').text(jml_soal);
    hitungTotalBobot();
  });

  $(document).on('input', 'input[name="bobot[]"]', function() {
    hitungTotalBobot();
  });

  function hitungTotalBobot() {
    let total_bobot = 0;

    $('input[name="bobot[]"]').each(function() {
      let val = parseFloat($(this).val());

      if (!isNaN(val)) {
        total_bobot += val;
      }
    });

    $('#total_bobot').text(total_bobot + ' poin');

    $('#btn-tambah').prop('disabled', false);
    $('#btn-save').prop('disabled', false);

    if (total_bobot < 100) {
      $('#btn-save').prop('disabled', true);

    } else if (total_bobot == 100) {
      $('#btn-save').prop('disabled', false);
      $('#btn-tambah').prop('disabled', true);

    } else {
      $('#btn-save').prop('disabled', true);
      $('#btn-tambah').prop('disabled', true);

      Swal.fire({
        width: 300,
        icon: 'warning',
        title: 'Total Bobot Melebihi!',
        text: 'Total bobot tidak boleh lebih dari 100 poin.',
        confirmButtonText: 'OK',
        confirmButtonColor: '#1a305b',
      });
    }
  }

  $(document).on('click', '.btn-hapus-soal', function() {
    $(this).closest('.item-soal').remove();
    reNumberSoal();
    jml_soal--;
    $('#jml_soal').text(jml_soal);

    hitungTotalBobot();
  });

  function reNumberSoal() {
    $('.item-soal').each(function(i) {
      $(this).find('.no-urut').text(i + 1);
    });
  }


  // Campuran
  let tipe_soal = 'pg';

  $(document).on('click', '#btn-campuran-pg', function(e) {
    e.preventDefault();
    $(this).addClass('active');
    $('#btn-campuran-esai').removeClass('active');
    $('#soal-campuran-pg').removeClass('sembunyi');
    $('#soal-campuran-esai').addClass('sembunyi');
    tipe_soal = 'pg';
  });

  $(document).on('click', '#btn-campuran-esai', function(e) {
    e.preventDefault();
    $(this).addClass('active');
    $('#btn-campuran-pg').removeClass('active');
    $('#soal-campuran-esai').removeClass('sembunyi');
    $('#soal-campuran-pg').addClass('sembunyi');
    tipe_soal = 'esai';
  });

  $(document).on('click', '#btn-tambah-campuran', function(e) {
    e.preventDefault();
    let html;
    if (tipe_soal == 'pg') {
      jml_pg = jml_pg + 1;
      html = `<div class="content-soal mb-3 item-soal">
                <div class="header-susun-soal">
                  <div class="left-header">
                    <h3>Soal PG #<span class="no-urut">1</span></h3>
                  </div>
                  <div class="right-header">
                    <div class="isi-bobot">
                      <label>Bobot:</label>
                      <input type="number" class="form-control" name="bobot_pg[]">
                    </div>
                    <div class="btn-group">
                      <button type="button" class="btn btn-red-table btn-hapus-soal-campuran">
                        <i class="bx bx-trash"></i>
                      </button>
                    </div>
                  </div>
                </div>
                <div class="body-susun-soal">
                  <div class="isi-soal">
                    <label>Pertanyaan</label>
                    <textarea class="form-control" name="text_soal_pg[]"></textarea>
                  </div>
                  <div class="row">
                    <div class="col-md-12">
                      <div class="isi-jawaban">
                        <button type="button" class="btn btn-pilihan-abu btn-pilihan" data-label="A">A</button>
                        <input type="text" class="form-control" name="pilihan_a[]">
                      </div>
                      <div class="isi-jawaban">
                        <button type="button" class="btn btn-pilihan-abu btn-pilihan" data-label="B">B</button>
                        <input type="text" class="form-control" name="pilihan_b[]">
                      </div>
                    </div>
                    <div class="col-md-12">
                      <div class="isi-jawaban">
                        <button type="button" class="btn btn-pilihan-abu btn-pilihan" data-label="C">C</button>
                        <input type="text" class="form-control" name="pilihan_c[]">
                      </div>
                      <div class="isi-jawaban">
                        <button type="button" class="btn btn-pilihan-abu btn-pilihan" data-label="D">D</button>
                        <input type="text" class="form-control" name="pilihan_d[]">
                      </div>
                    </div>
                  </div>
                </div>
                <div class="footer-susun-soal">
                  <div class="isi-kunci-jawaban">
                    <label>Kunci Jawaban</label>
                    <select class="form-control select-kunci" name="kunci_jawaban_pg[]">
                      <option value="">Pilih</option>
                     <option value="A">A</option> 
                     <option value="B">B</option> 
                     <option value="C">C</option> 
                     <option value="D">D</option>
                    </select>
                  </div>
                </div>
              </div>`;
      $('#data-soal-campuran-pg').append(html);
    } else if (tipe_soal == 'esai') {
      jml_esai = jml_esai + 1;
      html = `<div class="content-soal mb-3 item-soal">
          <div class="header-susun-soal">
            <div class="left-header">
              <h3>Soal Esai #<span class="no-urut">1</span></h3>
            </div>
            <div class="right-header">
              <div class="isi-bobot">
                <label>Bobot:</label>
                <input type="text" class="form-control" name="bobot_esai[]">
              </div>
              <div class="btn-group">
                 <button type="button" class="btn btn-red-table btn-hapus-soal-campuran">
                    <i class="bx bx-trash"></i>
                  </button>
              </div>
            </div>
          </div>
          <div class="body-susun-soal">
            <div class="isi-soal">
              <label>Pertanyaan</label>
              <textarea class="form-control" name="text_soal_esai[]"></textarea>
            </div>
            <div class="isi-jawaban-esai">
              <label>Kunci Jawaban / Rubrik Penilaian</label>
              <textarea class="form-control" name="text_rubrik_esai[]"></textarea>
            </div>
          </div>
        </div>
        `;
      $('#data-soal-campuran-esai').append(html);
    }

    let lastSelect = $('#data-soal-campuran-pg .select-kunci').last();
    lastSelect.select2({
      placeholder: "Pilih Kunci",
      allowClear: false,
      minimumResultsForSearch: Infinity,
    });

    reNumberSoalCampuran();

    jml_soal = jml_soal + 1;
    $('#jml_soal').text(jml_soal);
    hitungTotalBobotCampuran();
  });

  $(document).on('input', 'input[name="bobot_pg[]"], input[name="bobot_esai[]"]', function() {
    hitungTotalBobotCampuran();
  });

  function hitungTotalBobotCampuran() {
    let total_pg = 0;
    let total_esai = 0;
    total_bobot = 0;

    $('input[name="bobot_pg[]"]').each(function() {
      let val = parseFloat($(this).val());
      if (!isNaN(val)) {
        total_pg += val;
      }
    });

    $('input[name="bobot_esai[]"]').each(function() {
      let val = parseFloat($(this).val());
      if (!isNaN(val)) {
        total_esai += val;
      }
    });

    total_bobot = total_pg + total_esai;
    $('#total_bobot').text(total_bobot + ' poin');

    if (total_bobot >= 100) {
      $('#btn-tambah-campuran').prop('disabled', true);
      if (total_bobot > 100) {
        Swal.fire({
          width: 300,
          icon: 'warning',
          title: 'Total Bobot Melebihi!',
          text: 'Total bobot tidak boleh lebih dari 100 poin.',
          confirmButtonText: 'OK',
          confirmButtonColor: '#1a305b',
        });
        $('#btn-save').prop('disabled', true);
      } else {
        $('#btn-save').prop('disabled', false);
      }
    } else {
      $('#btn-tambah-campuran').prop('disabled', false);
    }
  }

  $(document).on('click', '.btn-hapus-soal-campuran', function() {
    $(this).closest('.item-soal').remove();
    reNumberSoalCampuran();
    jml_soal--;
    $('#jml_soal').text(jml_soal);

    hitungTotalBobotCampuran();
  });

  function reNumberSoalCampuran() {
    if (tipe_soal == 'pg') {
      $('#data-soal-campuran-pg .item-soal').each(function(i) {
        $(this).find('.no-urut').text(i + 1);
      });
    } else if (tipe_soal == 'esai') {
      $('#data-soal-campuran-esai .item-soal').each(function(i) {
        $(this).find('.no-urut').text(i + 1);
      });
    }
  }
</script>
<?= $this->endsection(); ?>