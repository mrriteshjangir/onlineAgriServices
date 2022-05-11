<!-- jQuery -->
<script src="plugins/jquery/jquery.min.js"></script>

<!-- Bootstrap 4 -->
<script src="plugins/bootstrap/js/bootstrap.bundle.min.js"></script>

<!-- AdminLTE App -->
<script src="dist/js/adminlte.min.js"></script>

<!-- SweetAlert2 -->
<script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<!-- bs-custom-file-input -->
<script src="plugins/bs-custom-file-input/bs-custom-file-input.min.js"></script>

<!-- DataTables -->
<script src="plugins/datatables/jquery.dataTables.min.js"></script>
<script src="plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>
<script src="plugins/datatables-responsive/js/dataTables.responsive.min.js"></script>
<script src="plugins/datatables-responsive/js/responsive.bootstrap4.min.js"></script>

<!-- Summernote -->
<script src="plugins/summernote/summernote-bs4.min.js"></script>

<script type="text/javascript">
  $(function() {
    $("#myTable").DataTable({
      "responsive": true,
      "autoWidth": false,
    });

    $('.summernote').summernote({
      height: 150,
      airMode: false,
      toolbar: [
        ['style', ['style']],
        ['font', ['bold', 'underline', 'clear']],
        ['color', ['color']],
        ['para', ['ul', 'ol', 'paragraph']],
        ['table', ['table']],
        ['insert', ['link', 'picture', 'video']],
        ['view', ['fullscreen', 'codeview', 'help']]
      ],
      minHeight: null, // set minimum height of editor
      maxHeight: null, // set maximum height of editor
    });

    bsCustomFileInput.init();
  });
</script>

<!-- Toastr -->
<script src="plugins/toastr/toastr.min.js"></script>

<?php if (isset($_SESSION['note_text'])) { ?>
  <script type="text/javascript">
    $(function() {
      toastr.<?php echo $_SESSION['note_type']; ?>("<?php echo $_SESSION['note_text'] ?>");
    });
  </script>
<?php
  unset($_SESSION['note_text']);
} ?>