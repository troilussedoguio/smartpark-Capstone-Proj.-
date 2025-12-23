<table id="table-id" class="table table-bordered table-striped">
                    <thead>
                        <tr class="py-5">
                            <th>#</th>
                            <th>Client Name</th>
                            <th>Plate Number</th>
                            <th>Remaining Balance</th>
                            <th>Paid Amount</th>
                            <th>Action</th>
                            <!-- <th class="col-auto text-center">Action</th> -->
                        </tr>
                    </thead>

                    <tbody>

                <?php
    include "../connect.php";
    $id = 1;
    $sqlSelect = mysqli_query($conn, "SELECT * FROM tbl_transaction t LEFT JOIN tbl_clients c ON c.rfid_number =  t.rfid_number GROUP BY t.rfid_number ORDER BY t.balance ASC ");
    while($row = mysqli_fetch_assoc($sqlSelect)){ 
?>
    <tr>
        <td><?php echo $id++ ; ?></td>
        <td><?php echo $row['client_name']; ?></td>
        <td><?php echo $row['rfid_number']; ?></td>
        <!-- <td>
            <?php
                $originalDate = $row['time_in'];
                $formattedDate = date("h:i A", strtotime($originalDate));
                echo $formattedDate;
            ?>  
        </td>
        <td>

            <?php

                $originalDate = $row['time_out'];
                $formattedDate = date("h:i A", strtotime($originalDate));
                if ($originalDate === null) {
                   echo "<div class='text-secondary'>No Time Out</div>";
                }else{
                    echo $formattedDate;
                }
                
            ?> 
        </td> -->
        <td><?php echo '₱'.$row['balance'].'.00'; ?></td>
        <td><?php echo '₱'.$row['amount'].'.00'; ?></td>
        <td style="width: 115px;" class="px-4">
            <div class="d-flex flex-column row-gap-1">
                <button data-id="<?php echo $row['tnx_id']; ?>" class="btn btn-primary btn-sm send-balance"><i class="fa-regular fa-paper-plane"></i> Send Balance</button>
                <button data-bs-target="#addBalance" data-bs-toggle="modal" data-ab-ti="<?php echo $row['tnx_id']; ?>"  class="btn btn-success btn-sm addBalance"><i class="fa-solid fa-circle-plus"></i> Add Balance</button>
            </div>
            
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
        $('.addBalance').click(function() {
            $('#tnx_id').val($(this).data('ab-ti'));
            
        });
    });
    $(document).ready(function() {
    $('#table-id').DataTable({
        "paging": true,
        "lengthChange": true,
        "searching": true,
        "ordering": true,
        "order": [[4, "asc"]],
        "info": true,
        "autoWidth": false,
        "responsive": true
    });
});
$(document).on('click', '.send-balance', function() {
    $('.loader-container').removeClass('d-none');
    var tnx_id = $(this).data('id');
    $.ajax({
        url: "../controller/send-balance.php",
        type: 'POST',
        data: {tnx_id: tnx_id},
        dataType: 'json',
        success: function(data) {
            $('.loader-container').addClass('d-none');
            if (data.status === 'success') {
                Swal.fire({ 
                    html: "<h2 style='padding: 0; margin-top: 0px;'>Done!</h2><p style='margin: 0;'>Client's Balance Sent.</p>", 
                    icon: "success" 
                });
            } else if (data.status === 'not_found') {
                Swal.fire({
                    html: "<h2 style='padding: 0; margin-top: 0px;'>Something went wrong!</h2><p style='margin: 0;'>This is not registered.</p>", 
                    icon: "error" 
                });
            }
        },
        error: function(xhr, status, error) {
            Swal.fire({
                html: "<h2 style='padding: 0; margin-top: 0px;'>Error!</h2><p style='margin: 0;'>An error occurred: " + error + "</p>", 
                icon: "error"
            });
        }
    });
});

</script>