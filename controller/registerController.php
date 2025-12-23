<?php
include '../connect.php';

$fullname = mysqli_real_escape_string($conn, $_POST['fullname']);
$email = mysqli_real_escape_string($conn, $_POST['email']);
$username = mysqli_real_escape_string($conn, $_POST['username']);


if (!isset($_POST['id'])) {
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);
    $sqlSelect = "SELECT * FROM tbl_user WHERE username = '$username'";
    $selectQuery = mysqli_query($conn, $sqlSelect);

    $array = [];

    if (mysqli_num_rows($selectQuery) > 0) {
        $array['status'] = 'error';
    } else {
        $query = $conn->prepare("INSERT INTO tbl_user (email, username, password, fullname) VALUES (?, ?, ?, ?)");
        $query->bind_param("ssss", $email, $username, $password, $fullname);
        $insert = $query->execute();
        $array['status'] = 'success';
    }
}else{
    $id = mysqli_real_escape_string($conn, $_POST['id']);
    $status = mysqli_real_escape_string($conn, $_POST['status']);

    $query = $conn->prepare("UPDATE tbl_user SET fullname = ?, email = ?, username = ?, status = ? WHERE employee_id = ?");
    $query->bind_param("ssssi", $fullname, $email, $username, $status, $id);
    
    if ($query->execute()) {
        $array['status'] = 'success';
    } else {
        $array['status'] = 'error';
        $array['message'] = 'Failed to update record.';
    }
}
echo json_encode($array);
?>
