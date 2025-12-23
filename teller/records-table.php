<table id="table-id" class="table table-bordered table-striped">
                    <thead>
                        <tr class="py-5">
                            <th style="width: 30px;">#</th>
                            <th>Client Name</th>
                            <th>Email</th>
                            <th>Plate Number</th>
                            <th>RFID</th>
                            <th>Date</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>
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
        <td style="width: 115px;" class="p-2">
            <div class="d-flex flex-column align-items-center justify-content-center gap-1">
                <button data-bs-target="#computeModal"
                        data-bs-toggle="modal"
                        class="computeBtn btn btn-sm btn-success " 
                        data-cid="<?php echo $row['clients_id']; ?>"
                        data-pn="<?php echo $row['rfid_number']; ?>">
                        <i class="fa-solid fa-calculator"></i> Compute
                </button>
                <button data-bs-target="#violationModal"
                        data-bs-toggle="modal"
                        class="violationBtn btn btn-sm btn-warning " 
                        data-cid="<?php echo $row['clients_id']; ?>">
                        <i class="fa-solid fa-triangle-exclamation"></i> Violation
                </button>
            </div>
         </td>
    </tr>
<?php };?>
 </tbody>

                </table>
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