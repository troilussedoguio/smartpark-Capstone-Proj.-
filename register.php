<?php
session_start();
include 'connect.php';

if (isset($_SESSION['role'])) {
  if ($_SESSION['role'] != 'admin') {
      header('location: login');
   } 
}
?>

<?php include 'header.php';?>
   
<div class="d-flex justify-content-center align-items-center" style="min-height: 100vh;">
   <div class="row shadow-lg bg-white rounded flex-column-reverse flex-lg-row mx-3 mx-lg-0">
      <form id="registerforms" class="col-sm-12 col-lg-7 p-5 px-lg-4 d-flex flex-column justify-content-center bg-white">
            <h4 class="text-center mb-4 fw-bold">REGISTER NEW TELLER</h4>

            <div class="input-group mb-3">
              <input type="email" class="form-control" name="email" placeholder="Email" required>
              <span class="input-group-text">
                 <span class="fas fa-solid fa-envelope py-2 fs-5"></span>
              </span>
              <input type="text" class="form-control" name="fullname" placeholder="Full Name">
            </div>

            <div class="input-group mb-3">
                <input type="text" class="form-control" name="username" placeholder="Username" required>
                <div class="input-group-append">
                    <div class="py-2 px-3 fs-5 border">
                        <span class="fas fa-solid fa-user"></span>
                    </div>
                </div>
            </div>
            <div class="input-group mb-4">
                <input type="password" class="form-control" name="password" placeholder="Password" required>
                <div class="input-group-append">
                    <div class="py-2 px-3 fs-5 border">
                        <span class="fas fa-lock"></span>
                    </div>
                </div>
            </div>
            <input type="submit" class="btn btn-warning fw-bold shadow" value="REGISTER">
      </form>
      <div class="col-sm-12 col-lg-5 d-none d-lg-block px-0">
         <img src="upload/logo.png" class="rounded-end"  height="440" style="width: auto;">
      </div>
   </div>
</div>



   

<?php include 'footer.php' ?>
