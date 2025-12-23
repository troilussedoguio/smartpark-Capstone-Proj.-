<?php
    include "../connect.php";
    $sqlSelect = mysqli_query($conn, "SELECT * FROM tbl_parking_history ph 
        INNER JOIN tbl_clients c ON c.clients_id = ph.clients_id
        INNER JOIN tbl_transaction t ON t.rfid_number = c.rfid_number
        ORDER BY ph_id DESC");
    while($row = mysqli_fetch_assoc($sqlSelect)){ 
?>
    <tr>
        <td><?php echo $row['ph_id']; ?></td>
        <td><?php echo $row['client_name']; ?></td>
        <td><?php echo $row['plate_number']; ?></td>
        <td><?php echo $row['vehicle_type']; ?></td>
        <td><?php echo $row['time_in']; ?></td>
        <td><?php echo $row['time_out']; ?></td>
    </tr>
<?php };?>

<script type="text/javascript">
    $(document).ready(function() {
        $('.computeBtn').click(function() {
            $('#unique_id').val($(this).data('id'));
            $('#compute_pn').val($(this).data('pn'));
        });
    });
</script>