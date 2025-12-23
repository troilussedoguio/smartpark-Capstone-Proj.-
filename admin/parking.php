<?php
include '../connect.php';
?>
<div id="psa">
    <h5 class="text-center pb-4">PARKING SLOT A</h5>
    <div class="row gap-2 justify-content-center m-0">
        <div class="card p-3 col-auto border-3 border-success">
            <h1 class="text-center m-auto">Empty</h1>
        </div>
<?php 
$check_location2 = $conn->query("SELECT * FROM tbl_space");

while($row = mysqli_fetch_assoc($check_location2)){
    if ($row['slots'] === 'empty' ) {
        
?>
        <div class="card p-3 col-auto border-3 border-danger">
          <img src="../upload/car.png" height="500">
        </div>
<?php }else {?>

        <div class="card p-3 col-auto border-3 border-success">
            <h1 class="text-center m-auto">Empty</h1>
        </div>
<?php 
}
}
?>
    </div>
</div>


