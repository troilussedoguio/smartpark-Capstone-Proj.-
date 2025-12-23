<?php include_once("admin_session.php"); ?>
<?php include_once("header.php"); ?>
<?php include_once("sidebar.php"); ?>
<div class="content" id="load">
   <?php include_once("top-nav.php"); ?>
   <div class="p-3">
        <div class="card bg-white">
            <div class="card-header d-flex align-items-center px-4 py-3">
                <h5 class="card-title my-auto" style="color: #2B4162;">List of Employee</h5>

                <a href="../register.php" target="_blank" class="btn btn-sm btn-primary ms-auto"><i class="fa-solid fa-circle-plus me-2"></i>Add Teller</a>
            </div>

            <div class="card-body p-4 employee-table">
            </div>
            <!-- /.card-body -->
        </div>
   </div>
</div>

<!-- edit employee modal -->
<div class="modal fade" id="editClient" tabindex="-1">
  <div class="modal-dialog shadow">
    <div class="modal-content border-0">
      <div class="modal-header">
        <h5 class="modal-title">EDIT EMPLOYEE INFO</h5>
        <div type="button" data-bs-dismiss="modal">
            <i class="fa-solid fa-xmark fs-3"></i>
        </div>
      </div>
      <div class="modal-body">
        <form id="editClientForm" class="form-group">
            <input type="text" name="id" id="id" hidden>
            <div class="mb-2">
                <label for="name" class="form-label text-secondary fw-bold">Employee Name:</label>
                <input type="text" name="fullname" id="fullname" class="form-control" required>
            </div>

            <div class="mb-2">
                <label for="username" class="form-label text-secondary fw-bold">Username:</label>
                <input type="text" name="username" id="username" class="form-control" required>
            </div>

            <div class="mb-2">
                <label for="mobile" class="form-label text-secondary fw-bold">Email:</label>
                <input type="email" name="email" id="email" class="form-control" required>
            </div>

            <div class="mb-2">
                <label class="form-label text-secondary fw-bold">Status:</label>
                <select class="form-select" name="status" id="status" required>
                    <option hidden>Select Status</option>
                    <option value="Active">Active</option>
                    <option value="Offline">Offline</option>
                    <option value="Vacation">Vacation</option>
                </select>
            </div>
      </div>
      <div class="modal-footer">
            <input type="submit" class="btn btn-primary" value="Save">
        </form>
      </div>
    </div>
  </div>
</div>


<?php include_once("footer.php"); ?>
