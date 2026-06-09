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
          <button id="btn-excel" class="btn btn-success"><i class='bx bxs-file'></i>
            Export Excel</button>
        </div>
      </div>
    </div>
    <div class="content-data">
      <div class="box-data" id="data">
        <table id="table" class="table table-bordered mt-3">
          <thead>
            <tr>
              <th>No</th>
              <th>Pertanyan</th>
              <th>Jawaban Siswa</th>
              <th>Rubrik</th>
              <th>Nilai</th>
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
  var table = $("#table").DataTable({
    searching: true,
    processing: false,
    responsive: true,
    serverSide: true,
    paging: true,
    lengthChange: true,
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
      url: "<?= base_url(); ?>admin/dataset/list-data",
      type: "POST",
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
        orderable: false,
        createdCell: function(td, cellData, rowData, row, col) {
          $(td).css({
            "vertical-align": "middle",
          });
        },
      },
      {
        targets: 3,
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
        width: "5%",
        orderable: false,
        createdCell: function(td, cellData, rowData, row, col) {
          $(td).css({
            "vertical-align": "middle",
          });
        },
      },
    ],
  });

  function reload() {
    table.ajax.reload(null, false);
  }

  $('#btn-excel').click(function(e) {
    e.preventDefault();
    window.location.href = 'dataset/export-excel'
  });
</script>
<?= $this->endsection(); ?>