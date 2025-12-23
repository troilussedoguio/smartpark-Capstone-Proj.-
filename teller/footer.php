  
  <!-- JQUERY -->
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <!-- BOOTSTRAP JS OFFLINE -->
  <script type="text/javascript" src="../plugins/bootstrap5/bootstrap.min.js"></script>
  <!-- FONT AWESOME OFFLINE -->
  <script src="../plugins/fontawesome/all.min.js" crossorigin="anonymous"></script>
  <!-- JS -->
  <script src="../assets/js/script.js" crossorigin="anonymous"></script>

  <!-- DATATABLE TABLE -->
  <script src="../plugins/datatables/jquery.dataTables.min.js"></script>
  <script src="../plugins/datatables/bs4/dataTables.bootstrap4.min.js"></script>
  <script src="../plugins/datatables/responsive/dataTables.responsive.min.js"></script>
  <script src="../plugins/datatables/responsive/responsive.bootstrap4.min.js"></script>
  <!-- DATATABLE BUTTONS PRINT|PDF|CSV|EXCEL -->
  <script src="../plugins/datatables/buttons/dataTables.buttons.min.js"></script>
  <script src="../plugins/datatables/buttons/buttons.bootstrap4.min.js"></script>
  <script src="../plugins/buttons/jszip.min.js"></script>
  <script src="../plugins/buttons/pdfmake.min.js"></script>
  <script src="../plugins/buttons/vfs_fonts.js"></script>
  <script src="../plugins/datatables/buttons/buttons.html5.min.js"></script>
  <script src="../plugins/datatables/buttons/buttons.print.min.js"></script>
  <script src="../plugins/datatables/buttons/buttons.colVis.min.js"></script>
  <!-- sweetalert2 -->
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

  <script type="text/javascript">
    $(document).ready(function() {
        $('#history-table').DataTable({
          "paging": true,
          "lengthChange": true,
          "searching": true,
          "ordering": true,
          "info": true,
          "autoWidth": false,
          "responsive": true,
          "dom": 'Bfrtip',
          buttons: [
                {
                    extend: 'csv',
                    text: '<i class="fa-regular fa-circle-down"></i> Download Data as Excel ',
                    exportOptions: {
                        modifier: {
                            search: 'none'
                        }
                    }
                }
            ]
        });

        // Add Client Form 
        $('#AddClientForm').submit(function(e) {
              e.preventDefault();

              var acfData = $(this).serialize();

              $.ajax({
                  url: '../controller/addClient.php',
                  type: 'post',
                  data: acfData,
                  dataType: 'json',
                  success: function(output) {
                    recordstbl();
                    if (output.status === 'success') {
                        Swal.fire({
                          title: "Done!",
                          text: "Client Added Successfully",
                          icon: "success"
                        });
                        $('#AddClient').modal('hide');
                        $('#AddClientForm')[0].reset();
                    }
                  }
              });
        });

        function recordstbl(){
          $.ajax({
                type: 'POST',
                url: 'records-table.php',
                success: function (output) {
                     $('.records-table').html(output)
                  },
            });
        }

        recordstbl();
        // addbalance Form 
        $('#balanceForm').submit(function(e) {
              e.preventDefault();

              var bData = $(this).serialize();

              $.ajax({
                  url: '../controller/addBalance.php',
                  type: 'post',
                  data: bData,
                  dataType: 'json',
                  success: function(output) {
                    recordstbl();
                    $('#addBalance').modal('hide');
                    if (output.status === 'success') {
                        Swal.fire({
                          title: "Adding Balance Successfully",
                          icon: "success"
                        });
                    }
                    $('#balanceForm')[0].reset();
                  }
              });
        });

        // Computation Form 
        $('#computationForm').submit(function(e) {
              e.preventDefault();

              var cfData = $(this).serialize();

              $.ajax({
                  url: '../controller/computation.php',
                  type: 'post',
                  data: cfData,
                  dataType: 'json',
                  success: function(output) {
                    recordstbl();
                    $('#computeModal').modal('hide');
                    $('#computationForm input').val('');
                    $('#computationForm select').prop('selectedIndex', 0);
                    if (output.status === 'success') {
                        Swal.fire({
                          title: "Transaction Successfully",
                          icon: "success"
                        });
                    }
                  }
              });
        });

        //Transactions Table Form

        function transactiontbl(){
          $.ajax({
                type: 'POST',
                url: 'transaction-table.php',
                success: function (output) {
                     $('.transaction-table').html(output)
                  },
            });
        }

        transactiontbl();


        function employeetbl(){
          $.ajax({
                type: 'POST',
                url: 'employee-table.php',
                success: function (output) {
                     $('.employee-table').html(output)
                  },
            });
        }

        employeetbl();
        $('#violationForm').submit(function(e) {
              e.preventDefault();

              var vioData = $(this).serialize();

              $.ajax({
                  url: '../controller/violation.php',
                  type: 'post',
                  data: vioData,
                  dataType: 'json',
                  success: function(output) {
                    $('#violationModal').modal('hide');
                    // $('#violationForm')[0].reset();
                    if (output.status === 'success') {
                        Swal.fire({
                          title: "Inputing Violation Successfully",
                          icon: "success"
                        });
                    }
                  }
              });
        });

        
    });
  $(document).ready(function() {
    function parking() {
        $.ajax({
            type: 'POST',
            url: 'parking.php',
            success: function(output) {
                $('#psa').html(output);
            },
        });
    }

    // Call parking function initially when the document is ready
    parking();

    // Set interval to call parking function every 5 seconds (adjust as needed)
    setInterval(parking, 1000); // 5000 milliseconds = 5 seconds
});
  </script>

</body>
</html>