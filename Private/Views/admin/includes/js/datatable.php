  <!-- DataTables  & Plugins -->
<script src="<?=SCRIPTS?>plugins/datatables/jquery.dataTables.min.js"></script>
<script src="<?=SCRIPTS?>plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>
<script src="<?=SCRIPTS?>plugins/datatables-responsive/js/dataTables.responsive.min.js"></script>
<script src="<?=SCRIPTS?>plugins/datatables-responsive/js/responsive.bootstrap4.min.js"></script>
<script src="<?=SCRIPTS?>plugins/datatables-buttons/js/dataTables.buttons.min.js"></script>
<script src="<?=SCRIPTS?>plugins/datatables-buttons/js/buttons.bootstrap4.min.js"></script>
<script src="<?=SCRIPTS?>plugins/jszip/jszip.min.js"></script>
<script src="<?=SCRIPTS?>plugins/pdfmake/pdfmake.min.js"></script>
<script src="<?=SCRIPTS?>plugins/pdfmake/vfs_fonts.js"></script>
<script src="<?=SCRIPTS?>plugins/datatables-buttons/js/buttons.html5.min.js"></script>
<script src="<?=SCRIPTS?>plugins/datatables-buttons/js/buttons.print.min.js"></script>
<script src="<?=SCRIPTS?>plugins/datatables-buttons/js/buttons.colVis.min.js"></script>
<script>
    $(function () {
        $('#example2').DataTable({
            "paging": true,
            "lengthChange": false,
            "searching": true,
            "ordering": true,
            "info": true,
            "autoWidth": true,
            "responsive": false,
            "scrollX": true,
            "language": {
                "url": "//cdn.datatables.net/plug-ins/9dcbecd42ad/i18n/French.json"
            }
        });
    });
</script>