<?php
include 'connect.php';

if (isset($_POST['inserted']) && isset($_POST['location'])) {
    $inserted = mysqli_real_escape_string($conn, $_POST['inserted']);
    $location = mysqli_real_escape_string($conn, $_POST['location']);

    // Check if the location already exists
    $check_location = $conn->query("SELECT location FROM tbl_space WHERE location = '$location'");
    if ($check_location->num_rows > 0) {
        // Update existing record
        $sql = "UPDATE tbl_space SET slots = '$inserted' WHERE location = '$location'";
    } else {
        // Insert new record
        $sql = "INSERT INTO tbl_space (slots, location) VALUES ('$inserted','$location')";
    }

    if (mysqli_query($conn, $sql)) {
        echo "Data inserted/updated successfully";
    } else {
        echo "Error: " . $sql . "<br>" . mysqli_error($conn);
    }
} else {
    echo "Data not received";
}

mysqli_close($conn);
?>
