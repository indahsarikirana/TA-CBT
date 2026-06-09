<?= $this->extend('template_ujian'); ?>
<?= $this->section('content'); ?>
<div class="content">
  <div class="header-content">
    <span class="kategori-ujian" id="kategori-ujian"></span>
    <span class="poin-ujian" id="poin-ujian"></span>
  </div>
  <div class="body-content">
    <div class="row g-4">
      <div class="col-md-9">
        <?php foreach ($soal as $index => $s):
          $user_ans = $jawaban_user[$s['id_soal']] ?? null;
          $id_jawaban = $user_ans['id_jawaban'] ?? '';
        ?>
          <div class="soal-item" data-index="<?= $index ?>" data-bobot="<?= $s['bobot'] ?>" data-tipe="<?= $s['tipe_soal']  ?>" style="<?= $index == 0 ? '' : 'display:none;' ?>" data-id-soal="<?= $s['id_soal'] ?>">

            <?php if ($s['tipe_soal'] == 'pg'): ?>
              <div class="content-soal-pg">
                <div class="header-content-soal">
                  <span><?= $index + 1 ?></span>
                  <h4>Soal <?= $index + 1 ?> dari <?= count($soal) ?></h4>
                </div>

                <div class="body-content-soal">
                  <div class="space-soal">
                    <?= $s['pertanyaan'] ?>
                  </div>

                  <div class="space-jawaban row g-3">
                    <?php if (isset($pilihan[$s['id_soal']])): ?>
                      <?php foreach ($pilihan[$s['id_soal']] as $p): ?>
                        <div class="col-md-12">
                          <label class="jawaban-item <?= (isset($user_ans['id_pilihan']) && $user_ans['id_pilihan'] == $p['id_pilihan_jawaban']) ? 'terpilih' : '' ?>">
                            <input type="radio"
                              class="pilih-jawaban-pg"
                              name="jawaban_<?= $s['id_soal'] ?>"
                              value="<?= enc($p['id_pilihan_jawaban']) ?>"
                              data-id-jawaban="<?= enc($id_jawaban) ?>"
                              <?= (isset($user_ans['id_pilihan']) && $user_ans['id_pilihan'] == $p['id_pilihan_jawaban']) ? 'checked' : '' ?>>

                            <span><b><?= $p['label'] ?>.</b> <?= $p['isi_jawaban'] ?></span>
                          </label>
                        </div>
                      <?php endforeach; ?>
                    <?php endif; ?>
                  </div>
                </div>
              </div>
            <?php endif; ?>

            <?php if ($s['tipe_soal'] == 'esai'): ?>
              <div class="content-soal-esai">
                <div class="space-soal">
                  <div class="header-space-soal">
                    <span><?= $index + 1 ?></span>
                    <h4>Soal <?= $index + 1 ?> dari <?= count($soal) ?></h4>
                  </div>
                  <div class="body-space-soal">
                    <?= $s['pertanyaan'] ?>
                  </div>
                </div>
                <div class="space-jawaban">
                  <label>Jawaban Anda:</label>
                  <textarea class="form-control jawaban-esai"
                    name="esai_<?= $s['id_soal'] ?>"
                    data-id-soal="<?= enc($s['id_soal']) ?>"
                    data-id-jawaban="<?= enc($id_jawaban) ?>"
                    placeholder="Ketik jawaban Anda di sini..."><?= $user_ans['jawaban_teks'] ?? '' ?></textarea>
                </div>
              </div>
            <?php endif; ?>

          </div>
        <?php endforeach; ?>
        <div class="content-soal-button">
          <button type="button" class="btn-content-biru" id="btn-prev">
            <i class="fas fa-arrow-left"></i> Sebelumnya
          </button>

          <button type="button" class="btn-content-biru" id="btn-next">
            Berikutnya <i class="fas fa-arrow-right"></i>
          </button>
        </div>
      </div>
      <div class="col-md-3">
        <div class="content-info">
          <div class="header-content-info">
            <h3>Navigasi Soal</h3>
          </div>
          <div class="body-content-info">
            <div class="nav-soal">
              <?php foreach ($soal as $index => $s):
                $no = $index + 1;

                $class_status = "";
                if ($index === 0) {
                  $class_status .= " aktif";
                }

                if (isset($jawaban_user[$s['id_soal']])) {
                  $ans = $jawaban_user[$s['id_soal']];
                  if (!empty($ans['id_pilihan']) || !empty($ans['jawaban_teks'])) {
                    $class_status .= " dijawab";
                  }
                }
              ?>
                <button class="item-soal <?= $class_status ?>"
                  data-target="<?= $no ?>"
                  id="nav-<?= $no ?>">
                  <?= $no ?>
                </button>
              <?php endforeach; ?>
            </div>
          </div>
          <div class="footer-content-info">
            <div class="legend-soal">
              <div class="legend-item">
                <span class="box aktif"></span>
                <small>Soal Aktif</small>
              </div>
              <div class="legend-item">
                <span class="box dijawab"></span>
                <small>Sudah Dijawab</small>
              </div>
              <div class="legend-item">
                <span class="box belum"></span>
                <small>Belum Dijawab</small>
              </div>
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
  let waktuSelesai = new Date("<?= $waktu_selesai ?>").getTime();

  let x = setInterval(function() {
    let now = new Date().getTime();
    let distance = waktuSelesai - now;

    if (distance < 0) {
      clearInterval(x);
      $('#timer').text("Waktu Habis");
      submit();
      return;
    }

    let jam = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
    let menit = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
    let detik = Math.floor((distance % (1000 * 60)) / 1000);

    $('#timer').text(
      `${jam.toString().padStart(2,'0')}:${menit.toString().padStart(2,'0')}:${detik.toString().padStart(2,'0')}`
    );
  }, 1000);


  let currentIndex = 0;
  const totalSoal = <?= count($soal) ?>;

  function updateNavigasi() {
    $(".loading").fadeIn("fast", function() {
      $('.soal-item').hide();

      if (currentIndex === 0) {
        $('#btn-prev').prop('disabled', true).css('opacity', '0.5');
      } else {
        $('#btn-prev').prop('disabled', false).css('opacity', '1');
      }

      if (currentIndex === totalSoal - 1) {
        $('#btn-next').html('Selesai <i class="fas fa-check-double"></i>').addClass('btn-success');
      } else {
        $('#btn-next').html('Berikutnya <i class="fas fa-arrow-right"></i>').removeClass('btn-success');
      }

      $('.item-soal').removeClass('aktif');
      $('.item-soal[data-target="' + (currentIndex + 1) + '"]').addClass('aktif');

      $('.soal-item[data-index="' + currentIndex + '"]').show();

      updateHeader(currentIndex);

      setTimeout(function() {
        $(".loading").fadeOut("fast");
      }, 300);
    });
  }

  $('#btn-next').click(function() {
    if (currentIndex < totalSoal - 1) {
      currentIndex++;
      updateNavigasi();
    } else {
      konfirmasiSelesai();
    }
  });

  $('#btn-prev').click(function() {
    if (currentIndex > 0) {
      currentIndex--;
      updateNavigasi();
    }
  });

  $('.item-soal').click(function() {
    currentIndex = parseInt($(this).data('target')) - 1;
    updateNavigasi();
  });

  function konfirmasiSelesai() {
    let tabelStatus = `
        <div style="max-height: 250px; overflow-y: auto;">
          <table class="table table-sm table-bordered mt-3" style="font-size: 14px;">
            <thead class="bg-light">
              <tr>
                <th width="30%">No. Soal</th>
                <th>Status</th>
              </tr>
            </thead>
            <tbody>`;

    $('.item-soal').each(function(i) {
      let no = i + 1;
      let isDijawab = $(this).hasClass('dijawab');
      let statusText = isDijawab ?
        '<span class="text-success fw-bold"><i class="fas fa-check-circle"></i> Sudah</span>' :
        '<span class="text-danger fw-bold"><i class="fas fa-times-circle"></i> Belum</span>';

      tabelStatus += `
          <tr>
            <td>Soal ${no}</td>
            <td>${statusText}</td>
          </tr>`;
    });

    tabelStatus += `</tbody></table></div>`;

    Swal.fire({
      title: 'Selesai Ujian?',
      html: `<p>Periksa kembali status pengerjaan Anda:</p>` + tabelStatus,
      icon: 'question',
      width: '500px',
      showCancelButton: true,
      confirmButtonText: 'Ya, Selesai',
      cancelButtonText: 'Cek Kembali',
      confirmButtonColor: '#1a305b',
      cancelButtonColor: '#6c757d'
    }).then((result) => {
      if (result.isConfirmed) {
        submit();
      }
    });
  }

  updateNavigasi();


  function submit() {
    $(".loading").fadeIn("fast");
    $.ajax({
      url: "<?= base_url('siswa/ujian/submit-ujian'); ?>",
      type: "POST",
      data: {
        id_ujian: '<?= enc($ujian['id_ujian']) ?>',
        tipe_ujian: '<?= $tipe_ujian ?>',
      },
      dataType: "JSON",
      success: function(res) {
        $(".loading").fadeOut("fast");
        if (res.status) {
          window.location.href = res.url;
        } else {
          Swal.fire('Gagal', 'Terjadi kesalahan saat mengakhiri ujian.', 'error');
        }
      },
      error: function() {
        $(".loading").fadeOut("fast");
        Swal.fire('Error', 'Koneksi terputus, coba lagi.', 'error');
      }
    });
  }

  function updateHeader(index) {
    let soal = $('.soal-item[data-index="' + index + '"]');

    let bobot = soal.data('bobot');
    let tipe = soal.data('tipe');

    let kategori = '';
    if (tipe === 'pg') kategori = 'Pilihan Ganda';
    else if (tipe === 'esai') kategori = 'Esai';
    else if (tipe === 'campuran') kategori = 'Campuran';

    $('#kategori-ujian').text(kategori);
    $('#poin-ujian').text(bobot + ' Poin');
  }

  updateHeader(currentIndex);

  $(document).on("change", ".pilih-jawaban-pg", function() {
    const id_jawaban = $(this).data("id-jawaban");
    const id_pilihan = $(this).val();
    const id_soal = $(this).closest(".soal-item").data("id-soal");

    const targetNav = $('#nav-' + (currentIndex + 1));

    $.ajax({
      url: "<?= base_url('siswa/ujian/simpan-jawaban-pg'); ?>",
      type: "POST",
      data: {
        id_jawaban: id_jawaban,
        id_pilihan: id_pilihan
      },
      dataType: "JSON",
      success: function(res) {
        if (res.status) {
          targetNav.addClass('dijawab');
          console.log("Jawaban tersimpan otomatis");
        }
      },
      error: function() {
        error_jaringan();
      }
    });
  });

  let esaiTimer;

  $(document).on("input", ".jawaban-esai", function() {
    const id_jawaban = $(this).data("id-jawaban");
    const jawaban_teks = $(this).val();

    const targetNav = $('#nav-' + (currentIndex + 1));

    clearTimeout(esaiTimer);

    esaiTimer = setTimeout(function() {
      $.ajax({
        url: "<?= base_url('siswa/ujian/simpan-jawaban-esai'); ?>",
        type: "POST",
        data: {
          id_jawaban: id_jawaban,
          jawaban: jawaban_teks
        },
        dataType: "JSON",
        success: function(res) {
          if (res.status) {
            if (jawaban_teks.trim() !== "") {
              targetNav.addClass('dijawab');
            } else {
              targetNav.removeClass('dijawab');
            }
            console.log("Esai tersimpan otomatis");
          }
        },
        error: function() {
          console.error("Gagal menyimpan esai");
        }
      });
    }, 500);
  });
</script>
<?= $this->endsection(); ?>