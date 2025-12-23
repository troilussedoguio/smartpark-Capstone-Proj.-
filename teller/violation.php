<?php include_once("teller_session.php"); ?>
<?php include_once("header.php"); ?>
<?php include_once("sidebar.php"); ?>
<div class="content" id="load">
   <?php include_once("top-nav.php"); ?>
   <div class="p-3">
        <div class="card bg-white">
            <div class="card-header d-flex align-items-center px-4 py-3">
                <h5 class="card-title my-auto" style="color: #2B4162;">List of New Clients</h5>
            </div>

            <div class="card-body p-4">
                <table id="violation-datatable" class="table table-bordered table-striped">
                    <thead>
                        <tr class="py-5">
                            <th style="width: 30px;">#</th>
                            <th>Client Name</th>
                            <th>Plate Number</th>
                            <th>Violation</th>
                            <th>Date</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody class="violation-table">

                    </tbody>

                </table>

            </div>
            <!-- /.card-body -->
        </div>
   </div>
</div>

<?php include_once("footer.php"); ?>
<script type="text/javascript">

    $(document).ready(function() {
        $('.addClient').click(function(e) {
            e.preventDefault();
            var id = $(this).data('id');
            $('#rfid_number').val("");
            $.ajax({
                type: 'POST',
                url: '../updated_rfid.php',
                data: {id:id }, 
                success: function (output) {
                    // Handle success response if needed
                },
            });
        });

     function violation() {
      $.ajax({
        type: 'POST',
        url: 'violation-table.php',
        success: function (output) {
          $('.violation-table').html(output);
        },
      });
    }
    violation();


});

   

</script>
