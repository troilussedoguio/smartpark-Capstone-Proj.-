<table id="table-id" class="table table-bordered table-striped">
                    <thead>
                        <tr class="py-5">
                            <th style="width: 30px;">#</th>
                            <th>Employee Name</th>
                            <th>Username</th>
                            <th>Email</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>


                <?php
    include "../connect.php";
    $sqlSelect = mysqli_query($conn, "SELECT * FROM tbl_user WHERE role = 'teller' ORDER BY employee_id DESC");
    while($row = mysqli_fetch_assoc($sqlSelect)){ 
?>
    <tr>
        <td><?php echo $row['employee_id']; ?></td>
        <td><?php echo $row['fullname']; ?></td>
        <td><?php echo $row['username']; ?></td>
        <td><?php echo $row['email']; ?></td>
        <td>
            <div class="d-flex align-items-center gap-2">
                <?php 
                if ($row['status'] == 'Offline') {
                ?>
                    <i class="fa-solid fa-circle text-danger" style="font-size: 8px;"></i> 
                <?php echo $row['status']; }else if ($row['status'] == 'Active'){ ?> 
                    <i class="fa-solid fa-circle text-success" style="font-size: 8px;"></i>
                <?php echo $row['status']; }else{ ?> 
                    <i class="fa-solid fa-circle text-secondary" style="font-size: 8px;"></i>
                <?php echo $row['status']; } ?> 
            </div>
        </td>
        <td class="col-auto text-center">
            <button data-bs-target="#editClient"
                    data-bs-toggle="modal"
                    class="editClient btn btn-sm btn-primary" 
                    data-id="<?php echo $row['employee_id']; ?>"
                    data-email="<?php echo $row['email']; ?>"
                    data-fullname="<?php echo $row['fullname']; ?>"
                    data-username="<?php echo $row['username']; ?>"
                    data-status="<?php echo $row['status']; ?>"


                    >
                    <i class="fa-solid fa-pen-to-square me-2"></i> Edit
            </button>
            <button 
                    class="deleteBtn btn btn-sm btn-danger " 
                    data-id="<?php echo $row['employee_id']; ?>">
                    <i class="fa-solid fa-trash me-2"></i> Delete
            </button>
         </td>
    </tr>
<?php };?>
</tbody>

                </table>
<script type="text/javascript">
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
    $(document).ready(function() {
        $('.editClient').click(function() {
            $('#id').val($(this).data('id'));
            $('#email').val($(this).data('email'));
            $('#fullname').val($(this).data('fullname'));
            $('#username').val($(this).data('username'));
            $('#status').val($(this).data('status'));
        });

        $('.deleteBtn').click(function() {
            var id = $(this).data('id');
            Swal.fire({
              title: "Are you sure?",
              text: "You won't be able to revert this!",
              icon: "warning",
              showCancelButton: true,
              confirmButtonColor: "#3085d6",
              cancelButtonColor: "#d33",
              confirmButtonText: "Yes, delete it!"
            }).then((result) => {
              if (result.isConfirmed) {
                $.ajax({
                    method: 'POST',
                    url: '../controller/deleteController.php',
                    data: { employee_id:id },
                    dataType: 'json',
                    success: function(output) {
                        if (output.status === 'success') {
                            $.ajax({
                                type: 'POST',
                                url: 'employee-table.php',
                                success: function (output) {
                                     $('.employee-table').html(output)
                                  },
                            });
                            Swal.fire({
                              title: "Deleted!",
                              text: "Employee Record has been deleted.",
                              icon: "success"
                            });
                        }
                    }
                })
              }
            });

        });
    });
</script>