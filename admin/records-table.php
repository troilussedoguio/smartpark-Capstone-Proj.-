<table id="table-id" class="table table-bordered table-striped">
                    <thead>
                        <tr class="py-5">
                            <th style="width: 30px;">#</th>
                            <th>Client Name</th>
                            <th>Email</th>
                            <th>Plate Number</th>
                            <th>RFID</th>
                            <th>Date</th>
                            <!-- <th>Action</th> -->
                        </tr>
                    </thead>

                    <tbody >

                    
                <?php
    include "../connect.php";
    $sqlSelect = mysqli_query($conn, "SELECT * FROM tbl_clients ORDER BY clients_id DESC");
    while($row = mysqli_fetch_assoc($sqlSelect)){ 
?>
    <tr>
        <td><?php echo $row['clients_id']; ?></td>
        <td><?php echo $row['client_name']; ?></td>
        <td><?php echo $row['email']; ?></td>
        <td><?php echo $row['plate_number']; ?></td>
        <td><?php echo $row['rfid_number']; ?></td>
        <td>
            <?php
                $originalDate = $row['created_date'];
                $date = new DateTime($originalDate);
                $formattedDate = $date->format('F j, Y');
                echo $formattedDate;
            ?>  
        </td>
        <!-- <td class="col-auto text-center">
            <button data-bs-target="#computeModal"
                    data-bs-toggle="modal"
                    class="computeBtn btn btn-sm btn-success " 
                    data-id="<?php echo $row['unique_id']; ?>"
                    data-pn="<?php echo $row['plate_number']; ?>">
                    <i class="fa-solid fa-calculator"></i> Compute
            </button>
         </td> -->
    </tr>
<?php };?>
</tbody>

                </table>
<script type="text/javascript">
    $(document).ready(function() {
        $('.computeBtn').click(function() {
            $('#unique_id').val($(this).data('id'));
            $('#compute_pn').val($(this).data('pn'));
        });
    });
    $('#table-id').DataTable({
          "paging": true,
          "lengthChange": true,
          "searching": true,
          "ordering": true,
          "info": true,
          "autoWidth": false,
          "responsive": true
          // "dom": 'Bfrtip',
          // "buttons": ["csv", "excel", "pdf", "print"]
        });
</script>