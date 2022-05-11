<?php
function verifyPass()
{
    // For Password Validation <--- Code Starts Here
    $errors = array();

    if (!$_POST['pass']) {
        $errors['passErr'] = "Password could not be empty";
    } elseif (!preg_match("#[0-9]+#", $_POST['pass'])) {
        $errors['passErr'] = "Your Password Must Contain At Least 1 Number!";
    } elseif (!preg_match("#[A-Z]+#", $_POST['pass'])) {
        $errors['passErr'] = "Your Password Must Contain At Least 1 Capital Letter!";
    } elseif (!preg_match("#[a-z]+#", $_POST['pass'])) {
        $errors['passErr'] = "Your Password Must Contain At Least 1 Lowercase Letter!";
    } elseif (!preg_match('/[\'^£$%&*()}{@#~?><>,|=_+¬-]/', $_POST['pass'])) {
        $errors['passErr'] = "Your Password Must Contain At Least 1 Special Character !" . "<br>";
    } else if (strlen($_POST['pass']) <= 6) {
        $errors['passErr'] = "Password could not be less than 6 Characters";
    } else if (strlen($_POST['pass']) >= 15) {
        $errors['passErr'] = "Password could not be more than 15 Characters";
    }

    return $errors;
}

if (!$_GET['key']) {
    $_SESSION['note_type'] = 'error';
    $_SESSION['note_text'] = 'Error! Something goes to wrong.';

    header('Location: ../');
    die();
} else {

    $token = $_GET['key'];

    require_once('../config.php');

    $thisPage = 'Reset Password';

    $currentDate = date("Y-m-d H:i:s");

    $fetch = "SELECT usrToken,tokenExp FROM user_data WHERE usrToken = '$token' AND tokenUsed = 0";
    $isAny = $conn->query($fetch);
    if ($isAny->num_rows > 0) {
        while($row = $isAny->fetch_assoc()){

            $expire = $row['tokenExp']; //from database

            $today_time = strtotime($currentDate);
            $expire_time = strtotime($expire);

            if ($expire_time < $today_time) { 
                $_SESSION['note_type'] = 'error';
                $_SESSION['note_text'] = 'Error! Link is expired.Regenerate it.';

                header('Location: ../');
                die();
            }
        }
    } else {
        $_SESSION['note_type'] = 'error';
        $_SESSION['note_text'] = 'Ohh ! This Link already used.';

        header('Location: ../');
        die();
    }

    if (isset($_POST['submit'])) {

        $usrPass = mysqli_real_escape_string($conn, $_POST['pass']);

        $encPass = md5($usrPass);

        $errList = array();
        $errList = verifyPass();

        if (!count($errList)) {
            $sql = "UPDATE user_data SET usrPass = '$encPass', tokenUsed = 1, updatedAt = '$currentDate' WHERE usrToken = '$token'";
            if ($conn->query($sql) === TRUE) {


                $_SESSION['note_type'] = 'success';
                $_SESSION['note_text'] = 'Password updated successfully.';

                header('Location: ../');
                die();
            } else {
                $_SESSION['note_type'] = 'error';
                $_SESSION['note_text'] = 'Ohhh ! Something went wrong.';

                header('Location: ../');
                die();
            }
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

            .d-not {
                display: none;
            }

            #btn1,
            #btn2 {
                cursor: pointer;
            }

            #btn1:hover,
            #btn2:hover {
                color: blue;
            }

            #txt {
                color: orangered;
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
                        <h5 class="card-title">Reset Password Here </h5>
                        <form action="" method="POST">
                            <div class="mb-3">
                                <label class="form-label">Enter New Password</label>
                                <input type="password" class="form-control" name="pass" placeholder="New Password" id='pas' required>
                            </div>
                            <?php if (isset($errList['passErr'])) {
                                echo "<span class='text-danger'>" . $errList['passErr'] . "</span>";
                            } ?>
                            <div class="row">
                                <div class="col-6">
                                    <p class="text-left m-0" id='txt'></p>
                                </div>
                                <div class="col-6">
                                    <p class="text-end" id='btn1'>Show Password</p>
                                    <p class="text-end d-not" id='btn2'>Hide Password</p>
                                </div>
                            </div>
                            <button class="btn btn-primary" type="submit" name="submit">Reset</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <script>
            var btn1 = document.getElementById('btn1');
            var btn2 = document.getElementById('btn2');
            var txt = document.getElementById('txt');
            var pas = document.getElementById('pas');

            btn1.addEventListener("click", function() {
                if (pas.value != '') {
                    txt.innerHTML = pas.value;
                    btn1.style.display = 'none';
                    btn2.style.display = 'block';
                }
            });

            btn2.addEventListener("click", function() {
                if (pas.value != '') {
                    txt.innerHTML = '';
                    btn1.style.display = 'block';
                    btn2.style.display = 'none';
                }
            });

            pas.addEventListener("keyup", function() {
                if (btn1.style.display == 'none') {
                    txt.innerHTML = pas.value;
                }
            });
        </script>
    </body>

    </html>
<?php
}
?>