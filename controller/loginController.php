<?php 
session_start();
include '../connect.php';


$username = mysqli_real_escape_string($conn, $_POST['username']);
$password = $_POST['password'];
$array = [];

// Use prepared statement for SELECT query
$select = $conn->prepare("SELECT * FROM tbl_user WHERE username = ?");
$select->bind_param("s", $username);
$select->execute();
$result = $select->get_result();

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();

    if (password_verify($password, $row['password'])) {
        $_SESSION['id'] = $row['employee_id'];
        $_SESSION['username'] = $row['username'];
        $_SESSION['role'] = $row['role'];
        $_SESSION['fullname'] = $row['fullname'];
        if ($_SESSION['role'] === 'admin') {
            $array['status'] = 'admin';
        } else if ($_SESSION['role'] === 'teller') {
            $stmt = $conn->prepare("INSERT INTO tbl_log (employee_id, name) VALUES (?, ?)");
            $stmt->bind_param("ss", $_SESSION['id'], $_SESSION['fullname']);
            $insert = $stmt->execute();

            if ($insert) {
                $stmt2 = $conn->prepare("UPDATE tbl_user SET `status` = 'Active' WHERE employee_id = ?");
                $stmt2->bind_param("i", $_SESSION['id']);
                $stmt2->execute(); 
                if ($stmt2) {
                    $array['status'] = 'teller';
                }
            } else {
                $array['status'] = 'error';
            }
        }
        
    } else {
        $array['status'] = 'password';
    }
} else {
    $array['status'] = 'username';
}

echo json_encode($array);
?>
