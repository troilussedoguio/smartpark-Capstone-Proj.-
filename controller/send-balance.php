<?php
require_once '../connect.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require_once "../phpmailer/PHPMailer.php";
require_once "../phpmailer/SMTP.php";
require_once "../phpmailer/Exception.php";

if (isset($_POST['tnx_id'])) {
    $tnx_id = $_POST['tnx_id'];
    $response = [];

    try {
        // Prepare and execute the SQL SELECT statement
        $selectSQL = "SELECT * FROM tbl_transaction tt INNER JOIN tbl_clients tc ON tc.rfid_number = tt.rfid_number WHERE tt.tnx_id = ?";
        $selectStmt = $conn->prepare($selectSQL);
        $selectStmt->bind_param('i', $tnx_id);  // Use 's' for string parameter
        $selectStmt->execute();
        $result = $selectStmt->get_result()->fetch_assoc();

        if ($result) {
            $client_name = $result['client_name'];
            $balance = $result['balance'];
            $email = $result['email'];

            // Email user
            $mail = new PHPMailer();
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com';
            $mail->SMTPAuth = true;
            $mail->Username = "kkit8588@gmail.com";
            $mail->Password = 'aiorrgpinpteusih';
            $mail->Port = 587;
            $mail->SMTPSecure = 'tls';
            $mail->isHTML(true);
            $mail->setFrom('kkit8588@gmail.com', 'Smart Park');
            $mail->addAddress($email);
            $mail->Subject = "Here's Your Account Balance";
            $mail->Body = "
                <div style='font-size: 15px;'>
                    <div>Dear " . htmlspecialchars($client_name) . ",</div>
                    <br>
                    <div>We wanted to inform you that your balance on your RFID SmartPark account is running low.</div>
                    <br>
                    <div>Your current balance is: <b>₱" . htmlspecialchars($balance) . ".00</b></div>
                    <br>
                    <div>To avoid any inconvenience, please reload now to our office.</div>
                    <br>
                    <div>If you have any questions or need assistance, feel free to reply to this email or contact our support team at <b>kkit8588@gmail.com</b>.</div>
                    <br>
                    <div>Thank you for using SmartPark. Have a great day!</div>
                    <br>
                    <div>Best regards,</div>
                    <div>SmartPark Team</div>
                </div>";

            if ($mail->send()) {
                $response['status'] = 'success';
            } else {
                $response['status'] = 'mail_error';
                $response['message'] = $mail->ErrorInfo;
            }
        } else {
            $response['status'] = 'not_found';
            $response['message'] = 'Transaction ID not found.';
        }
    } catch (Exception $e) {
        $response['status'] = 'error';
        $response['message'] = $e->getMessage();
    }

    echo json_encode($response);
} else {
    header('Location: ../login');
    exit();
}
?>
