 <table id="table-id" class="table table-bordered table-striped">
                    <thead>
                        <tr class="py-5">
                            <th>#</th>
                            <th>Employee Input</th>
                            <th>Plate Number</th>
                            <th>Paid Amount</th>
                            <th>Date</th>
                            <!-- <th>Penalty Fee</th> -->
                            <!-- <th class="col-auto text-center">Action</th> -->
                        </tr>
                    </thead>

                    <tbody>
                    

                <?php
    include "../connect.php";
    $sqlSelect = mysqli_query($conn, "SELECT *, th.created_date as cd 
        FROM tbl_transaction_history th 
        INNER JOIN tbl_clients c ON c.clients_id = th.clients_id 
        INNER JOIN tbl_user u ON u.employee_id  = th.employee_id  
        ORDER BY th_id DESC");
    while($row = mysqli_fetch_assoc($sqlSelect)){ 
?>
    <tr>
        <td><?php echo $row['th_id']; ?></td>
        <td><?php echo $row['fullname']; ?></td>
        <td><?php echo $row['plate_number']; ?></td>
        <td style="width: 150px;"><?php echo '₱'.$row['amount'].'.00'; ?></td>
        <td>
            <?php
                $originalDate = $row['cd'];
                $date = new DateTime($originalDate);
                $formattedDate = $date->format('F j, Y');
                echo $formattedDate;
            ?>  
        </td>
        <!-- <td class="col-auto text-center">
            <button data-bs-target="#penaltyModal"
                    data-bs-toggle="modal"
                    class="penaltyBtn btn btn-sm btn-warning" 
                    data-id="<?php echo $row['tnx_id']; ?>"
                    data-pn="<?php echo $row['plate_number']; ?>"
                    data-pf="<?php echo $row['amount']; ?>">
                    <i class="fa-solid fa-plus"></i> Penalty
            </button>
         </td> -->
    </tr>
<?php };?>
</tbody>

                </table>
<script type="text/javascript">
    $(document).ready(function() {
        $('.penaltyBtn').click(function() {
            $('#tnx_id').val($(this).data('id'));
            $('#plate_number').val($(this).data('pn'));
            $('#penalty_fee').val($(this).data('pf'));
            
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