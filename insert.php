<?php
include 'connect.php';

        $uid = '3047d0cf';
        $rfid_number = '2';
        date_default_timezone_set('Asia/Singapore');

        // Use prepared statement to check if UID exists in tbl_rfid
        $checkSql = "SELECT *, t.status as s
                        FROM tbl_transaction t 
                        INNER JOIN tbl_clients c ON c.rfid_number = t.rfid_number 
                        WHERE t.rfid_number = ? 
                        ORDER BY t.tnx_id DESC LIMIT 1";
        $checkStmt = $conn->prepare($checkSql);
        $checkStmt->bind_param('s', $uid);
        $checkStmt->execute();
        $result = $checkStmt->get_result();
        $row = $result->fetch_assoc();
        if ($row) {
            $tnx_id = $row['tnx_id'];
            $clients_id = $row['clients_id'];
            if ($row['s'] === 'out' && $rfid_number === '2') {

                    $time_in = date("F j, Y - h:i A");
                    $insertSql = "INSERT INTO tbl_parking_history (clients_id, time_in) VALUES (?, ?)";
                    $insertStmt = $conn->prepare($insertSql);
                    $insertStmt->bind_param('ss', $clients_id, $time_in);

                    if ($insertStmt->execute()) {
                        if ($row['balance'] > 50 && $row['vehicle_type'] === 'Car') {
                            $current_balance = $row['balance'] - 50;
                            // Update the status of the last inserted UID to 'expired'
                            $updateSql = "UPDATE tbl_transaction SET balance = ?, status = 'parked' WHERE tnx_id = ?";
                            $updateStmt = $conn->prepare($updateSql);
                            $updateStmt->bind_param('ii', $current_balance, $tnx_id);
                            if ($updateStmt->execute()) {
                                echo "in";
                            } else {
                                echo "not found";
                            }
                            $updateStmt->close();
                        }else if ($row['balance'] > 30 && $row['vehicle_type'] === 'Motor') {
                            $current_balance = $row['balance'] - 30;
                            // Update the status of the last inserted UID to 'expired'
                            $updateSql = "UPDATE tbl_transaction SET balance = ?, status = 'parked' WHERE tnx_id = ?";
                            $updateStmt = $conn->prepare($updateSql);
                            $updateStmt->bind_param('ii', $current_balance, $tnx_id);
                            if ($updateStmt->execute()) {
                                echo "in";
                            } else {
                                echo "not found";
                            }
                            $updateStmt->close();
                        }else {
                            echo "No Balance";
                        }
                    } else {
                        echo "Error inserting UID: " . $conn->error;
                    }
            }else if ($row['s'] === 'parked' && $rfid_number === '3') {
                    $timeout = date('H:i:s');
                    $time_out = date("F j, Y - h:i A");
                    // Update the status of the last inserted UID to 'expired'
                    $updateSql = "UPDATE tbl_transaction SET status = 'out', time_out = ? WHERE tnx_id = ?";
                    $updateStmt = $conn->prepare($updateSql);
                    $updateStmt->bind_param('si', $timeout, $tnx_id);
                    if ($updateStmt->execute()) {
                        $updateSql = "UPDATE tbl_transaction SET updates = 'valid' WHERE tnx_id = ?";
                        $updateStmt = $conn->prepare($updateSql);
                        $updateStmt->bind_param('i', $tnx_id);
                        if ($updateStmt->execute()) {

                            // Use prepared statement to check if UID exists in tbl_rfid
                            $checkSql = "SELECT * FROM tbl_parking_history WHERE clients_id = ? ORDER BY ph_id DESC";
                            $checkStmt = $conn->prepare($checkSql);
                            $checkStmt->bind_param('i', $clients_id);
                            $checkStmt->execute();
                            $result = $checkStmt->get_result();
                            if ($row = $result->fetch_assoc()) {
                                $ph_id = $row['ph_id'];
                                $updateSql4 = "UPDATE tbl_parking_history SET time_out = ? WHERE ph_id = ?";
                                $updateStmt4 = $conn->prepare($updateSql4);
                                $updateStmt4->bind_param('si', $time_out, $ph_id);
                                if ($updateStmt4->execute()) {
                                    echo "out";
                                }
                            };
                        } else {
                            echo "not found";
                        }
                    }
            }else{
                echo "may na select pero walang row";
            }
        }else{
            echo "no selected";
        }
        $checkStmt->close();
    
?>
