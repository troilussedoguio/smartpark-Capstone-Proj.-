<?php
include 'connect.php';

        $checkSql = "SELECT * FROM tbl_transaction WHERE updates = 'valid' ORDER BY tnx_id DESC";
        $checkStmt = $conn->prepare($checkSql);
        $checkStmt->execute();
        $result = $checkStmt->get_result();
        $row = $result->fetch_assoc();
        
        if ($row['updates'] === 'valid') {
            $tnx_id = $row['tnx_id'];
                $updateSql = "UPDATE tbl_transaction SET updates = 'invalid' WHERE tnx_id = ?";
                $updateStmt = $conn->prepare($updateSql);
                $updateStmt->bind_param('i', $tnx_id);
                if ($updateStmt->execute()) {
                    echo $row['updates'];
                } else {
                    echo "not found";
                }
        }else{
            echo $row['updates'];
        }

?>
