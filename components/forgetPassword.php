<?php

require_once('../config.php');

$thisPage = 'Forget Password';

if (isset($_POST['submit'])) {

    $usrEmail = mysqli_real_escape_string($conn, $_POST['email']);

    $fetch = "SELECT usrEmail,acStatus FROM user_data WHERE usrEmail = '$usrEmail' AND acStatus = 'active'";
    $isAny = $conn->query($fetch);
    if ($isAny->num_rows > 0) {
        $token = md5($usrEmail) . rand(10, 9999);
        $currentDate = date("Y-m-d H:i:s");
        $expDateUnix = strtotime("+15 minutes", strtotime($currentDate));
        $expDate = date("Y-m-d H:i:s", $expDateUnix);

        $sql = "UPDATE user_data SET usrToken = '$token', tokenExp = '$expDate', tokenUsed = 0 WHERE usrEmail = '" . $usrEmail . "'";
        if ($conn->query($sql) === TRUE) {

            $urlAdd = 'onlineagriservices.in';

            if ($ip == '::1') {
                $urlAdd = 'localhost/agri-services';
            }

            $link = "<a href='https://" . $urlAdd . "/components/resetPassword.php?key=" . $token . "'> Click and Reset Password </a>";

            $subject = 'Reset your password';
            $mailBody = 'Click On This Link to Reset Password ' . $link . '';
            $mailBody .= '<br/><b>Note: </b> <ul><li> This link will expire after 15 Mins </li><li> This link can be used only once</li></ul> ';

            $sent = smtp_mailer($usrEmail, $subject, $mailBody);

            if ($sent == TRUE) {

                $_SESSION['note_type'] = 'success';
                $_SESSION['note_text'] = 'Reset password link sent on <b>Email</b>.';

                header('Location: ../');
                die();
            } else {
                $_SESSION['note_type'] = 'error';
                $_SESSION['note_text'] = 'Your email adress is wrong.Check and try again.';

                header('Location: ../');
                die();
            }
        } else {
            $_SESSION['note_type'] = 'error';
            $_SESSION['note_text'] = 'Ohhh ! Something went wrong.';

            header('Location: ../');
            die();
        }
    } else {
        $_SESSION['note_type'] = 'warning';
        $_SESSION['note_text'] = $usrEmail . ' is not registerd with us';

        header('Location: ../');
        die();
    }
}
?>
<!doctype html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">

    <title><?php echo $thisPage; ?></title>

    <style>
        body {
            height: 100vh;
            background-image: url('https://images.pexels.com/photos/207247/pexels-photo-207247.jpeg?auto=compress&cs=tinysrgb&h=1080&w=1920');
        }

        .container {
            height: 100%;
        }

        .logo {
            background-color: whitesmoke;
            padding: 10px 3px;
            margin-bottom: -30px;
            z-index: 1;
        }
    </style>

</head>

<body>
    <div class="container d-flex flex-column align-items-center justify-content-center">
        <img src="../dist/images/logo.png" class="rounded-circle logo" alt="...">
        <div class="col-lg-4">
            <div class="card text-dark bg-light p-2">
                <!-- <h5 class="card-header">Reset your password</h5> -->
                <div class="card-body">
                    <h5 class="card-title">Forget Password</h5>
                    <form action="" method="POST">
                        <div class="mb-3">
                            <label for="exampleFormControlInput1" class="form-label">Email address</label>
                            <input type="email" class="form-control" id="exampleFormControlInput1" name="email" placeholder="name@example.com" required>
                        </div>
                        <button class="btn btn-primary" type="submit" name="submit">Send Reset Link</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>

</html>