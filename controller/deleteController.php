<?php
    include '../connect.php';

    $array = [];
    $employee_id = $_POST['employee_id'];  
    $query = mysqli_query($conn, "DELETE FROM tbl_user WHERE employee_id = $employee_id");  
    if ($query) {
        $array['status'] = 'success';
    }
    echo json_encode($array);
?>