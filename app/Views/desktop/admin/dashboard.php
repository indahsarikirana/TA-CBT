<?= $this->extend('template'); ?>
<?= $this->section('content'); ?>
<div class="row content-row">
  <div class="col-md-12">
    <div class="content-header">
      <div class="title-content">
        <h1>Dashboard Admin</h1>
        <p>Selamat Datang, <?= explode(' ', session()->get('nama'))[0] ?></p>
      </div>
    </div>

    <div class="content-home-card">
      <div class="row">
        <div class="col-md-3">
          <div class="home-card">
            <div class="desc-home-card">
              <h3>Total Siswa</h3>
              <h4><?= $totalSiswa ?></h4>
            </div>
            <div class="icon-home-card hijau">
              <i class='bx bxs-group'></i>
            </div>
          </div>
        </div>
        <div class="col-md-3">
          <div class="home-card">
            <div class="desc-home-card">
              <h3>Total Guru</h3>
              <h4><?= $totalGuru ?></h4>
            </div>
            <div class="icon-home-card kuning">
              <i class='bx bxs-user-badge'></i>
            </div>
          </div>
        </div>
        <div class="col-md-3">
          <div class="home-card">
            <div class="desc-home-card">
              <h3>Total Kelas</h3>
              <h4><?= $totalKelas ?></h4>
            </div>
            <div class="icon-home-card biru">
              <i class='bx bxs-school'></i>
            </div>
          </div>
        </div>
        <div class="col-md-3">
          <div class="home-card">
            <div class="desc-home-card">
              <h3>Mata Pelajaran</h3>
              <h4><?= $totalMapel ?></h4>
            </div>
            <div class="icon-home-card hijau">
              <i class='bx bxs-book'></i>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="content-home-card">
      <div class="row">
        <div class="col-md-6">
          <div class="info-admin">
            <div class="header-info-admin">
              <h3>Daftar Ujian</h3>
            </div>
            <div class="row border-top">
              <div class="col-md-12">
                <?php if (!empty($daftarUjian)): ?>
                  <?php foreach ($daftarUjian as $ujian): ?>
                    <div class="card-info-admin">
                      <div class="desc-card-info-admin">
                        <h2><?= $ujian->judul ?></h2>
                        <div class="info-ujian">
                          <span><?= $ujian->nama_mapel ?> - <?= strtoupper($ujian->tipe_ujian) ?></span>
                        </div>
                      </div>
                      <span class="badge-status-info-admin hijau"><?= ucfirst($ujian->status) ?></span>
                    </div>
                  <?php endforeach; ?>
                <?php else: ?>
                  <div class="p-3 text-center">Tidak ada ujian aktif.</div>
                <?php endif; ?>
              </div>
            </div>
          </div>
        </div>

        <div class="col-md-6">
          <div class="info-admin">
            <div class="header-info-admin">
              <h3>Daftar Kelas</h3>
              <a href="<?= base_url(); ?>admin/data-kelas">Lainnya ></a>
            </div>
            <div class="row border-top">
              <div class="col-md-12">
                <?php if (!empty($daftarKelas)): ?>
                  <?php foreach ($daftarKelas as $kelas): ?>
                    <div class="card-info-admin v2">
                      <div class="desc-card-info-admin">
                        <h2><?= $kelas->nama_kelas ?></h2>
                        <div class="info-ujian">
                          <span><?= $kelas->nama_jurusan ?></span>
                        </div>
                      </div>
                      <div class="desc-card-info-admin-kanan">
                        <h2><?= $kelas->jumlah_siswa ?></h2>
                        <span>Siswa</span>
                      </div>
                    </div>
                  <?php endforeach; ?>
                <?php else: ?>
                  <div class="p-3 text-center">Data kelas kosong.</div>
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