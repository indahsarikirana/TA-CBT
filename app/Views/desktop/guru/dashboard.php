<?= $this->extend('template'); ?>
<?= $this->section('content'); ?>
<div class="row content-row">
  <div class="col-md-12">
    <div class="content-header">
      <div class="title-content">
        <h1>Dashboard Guru</h1>
        <p>Selamat Datang, <?= explode(' ', session()->get('nama'))[0] ?></p>
      </div>
    </div>
    <div class="content-home-card">
      <div class="row">
        <div class="col-md-3">
          <div class="home-card">
            <div class="desc-home-card">
              <h3>Ujian Tersedia</h3>
              <h4><?= $ujianTersedia ?></h4>
            </div>
            <div class="icon-home-card hijau">
              <i class='bx bx-info-circle'></i>
            </div>
          </div>
        </div>
        <div class="col-md-3">
          <div class="home-card">
            <div class="desc-home-card">
              <h3>Draft</h3>
              <h4><?= $ujianDraft ?></h4>
            </div>
            <div class="icon-home-card kuning">
              <i class='bx bx-calendar-alt'></i>
            </div>
          </div>
        </div>
        <div class="col-md-3">
          <div class="home-card">
            <div class="desc-home-card">
              <h3>Selesai</h3>
              <h4><?= $ujianSelesai ?></h4>
            </div>
            <div class="icon-home-card biru">
              <i class='bx bx-check-circle'></i>
            </div>
          </div>
        </div>
        <div class="col-md-3">
          <div class="home-card">
            <div class="desc-home-card">
              <h3>Kelas Diampu</h3>
              <h4><?= $kelasDiampu ?></h4>
            </div>
            <div class="icon-home-card hijau">
              <i class='bx bxs-user-account'></i>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="content-home-card">
      <div class="row">
        <div class="col-md-6">
          <div class="info-guru">
            <div class="header-info-guru">
              <h3>Daftar Ujian</h3>
              <p>Ujian Yang Anda Buat</p>
            </div>
            <div class="row">
              <div class="col-md-12">
                <?php if (!empty($daftarUjian)): ?>
                  <?php foreach ($daftarUjian as $ujian): ?>
                    <div class="card-info-guru">
                      <div class="desc-card-info-guru">
                        <h2><?= $ujian->judul ?></h2>
                        <div class="info-ujian">
                          <span><?= $ujian->nama_mapel ?> > <?= $ujian->nama_kelas ?></span>
                        </div>
                      </div>
                      <?php
                      $badgeColor = 'kuning'; // default draft
                      if ($ujian->status == 'aktif') $badgeColor = 'hijau';
                      if ($ujian->status == 'selesai') $badgeColor = 'biru';
                      ?>
                      <span class="badge-status-info-guru <?= $badgeColor ?>"><?= ucfirst($ujian->status) ?></span>
                    </div>
                  <?php endforeach; ?>
                <?php else: ?>
                  <div class="card-info-guru text-center">
                    <p class="m-0 text-muted">Belum ada ujian yang dibuat.</p>
                  </div>
                <?php endif; ?>
              </div>
            </div>
          </div>
        </div>
        <div class="col-md-6">
          <div class="info-guru">
            <div class="header-info-guru">
              <h3>Kelas & Mata Pelajaran</h3>
              <p>Kelas Yang Anda Ampu</p>
            </div>
            <div class="row">
              <div class="col-md-12">
                <?php if (!empty($kelasMapel)): ?>
                  <?php foreach ($kelasMapel as $km): ?>
                    <div class="card-info-guru v2">
                      <div class="icon-card-info-guru">
                        <i class='bx bx-book-open'></i>
                      </div>
                      <div class="desc-card-info-guru">
                        <h2><?= $km->nama_mapel ?></h2>
                        <div class="info-ujian">
                          <span>Kelas <?= $km->nama_kelas ?></span>
                        </div>
                      </div>
                    </div>
                  <?php endforeach; ?>
                <?php else: ?>
                  <div class="card-info-guru v2 text-center">
                    <p class="m-0 text-muted">Belum ada kelas yang diampu.</p>
                  </div>
                <?php endif; ?>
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
</script>
<?= $this->endsection(); ?>