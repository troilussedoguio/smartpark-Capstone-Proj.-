<?php
    include "../connect.php";
    $sqlSelect = mysqli_query($conn, "SELECT * FROM tbl_violation v INNER JOIN tbl_clients c ON c.clients_id = v.client_id ORDER BY penalty_id DESC");
    while($row = mysqli_fetch_assoc($sqlSelect)){ 
?>
    <tr>
        <td><?php echo $row['penalty_id']; ?></td>
        <td><?php echo $row['client_name']; ?></td>
        <td><?php echo $row['plate_number']; ?></td>
        <td><?php echo $row['violation']; ?></td>
        <td><?php echo $row['violation_date']; ?></td>
        <td class="col-auto text-center">
           status
         </td>
    </tr>
<?php };?>

<script type="text/javascript">
    $(document).ready(function() {
        $('.computeBtn').click(function() {
            $('#compute_pn').val($(this).data('pn'));
            $('#clients_id').val($(this).data('cid'));
            
        });
        $('.violationBtn').click(function() {
            $('#clients_id2').val($(this).data('cid'));
            
        });
    });
    $('#violation-datatable').DataTable({
          "paging": true,
          "lengthChange": true,
          "searching": true,
          "ordering": true,
          "info": true,
          "autoWidth": false,
          "responsive": true,
        });
</script>