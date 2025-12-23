<?php include_once("admin_session.php"); ?>
<?php include_once("header.php"); ?>
<?php include_once("sidebar.php"); ?>
<div class="content" id="load">
   <?php include_once("top-nav.php"); ?>
   <div class="p-3">
        <div class="card bg-white">
            <div class="card-header d-flex align-items-center px-4 py-3">
                <h5 class="card-title my-auto" style="color: #2B4162;">History</h5>
            </div>

            <div class="card-body p-4">
                <table id="history-table" class="table table-bordered table-striped">
                    <thead>
                        <tr class="py-5">
                            <th style="width: 30px;">#</th>
                            <th>Client Name</th>
                            <th>Plate Number</th>
                            <th>Vehicle</th>
                            <th>Time In</th>
                            <th>Time Out</th>
                        </tr>
                    </thead>

                    <tbody class="history-table">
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
                    </tbody>

                </table>

            </div>
            <!-- /.card-body -->
        </div>
   </div>
</div>

<?php include_once("footer.php"); ?>