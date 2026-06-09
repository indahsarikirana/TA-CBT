<?= $this->extend('template_mobile'); ?>
<?= $this->section('content'); ?>
<div class="row content-row">
  <div class="col-md-12">
    <div class="content-header mb-4">
      <div class="title-content">
        <h1><?= $title; ?></h1>
      </div>
    </div>
    <div class="content-ujian" id="data">
      <div class="box-data">
        <div class="row" id="list-ujian">
        </div>
      </div>
    </div>
  </div>
</div>
<?= $this->endsection(); ?>
<?= $this->section('js'); ?>
<script>
  $(document).ready(function() {
    list_data();
  });

  function list_data() {
    $.ajax({
      url: "<?= base_url(); ?>admin/monitoring-ujian/list-data",
      type: "POST",
      dataType: "JSON",
      success: function(data) {
        let html = '';

        if (data.length > 0) {
          data.forEach(function(v) {
            let statusClass = v.status === 'aktif' ? 'hijau' : (v.status === 'draft' ? 'kuning' : 'biru');

            html += `
            <div class="col-md-6 mb-4">
              <div class="card-monitoring">
                <div class="header-card-monitoring">
                  <div class="title-card-monitoring-header">
                    <h3>${v.judul}</h3>
                    <p>${v.nama_mapel} - ${v.nama_kelas}</p>
                  </div>
                  <span class="status-card-monitoring-header ${statusClass}"> ${v.status.toUpperCase()}</span>
                </div>
                <div class="body-card-monitoring">
                  <div class="card-dalam biru">
                    <i class='bx bx-user'></i>
                    <h3>${v.total_siswa}</h3>
                    <h4>Total</h4>
                  </div>
                  <div class="card-dalam kuning">
                    <i class='bx bx-time-five'></i>
                    <h3>${v.total_proses}</h3>
                    <h4>Proses</h4>
                  </div>
                  <div class="card-dalam hijau">
                    <i class='bx bx-check-circle'></i>
                    <h3>${v.total_selesai}</h3>
                    <h4>Selesai</h4>
                  </div>
                  <div class="card-dalam ungu">
                    <i class='bx bx-info-circle'></i>
                    <h3>${v.total_belum}</h3>
                    <h4>Belum</h4>
                  </div>
                </div>
                <div class="footer-card-monitoring">
                  <h3>Jadwal Ujian</h3>
                  <span>
                   <i class='bx bx-time-five'></i>
                     ${v.jam_mulai} s/d ${v.jam_selesai}
                  </span>
                </div>
              </div>
            </div>
          `;
          });
        } else {
          html = `
          <div class="col-12 text-center p-5">
            <p class="text-muted mt-3">Tidak ada data ujian yang ditemukan.</p>
          </div>`;
        }

        $('#list-ujian').html(html);

      },
      error: function() {
        error_jaringan();
      }
    });
  }
</script>
<?= $this->endsection(); ?>