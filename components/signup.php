<?php

$errList = array();

if (isset($_POST['signup'])) {
    $usrName = mysqli_real_escape_string($conn, $_POST['name']);
    $usrEmail = mysqli_real_escape_string($conn, $_POST['email']);
    $usrPass = mysqli_real_escape_string($conn, $_POST['pass']);
    $usrMobile = mysqli_real_escape_string($conn, $_POST['mobile']);

    $currentDate = date("Y-m-d H:i:s");
    $expDateUnix = strtotime("+2 days", strtotime($currentDate));
    $expDate = date("Y-m-d H:i:s", $expDateUnix);

    $errList = signupValid();
    $encPass = md5($usrPass);

    if (!count($errList)) {
        $fetch = "SELECT usrEmail,acStatus FROM user_data WHERE usrEmail = '$usrEmail' AND acStatus = 'inactive'";
        $isAny = $conn->query($fetch);
        if ($isAny->num_rows < 1) {
            $token = md5($usrEmail) . rand(10, 9999);

            $sql = "INSERT INTO user_data(usrName, usrEmail,usrMobile,usrPass, acStatus, usrToken, tokenExp, createdAt)VALUES('$usrName','$usrEmail',$usrMobile,'$encPass', 'inactive', '$token','$expDate','$currentDate')";
            if ($conn->query($sql) === TRUE) {

                $urlAdd = 'onlineagriservices.in';

                if ($ip == '::1') {
                    $urlAdd = 'localhost/agri-services';
                }

                $link = "<a href='https://" . $urlAdd . "/components/verifyAccount.php?key=" . $token . "'>Click and Verify Email</a>";

                $subject = 'Verify your account';
                $mailBody = 'Click On This Link to Verify Email ' . $link . '';
                $mailBody .= '<br/><b>Note: </b> <ul><li> This link will expire after 2 Days </li><li> This link can be used only once</li></ul> ';

                $sent = smtp_mailer($usrEmail, $subject, $mailBody);

                if ($sent == TRUE) {

                    $_SESSION['note_type'] = 'success';
                    $_SESSION['note_text'] = ' Account verification link sent on <b>Email</b>. ';
                } else {
                    $_SESSION['note_type'] = 'error';
                    $_SESSION['note_text'] = ' Your email adress is wrong. Check and try again. ';
                }
            } else {

                $_SESSION['note_type'] = 'error';
                $_SESSION['note_text'] = 'Ohhh ! Something went wrong.';
            }
        } else {

            $_SESSION['note_type'] = 'error';
            $_SESSION['note_text'] = 'You have already registered with us. Check Your email box and verify email.';
        }
    } else {
        echo '<script type="text/javascript">
            $(window).on("load", function() {
                $("#myModal2").modal("show");
              });
            </script>';
    }
}
?>

<div class="modal fade" id="myModal2" tabindex="-1" role="dialog">
    <div class="modal-dialog">
        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body modal-body-sub_agile">
                <div class="main-mailposi">
                    <span class="fa fa-envelope-o" aria-hidden="true"></span>
                </div>
                <div class="modal_body_left modal_body_left1">
                    <h3 class="agileinfo_sign">Sign Up</h3>
                    <p>
                        Come join the <?php echo $projectName ?>! Let's set up your Account.
                    </p>
                    <form action="" method="post" name="userSignup">
                        <div class="styled-input agile-styled-input-top">
                            <input type="text" placeholder="Name" name="name" required="">
                        </div>
                        <?php if (isset($errList['nameErr'])) {
                            echo "<span class='text-danger'>" . $errList['nameErr'] . "</span>";
                        } ?>
                        <div class="styled-input">
                            <input type="email" placeholder="E-mail" name="email" required="">
                        </div>
                        <?php if (isset($errList['emailErr'])) {
                            echo "<span class='text-danger'>" . $errList['emailErr'] . "</span>";
                        } ?>
                        <div class="styled-input">
                            <input type="number" placeholder="Mobile" name="mobile" minlength="10" maxlength="10" required="">
                        </div>

                        <?php if (isset($errList['mobileErr'])) {
                            echo "<span class='text-danger'>" . $errList['mobileErr'] . "</span>";
                        } ?>
                        <div class="styled-input">
                            <input type="password" placeholder="Password" name="pass" id="password1" required="">
                        </div>
                        <?php if (isset($errList['passErr'])) {
                            echo "<span class='text-danger'>" . $errList['passErr'] . "</span>";
                        } ?>
                        <div class="styled-input">
                            <input type="password" placeholder="Confirm Password" name="confPass" id="password2" required="">
                        </div>
                        <?php if (isset($errList['confPassErr'])) {
                            echo "<span class='text-danger'>" . $errList['confPassErr'] . "</span>";
                        } ?>
                        <input type="submit" name="signup" value="Sign Up">
                    </form>
                </div>
            </div>
        </div>
        <!-- //Modal content-->
    </div>
</div>