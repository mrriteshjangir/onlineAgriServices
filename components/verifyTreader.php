<?php
if (!$_GET['key']) {
    $_SESSION['note_type'] = 'error';
    $_SESSION['note_text'] = 'Danger! Your something goes to wrong.';

    header('Location: ../');
    die();
} else {

    require_once('../config.php');
    
    $token = $_GET['key'];

    $fetchAc = "SELECT * FROM treader_data WHERE trdToken = '$token' AND tokenUsed = 0";
    $isAnyAc = $conn->query($fetchAc);
    if ($isAnyAc->num_rows > 0) {
        while ($row = $isAnyAc->fetch_assoc()) {

            $currentDate = date('Y-m-d H:i:s');

            $expire = $row['tokenExp']; //from database

            $today_time = strtotime($currentDate);
            $expire_time = strtotime($expire);

            if ($row['email_verified_at'] == NULL) {
                if ($expire_time > $today_time) {
                    mysqli_query($conn, "UPDATE treader_data SET email_verified_at ='" . $currentDate . "', tokenUsed = 1, acStatus = 'active' WHERE trdToken = '$token'");

                    $_SESSION['note_type'] = 'success';
                    $_SESSION['note_text'] = 'Congratulations! Your email is verified.';

                    header('Location: ../');
                    die();
                } else {
                    $_SESSION['note_type'] = 'error';
                    $_SESSION['note_text'] = 'This link is expired';

                    header('Location: ../');
                    die();
                }
            } else {

                $_SESSION['note_type'] = 'warning';
                $_SESSION['note_text'] = 'This account is already verified ';

                header('Location: ../');
                die();
            }
        }
    } else {

        $_SESSION['note_type'] = 'error';
        $_SESSION['note_text'] = 'This link is already used.';

        header('Location: ../');
        die();
    }
}
