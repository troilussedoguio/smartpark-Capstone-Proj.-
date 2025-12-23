<?php
include 'connect.php'; // Include your database connection file
//update status
if (isset($_POST['id'])) {
  $updateSql = $conn->prepare("UPDATE tbl_rfid SET status = 'expired' WHERE status IS NULL");
  $updateSql->execute();
}

//delete all record yesterday up
$oneDayAgo = date('Y-m-d', strtotime('-1 day'));
$sqldelete = $conn->query("DELETE FROM tbl_rfid WHERE created_at < '$oneDayAgo'");


//display rfid
$checkSql = "SELECT * FROM tbl_rfid WHERE status IS NULL ORDER BY rfid_id DESC LIMIT 1";
$result = mysqli_query($conn, $checkSql);
if ($row = mysqli_fetch_assoc($result)) {
  if ($row) {
    echo $row['rfid_number'];
  } else {
    echo "";
  }
}
?>
