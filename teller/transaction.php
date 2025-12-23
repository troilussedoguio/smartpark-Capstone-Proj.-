<?php 
include 'teller_session.php';
include_once("header.php"); 
include_once("sidebar.php"); 
?>
<style type="text/css">
    .swal2-html-container{
        padding:  0px !important;
    }
</style>
<div class="content" id="load">
   <?php include_once("top-nav.php"); ?>
   <div class="p-3">
        <div class="card bg-white">
            <div class="card-header d-flex align-items-center px-4 py-3">
                <h5 class="card-title my-auto" style="color: #2B4162;">List of Transactions</h5>
            </div>

            <div class="card-body p-4 transaction-table">

            </div>
            <!-- /.card-body -->
        </div>
   </div>
</div>


<!-- compute modal -->
<div class="modal fade" id="addBalance" tabindex="-1">
  <div class="modal-dialog shadow">
    <div class="modal-content border-0">
      <div class="modal-header">
        <h5 class="modal-title">Add Client Balance</h5>
        <div type="button" data-bs-dismiss="modal">
            <i class="fa-solid fa-xmark fs-3"></i>
        </div>
      </div>
      <div class="modal-body">
        <form method="post" action="../controller/addBalance.php" class="form-group">
            <input type="text" name="tnx_id" id="tnx_id" class="form-control" readonly hidden>
            <div class="mb-2">
                <label for="fee" class="form-label text-secondary fw-bold">Amount:</label>
                <div class="input-group">
                  <span class="input-group-text">₱</span>
                  <input type="number" name="fee" id="fee" class="form-control" placeholder="Amount to Paid" min="100">
                </div>
            </div>

      </div>
      <div class="modal-footer">
        <input type="submit" class="btn btn-success" value="Add">
        </form>
      </div>
    </div>
  </div>
</div>
<?php include_once("../loader2.php"); ?>
<?php include_once("footer.php"); ?>
