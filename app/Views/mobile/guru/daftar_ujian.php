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
            Tambah Ujian</button>
        </div>
      </div>
    </div>
    <div class="content-ujian" id="data">
      <div class="box-data">
        <div class="row g-3" id="list-ujian">
        </div>
      </div>
    </div>
    <div class="sembunyi" id="input">
      <form id="form-add" method="post" role="form" class="was-validated" action="#">
        <div class="content-data mb-3">
          <div class="box-input">
            <div class="row">
              <div class="judul-input">
                <h3 id="judul-form">Informasi Ujian</h3>
              </div>
              <div class="col-12">
                <div class="form-group mb-2">
                  <label class="col-form-label">Nama Ujian</label>
                  <input type="text" class="form-control" name="judul" id="judul" required>
                  <div class="valid-feedback"><i>*valid</i> </div>
                  <div class="invalid-feedback"><i>*required</i> </div>
                </div>
              </div>
              <div class="col-12">
                <div class="form-group mb-2">
                  <label class="col-form-label">Jenis Ujian</label>
                  <select class="form-control boot-select" name="tahap_ujian" id="tahap_ujian" required>
                    <option value="" selected></option>
                    <option value="uh">UH</option>
                    <option value="uts">UTS</option>
                    <option value="uas">UAS</option>
                    <option value="tryout">Tryout</option>
                  </select>
                  <div class="valid-feedback"><i>*valid</i> </div>
                  <div class="invalid-feedback"><i>*required</i> </div>
                </div>
              </div>
              <div class="col-12">
                <div class="form-group mb-2">
                  <label class="col-form-label">Jenis Soal</label>
                  <select class="form-control boot-select" name="tipe_ujian" id="tipe_ujian" required>
                    <option value="" selected></option>
                    <option value="pg">Pilihan Ganda</option>
                    <option value="esai">Esai</option>
                    <option value="campuran">Campuran</option>
                  </select>
                  <div class="valid-feedback"><i>*valid</i> </div>
                  <div class="invalid-feedback"><i>*required</i> </div>
                </div>
              </div>
              <div class="col-12">
                <div class="mb-2" id="wrapper-mapel">
                  <div class="form-group" id="pilihan_awal">
                    <label class="col-form-label">Kelas dan Mapel</label>
                    <div class="input-group-custom">
                      <select class="form-control boot-select" name="id_guru_mapel[]" required>
                        <option value="" selected></option>
                      </select>
                      <button type="button" class="btn-circle dark" id="add-row-mapel">
                        <i class="bx bx-plus"></i>
                      </button>
                    </div>
                    <div class="invalid-feedback-custom"><i>*required</i></div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="content-data mb-3">
          <div class="box-input">
            <div class="row">
              <div class="judul-input">
                <h3 id="judul-form">Jadwal Ujian</h3>
              </div>
              <div class="col-12">
                <div class="form-group mb-2">
                  <label class="col-form-label">Tanggal Ujian</label>
                  <input type="date" class="form-control" name="tanggal_ujian" id="tanggal_ujian" required>
                  <div class="valid-feedback"><i>*valid</i> </div>
                  <div class="invalid-feedback"><i>*required</i> </div>
                </div>
              </div>
              <div class="col-12">
                <div class="form-group mb-2">
                  <label class="col-form-label">Jam Mulai</label>
                  <input type="time" class="form-control" name="jam_mulai" id="jam_mulai" required>
                  <div class="valid-feedback"><i>*valid</i></div>
                  <div class="invalid-feedback"><i>*required</i></div>
                </div>
              </div>
              <div class="col-12">
                <div class="form-group mb-2">
                  <label class="col-form-label">Jam Selesai</label>
                  <input type="time" class="form-control" name="jam_selesai" id="jam_selesai" required>
                  <div class="valid-feedback"><i>*valid</i></div>
                  <div class="invalid-feedback"><i>*required</i></div>
                </div>
              </div>
              <div class="col-12">
                <div class="form-group mb-2">
                  <label class="col-form-label">Durasi</label>
                  <input type="text" class="form-control" name="durasi" id="durasi" required readonly>
                  <div class="valid-feedback"><i>*valid</i> </div>
                  <div class="invalid-feedback"><i>*required</i> </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="content-data mb-2">
          <div class="box-input">
            <div class="row">
              <div class="judul-input">
                <h3 id="judul-form">Pengaturan Ujian</h3>
              </div>
            </div>
            <div class="row g-3">
              <div class="col-md-12">
                <div class="pengaturan-ujian-atas">
                  <div class="kiri">
                    <h6>Gunakan Token Ujian</h6>
                    <small>Siswa wajib memasukkan token sebelum memulai ujian.</small>
                  </div>
                  <div class="kanan">
                    <label class="switch">
                      <input type="checkbox" id="toggleToken">
                      <span class="slider"></span>
                    </label>
                  </div>
                </div>
              </div>
              <div class="col-md-12 sembunyi" id="pengaturan-token">
                <div class="pengaturan-ujian-bawah">
                  <div class="token-box">
                    <div class="token-header"> <i class="bx bx-key"></i> <span>Token Ujian</span> </div>
                    <div class="token-body">
                      <input type="text" id="tokenInput" readonly>
                      <button type="button" class="btn-generate" onclick="generateToken()"> <i class="bx bx-refresh"></i></button>
                      <button type="button" class="btn-copy" onclick="copyToken()"> <i class="bx bx-copy"></i></button>
                    </div>
                    <small>Kombinasi huruf kapital dan angka, panjang 6–8 karakter.</small>
                  </div>
                </div>
              </div>

              <div class="col-md-12">
                <div class="pengaturan-ujian-atas">
                  <div class="kiri">
                    <h6>Tampilkan Nilai Setelah Ujian</h6>
                    <small>Nilai akan langsung ditampilkan kepada siswa setelah ujian selesai.</small>
                  </div>
                  <div class="kanan">
                    <label class="switch">
                      <input type="checkbox" id="toggleNilai">
                      <span class="slider"></span>
                    </label>
                  </div>
                </div>
              </div>

              <div class="col-md-12">
                <div class="pengaturan-ujian-atas">
                  <div class="kiri">
                    <h6>Acak Urutan Soal</h6>
                    <small>Setiap siswa akan mendapatkan urutan soal yang berbeda.</small>
                  </div>
                  <div class="kanan">
                    <label class="switch">
                      <input type="checkbox" id="toggleAcakSoal">
                      <span class="slider"></span>
                    </label>
                  </div>
                </div>
              </div>

              <div class="col-md-12">
                <div class="pengaturan-ujian-atas">
                  <div class="kiri">
                    <h6>Acak Urutan Jawaban</h6>
                    <small>Pilihan jawaban pada setiap soal akan ditampilkan secara acak.</small>
                  </div>
                  <div class="kanan">
                    <label class="switch">
                      <input type="checkbox" id="toggleAcakJawaban">
                      <span class="slider"></span>
                    </label>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </form>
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
  var ind_pilihan = 0;
  var is_token = 0;
  var is_nilai = 0;
  var tokenku = null;
  var is_acak_soal = 0;
  var is_acak_jawaban = 0;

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
    $('#judul').focus();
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
    $('#btn-add').html('<i class="bx bx-plus-circle"></i> Tambah Ujian').removeClass("btn-danger").addClass(
      "btn-primary");
  }

  function reset_form() {
    ubah = 0;
    $('#form-add')[0].reset();
    $('.boot-select').val(null).trigger('change');
    $('#btn-save').html('<i class="bx bxs-save"></i> Simpan Data');
    $('#form-add').attr('action', "<?= base_url(); ?>guru/daftar-ujian/save");
    $('#wrapper-mapel .form-group').not('#pilihan_awal').remove();
    $('#pilihan_awal').removeClass('mb-2');
    $('#pengaturan-token').addClass('sembunyi');
    ind_pilihan = 0;
    is_token = 0;
    is_nilai = 0;
    tokenku = null;
    is_acak_soal = 0;
    is_acak_jawaban = 0;
  }

  $(document).ready(function() {
    list_data();
  });

  function list_data() {
    $.ajax({
      url: "<?= base_url(); ?>guru/daftar-ujian/list-data",
      type: "POST",
      dataType: "JSON",
      success: function(data) {
        let html = '';

        data.forEach(function(v) {
          html += `
        <div class="col-md-12">
          <div class="card-ujian">
            <div class="card-ujian-header">
              <div class="title-card-ujian-header">
                <h3>${v.judul}</h3>
                <p>${v.nama_mapel}</p>
              </div>
              <span class="badge-status-ujian ${v.color_badge}">
                ${v.status}
              </span>
            </div>

            <div class="card-ujian-body">
              <div class="body-kategori">
              <span class="badge-kategori-ujian hijau">${v.tipe_ujian}</span>
                <span class="badge-kategori-ujian abu">${v.tahap_ujian}</span>
              </div>

              <div class="body-waktu">
                <h4><i class='bx bx-time-five'></i>${v.durasi} menit</h4>
                <h4><i class='bx bx-book-open'></i>${v.jumlah_soal} soal</h4>
              </div>

              <div class="body-hari">
                <i class='bx bx-calendar'></i>
                <h4>${v.tanggal_ujian}</h4>
              </div>

              <div class="body-button">
                <div class="btn-group w-100">             
                  ${v.html_btn}
                </div>
              </div>
            </div>
          </div>
        </div>
        `;
        });

        $('#list-ujian').html(html);

      },
      error: function() {
        error_jaringan();
      }
    });
  }

  function initSelect2(el) {
    el.select2({
      placeholder: "",
      allowClear: false,
      ajax: {
        url: "<?= base_url(); ?>guru/daftar-ujian/get-kelas-mapel",
        type: "POST",
        dataType: "json",
        delay: 250,
        data: function(params) {
          let selected = [];
          $('select[name="id_guru_mapel[]"]').each(function() {
            let val = $(this).val();
            if (val) selected.push(val);
          });

          return {
            search: params.term,
            selected: selected
          };
        },
        processResults: function(data) {
          return {
            results: data
          };
        },
        cache: true,
      },
      minimumInputLength: 0
    });
  }

  $(document).ready(function() {
    initSelect2($('select[name="id_guru_mapel[]"]'));
  });

  $(document).on('change', 'select[name="id_guru_mapel[]"]', function() {
    let select = $(this);
    let formGroup = select.closest('.form-group');
    let invalid = formGroup.find('.invalid-feedback-custom');

    if (!select.val()) {
      select.addClass('is-invalid');
      invalid.removeClass('hidden');
    } else {
      select.removeClass('is-invalid');
      invalid.addClass('hidden');
    }
  });

  $(document).on('click', '#add-row-mapel', function() {
    ind_pilihan++;

    if (ind_pilihan == 1) {
      $('#pilihan_awal').addClass('mb-2');
    }

    let html = `
      <div class="form-group mb-2">
        <div class="input-group-custom">
          <select class="form-control boot-select" name="id_guru_mapel[]" required>
            <option value="" selected disabled>Pilih</option>
          </select>

          <button type="button" class="btn-circle danger remove-row-mapel">
            <i class="bx bx-x"></i>
          </button>
        </div>

        <div class="invalid-feedback-custom">
          <i>*required</i>
        </div>
      </div>`;

    $('#wrapper-mapel').append(html);

    let newSelect = $('#wrapper-mapel .form-group:last select');
    initSelect2(newSelect);
  });

  $(document).on('click', '.remove-row-mapel', function() {
    $(this).closest('.form-group').remove();

    ind_pilihan--;

    if (ind_pilihan == 0) {
      $('#pilihan_awal').removeClass('mb-2');
    }
  });

  $('#jam_mulai, #jam_selesai').on('change', function() {
    let mulai = $('#jam_mulai').val();
    let selesai = $('#jam_selesai').val();

    if (mulai && selesai) {
      let m1 = new Date('1970-01-01T' + mulai);
      let m2 = new Date('1970-01-01T' + selesai);

      let selisih = (m2 - m1) / 60000;

      if (selisih > 0) {
        $('#durasi').val(selisih + ' menit');
      }
    }
  });

  $(document).ready(function() {
    $('#toggleToken').on('change', function() {
      let status = $(this).is(':checked') ? 1 : 0;

      if (status === 1) {
        is_token = 1;
        $('#pengaturan-token').removeClass('sembunyi');
        generateToken();
      } else {
        is_token = 0;
        $('#pengaturan-token').addClass('sembunyi');
      }
    });

    $('#toggleNilai').on('change', function() {
      let status = $(this).is(':checked') ? 1 : 0;

      if (status === 1) {
        is_nilai = 1;
      } else {
        is_nilai = 0;
      }
    });

    $('#toggleAcakSoal').on('change', function() {
      let status = $(this).is(':checked') ? 1 : 0;

      if (status === 1) {
        is_acak_soal = 1;
      } else {
        is_acak_soal = 0;
      }
    });

    $('#toggleAcakJawaban').on('change', function() {
      let status = $(this).is(':checked') ? 1 : 0;

      if (status === 1) {
        is_acak_jawaban = 1;
      } else {
        is_acak_jawaban = 0;
      }
    });
  });

  function generateToken() {
    const chars = "ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789";
    let token = "";
    const length = Math.floor(Math.random() * 3) + 6;

    for (let i = 0; i < length; i++) {
      token += chars.charAt(Math.floor(Math.random() * chars.length));
    }

    tokenku = token;
    document.getElementById("tokenInput").value = token;
  }

  function copyToken() {
    const input = document.getElementById("tokenInput");
    input.select();
    input.setSelectionRange(0, 99999);
    document.execCommand("copy");
  }

  $(document).on('click', '#btn-save', function(e) {
    e.preventDefault();
    $('#form-add').submit();
  });

  $(function() {
    $('#form-add').submit(function(evt) {
      let valid = true;

      let form = this;
      if (!form.checkValidity()) {
        form.reportValidity();
        return false;
      }

      $('select[name="id_guru_mapel[]"]').each(function() {
        let select = $(this);
        let formGroup = select.closest('.form-group');
        let invalid = formGroup.find('.invalid-feedback-custom');

        if (!select.val()) {
          select.addClass('is-invalid');
          invalid.removeClass('hidden');
          valid = false;
        }
      });

      if (!valid) {
        e.preventDefault();
      }

      evt.preventDefault();
      $('.loading').fadeIn('fast');
      var url = $(this).attr('action');
      var formData = new FormData(form);

      formData.append('is_token', is_token);
      formData.append('token', tokenku);
      formData.append('is_nilai', is_nilai);
      formData.append('is_acak_soal', is_acak_soal);
      formData.append('is_acak_jawaban', is_acak_jawaban);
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
            list_data();
          } else {
            Swal.fire({
              title: "GAGAL SIMPAN",
              text: data.message ? data.message : "Ujian Gagal Disimpan!",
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

  function edit(id) {
    $('.loading').fadeIn('fast');
    $.ajax({
      url: "<?= base_url(); ?>guru/daftar-ujian/edit",
      type: "POST",
      data: {
        q: id
      },
      dataType: "JSON",
      success: function(res) {
        $('.loading').fadeOut('fast');
        if (res.status) {
          let d = res.data;
          add();
          ubah = 1;

          $('#form-add').attr('action', "<?= base_url(); ?>guru/daftar-ujian/update?q=" + id);
          $('#btn-save').html('<i class="bx bxs-save"></i> Update Data');

          $('#id_ujian').val(d.id_ujian);
          $('#judul').val(d.judul);
          $('#tanggal_ujian').val(d.tanggal_ujian);
          $('#jam_mulai').val(d.jam_mulai);
          $('#jam_selesai').val(d.jam_selesai);
          $('#durasi').val(d.durasi + ' menit');

          $('#tipe_ujian').val(d.tipe_ujian).trigger('change');
          $('#tahap_ujian').val(d.tahap_ujian).trigger('change');

          $('#wrapper-mapel .form-group').not('#pilihan_awal').remove();
          ind_pilihan = 0;
          if (d.kelas_ujian && d.kelas_ujian.length > 0) {
            d.kelas_ujian.forEach(function(v, i) {
              if (i > 0) {
                $('#add-row-mapel').trigger('click');
              }
              let select = $('#wrapper-mapel .form-group:last select');
              let option = new Option(v.text, v.id, true, true);
              select.append(option).trigger('change');
            });
          }

          if (d.token) {
            is_token = 1;
            tokenku = d.token;

            $('#toggleToken').prop('checked', true);
            $('#pengaturan-token').removeClass('sembunyi');
            $('#tokenInput').val(d.token);
          } else {
            is_token = 0;
            tokenku = null;

            $('#toggleToken').prop('checked', false);
            $('#pengaturan-token').addClass('sembunyi');
            $('#tokenInput').val('');
          }

          is_nilai = d.tampilkan_nilai == 1 ? 1 : 0;
          is_acak_soal = d.acak_soal == 1 ? 1 : 0;
          is_acak_jawaban = d.acak_jawaban == 1 ? 1 : 0;

          $('#toggleNilai').prop('checked', is_nilai);
          $('#toggleAcakSoal').prop('checked', is_acak_soal);
          $('#toggleAcakJawaban').prop('checked', is_acak_jawaban);

        } else {
          alert('Data tidak ditemukan');
        }
      },
      error: function() {
        $('.loading').fadeOut('fast');
        error_jaringan();
      }
    });
  }

  function ubah_status(x, y) {
    $('.loading').fadeIn('fast');
    $.ajax({
      type: "POST",
      url: "<?= base_url(); ?>guru/daftar-ujian/update-status",
      data: {
        q: x,
        r: y
      },
      dataType: "JSON",
      success: function(response) {
        $('.loading').fadeOut('fast');
        list_data();
      },
      error: function(jqXHR, textStatus, errorThrown) {
        $('.loading').fadeOut('fast');
        error_jaringan();
      }
    });
  }
</script>
<?= $this->endsection(); ?>