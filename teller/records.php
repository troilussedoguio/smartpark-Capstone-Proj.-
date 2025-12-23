<?php include_once("teller_session.php"); ?>
<?php include_once("header.php"); ?>
<?php include_once("sidebar.php"); ?>
<div class="content" id="load">
   <?php include_once("top-nav.php"); ?>
   <div class="p-3">
        <div class="card bg-white">
            <div class="card-header d-flex align-items-center px-4 py-3">
                <h5 class="card-title my-auto" style="color: #2B4162;">List of New Clients</h5>
                <?php
                    include '../connect.php'; // Include your database connection file

                    $checkSql = "SELECT * FROM tbl_rfid ORDER BY rfid_id DESC LIMIT 1";
                    $result = mysqli_query($conn, $checkSql);
                    $row = mysqli_fetch_assoc($result);
                ?>

                <button data-id="<?php echo $row['rfid_id'];?>" class="btn btn-sm btn-primary ms-auto addClient" data-bs-toggle="modal" data-bs-target="#AddClient">
                    <i class="fa-solid fa-circle-plus me-2"></i>Add Client
                </button>

            </div>

            <div class="card-body p-4 records-table">
               

            </div>
            <!-- /.card-body -->
        </div>
   </div>
</div>

<!-- add client modal -->
<div class="modal fade" id="AddClient" tabindex="-1">
  <div class="modal-dialog shadow">
    <div class="modal-content border-0">
      <div class="modal-header">
        <h5 class="modal-title">ADD CLIENT</h5>
        <div type="button" data-bs-dismiss="modal">
            <i class="fa-solid fa-xmark fs-3"></i>
        </div>
      </div>
      <div class="modal-body">
        <form id="AddClientForm" class="form-group">
        
            <div class="mb-2">
                <label for="client_name" class="form-label text-secondary fw-bold">Client Name:</label>
                <input type="text" name="client_name" id="client_name" class="form-control" placeholder="Input Client Name" required>
            </div>

            <div class="mb-2">
                <label for="email" class="form-label text-secondary fw-bold">Client email:</label>
                <input type="text" name="email" id="email" class="form-control" placeholder="example@gmail.com" required>
            </div>

            <div class="mb-2">
                <label for="plate_number" class="form-label text-secondary fw-bold">Plate Number:</label>
                <input type="text" name="plate_number" id="plate_number" class="form-control" placeholder="Input Plate Number" required>
            </div>

            <div class="mb-2">
                <label for="rfid_number" class="form-label text-secondary fw-bold">RFID Number:</label>
                <input type="text" name="rfid_number" id="rfid_number" class="form-control"  required placeholder="rfid number here">
            </div>
      </div>
      <div class="modal-footer">
            <input type="submit" class="btn btn-primary" value="Save">
        </form>
      </div>
    </div>
  </div>
</div>


<!-- compute modal -->
<div class="modal fade" id="computeModal" tabindex="-1">
  <div class="modal-dialog shadow">
    <div class="modal-content border-0">
      <div class="modal-header">
        <h5 class="modal-title">TRANSACTION COMPUTATION</h5>
        <div type="button" data-bs-dismiss="modal">
            <i class="fa-solid fa-xmark fs-3"></i>
        </div>
      </div>
      <div class="modal-body">
        <form id="computationForm" class="form-group">
            <input type="text" name="clients_id" id="clients_id" hidden>
            <div class="mb-2">
                <label for="plate_number" class="form-label text-secondary fw-bold">RFID Number:</label>
                <input type="text" name="plate_number" id="compute_pn" class="form-control" placeholder="Input Plate Number" readonly>
            </div>

            <div class="mb-2">
                <label class="form-label text-secondary fw-bold">Vehicle Type:</label>
                <select class="form-select" name="vehicle_type" required>
                    <option hidden>Select Vehicle Type</option>
                    <option value="Motor">Motor</option>
                    <option value="Car">Car</option>
                </select>
            </div>
            <div class="mb-2">
                <label for="fee" class="form-label text-secondary fw-bold">Amount:</label>
                <div class="input-group">
                  <span class="input-group-text">₱</span>
                  <input type="number" min="50" name="fee" id="fee" class="form-control" placeholder="Amount to Paid" required>
                </div>
            </div>

      </div>
      <div class="modal-footer">
        <input type="submit" class="btn btn-primary" value="Compute">
        </form>
      </div>
    </div>
  </div>
</div>

<!-- violation modal -->

<div class="modal fade" id="violationModal" tabindex="-1">
  <div class="modal-dialog shadow">
    <div class="modal-content border-0">
      <div class="modal-header">
        <h5 class="modal-title">VIOLATION</h5>
        <div type="button" data-bs-dismiss="modal">
            <i class="fa-solid fa-xmark fs-3"></i>
        </div>
      </div>
      <div class="modal-body">
        <form id="violationForm" class="form-group">
            <input type="text" name="clients_id2" id="clients_id2" hidden>
            <div class="mb-2">
                <label for="plate_number" class="form-label text-secondary fw-bold">Violation:</label>
                <textarea required name="violation" class="form-control" placeholder="Type description of violation"></textarea>
            </div>

            <div class="mb-2">
                <label for="fee" class="form-label text-secondary fw-bold">Amount:</label>
                <div class="input-group">
                  <span class="input-group-text">₱</span>
                  <input required type="number" min="0" name="fee" id="fee" class="form-control" placeholder="Amount to Paid">
                </div>
            </div>

      </div>
      <div class="modal-footer">
        <input type="submit" class="btn btn-primary" value="Compute">
        </form>
      </div>
    </div>
  </div>
</div>

<?php include_once("footer.php"); ?>
<script type="text/javascript">
    $(document).ready(function() {
        // $('.addClient').click(function(e) {
        //     e.preventDefault();
        //     var id = $(this).data('id');
        //     $('#rfid_number').val("");
        //     $.ajax({
        //         type: 'POST',
        //         url: '../updated_rfid.php',
        //         data: {id:id }, 
        //         success: function (output) {
        //             // Handle success response if needed
        //         },
        //     });
        // });

     function rfid() {
      $.ajax({
        type: 'POST',
        url: '../updated_rfid.php',
        success: function (output) {
          $('#rfid_number').val(output);
        },
      });
    }

    // Call rfid() initially
    rfid();

    // Set interval to call rfid() every 5 seconds (adjust as needed)
    setInterval(rfid, 500); // 5000 milliseconds = 5 seconds
});

   

</script>
