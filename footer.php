  
  <!-- JQUERY -->
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <!-- BOOTSTRAP JS OFFLINE -->
  <script type="text/javascript" src="plugins/bootstrap5/bootstrap.min.js"></script>
  <!-- FONT AWESOME OFFLINE -->
  <script src="plugins/fontawesome/all.min.js" crossorigin="anonymous"></script>
  <!-- JS -->
  <script src="assets/js/script.js" crossorigin="anonymous"></script>

  <!-- DATATABLE TABLE -->
  <script src="plugins/datatables/jquery.dataTables.min.js"></script>
  <script src="plugins/datatables/bs4/dataTables.bootstrap4.min.js"></script>
  <script src="plugins/datatables/responsive/dataTables.responsive.min.js"></script>
  <script src="plugins/datatables/responsive/responsive.bootstrap4.min.js"></script>
  <!-- DATATABLE BUTTONS PRINT|PDF|CSV|EXCEL -->
  <script src="plugins/datatables/buttons/dataTables.buttons.min.js"></script>
  <script src="plugins/datatables/buttons/buttons.bootstrap4.min.js"></script>
  <script src="plugins/buttons/jszip.min.js"></script>
  <script src="plugins/buttons/pdfmake.min.js"></script>
  <script src="plugins/buttons/vfs_fonts.js"></script>
  <script src="plugins/datatables/buttons/buttons.html5.min.js"></script>
  <script src="plugins/datatables/buttons/buttons.print.min.js"></script>
  <script src="plugins/datatables/buttons/buttons.colVis.min.js"></script>
  <!-- sweetalert2 -->
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

  <script type="text/javascript">
    $(document).ready(function() {
        $('#registerforms').submit(function(event) {
              event.preventDefault();

              var regData = $(this).serialize();

              $.ajax({
                  url: 'controller/registerController.php',
                  type: 'post',
                  data: regData,
                  dataType: 'json',
                  success: function(output) {
                    if (output.status === 'error') {
                         Swal.fire({
                          title: "Invalid Registration!",
                          text: "This username is already registered!",
                          icon: "error"
                        });
                    }else if(output.status === 'success'){
                        $('.form-control').val('');
                        Swal.fire({
                          title: "Register Successfully!",
                          icon: "success"
                        });
                    }
                  }
              });
        });

       $('#loginForms').submit(function(event) {
              event.preventDefault();
              var logData = $(this).serialize();

              $.ajax({
                  url: 'controller/loginController.php',
                  type: 'post',
                  data: logData,
                  dataType: 'json',
                  success: function(output) {
                    if (output.status === 'username') {
                        Swal.fire({
                          title: "Login Failed",
                          text: "Please check your username!",
                          icon: "error"
                        });
                    }else if(output.status === 'password') {
                        Swal.fire({
                          title: "Login Failed",
                          text: "Your password is wrong!",
                          icon: "error"
                        });
                    }else if (output.status === 'admin'){
                        $('.loaderFather').removeClass('d-none');
                        setTimeout(function() {
                            window.location.href = 'admin/dashboard.php';
                        }, 4900);
                    }else if (output.status === 'teller'){
                        $('.loaderFather').removeClass('d-none');
                        setTimeout(function() {
                            window.location.href = 'teller/records';
                        }, 4900);
                    }
                  }
              });
        });
    });
  </script>

</body>
</html>