<?= $this->extend('template_ujian_mobile'); ?>
<?= $this->section('content'); ?>
<div class="content-nilai">
  <?php if ($tampilkan_nilai == 0) : ?>
    <div class="content-tengah" id="tidak_nilai">
      <div class="icon-content-tengah">
        <i class='bx bx-check-circle'></i>
      </div>
      <h1>Ujian Selesai!</h1>
      <p id="text-awal">
        Jawaban Anda telah berhasil disimpan.
      </p>
      <button type="button" class="btn-nilai kuning redirect">Selesai</button>
    </div>
  <?php else : ?>
    <div class="content-tengah" id="dengan_nilai">
      <div class="icon-content-tengah">
        <i class='bx bx-check-circle'></i>
      </div>
      <h1>Ujian Selesai!</h1>
      <p id="text-awal">
        Jawaban Anda telah berhasil disimpan. Klik tombol di bawah untuk melihat hasil nilai Anda.
      </p>
      <p id="text-akhir" style="display: none;">
        Berikut nilai Anda.
      </p>
      <div class="preview-nilai" style="display: none;">
        <h1><?= $nilai ?? 0; ?></h1>
        <p>dari 100</p>
      </div>
      <button type="button" class="btn-nilai kuning">Lihat Nilai</button>
    </div>
  <?php endif; ?>
</div>
<?= $this->endsection(); ?>

<?= $this->section('js'); ?>
<script>
  $('.btn-nilai').click(function(e) {
    e.preventDefault();

    let btn = $(this);

    if (btn.hasClass('redirect')) {
      window.location.href = "<?= base_url('siswa'); ?>";
      return;
    }

    $(".loading").fadeIn(150);

    setTimeout(() => {
      $('#text-awal').hide();
      $('#text-akhir').fadeIn(200);
      $('.preview-nilai').fadeIn(300);

      btn
        .removeClass('kuning')
        .addClass('biru redirect')
        .text('Selesai');

      $(".loading").fadeOut(200);
    }, 800);
  });
</script>
<?= $this->endsection(); ?>