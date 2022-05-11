<?php
date_default_timezone_set('asia/kolkata');

$projectName = "Agri Services";

$thisPageTitle = '';

$servername = "localhost";

function getLocation(){
    echo '
    <script>

    const d = new Date();
    d.setTime(d.getTime() + (15 * 60 * 1000));
    let expires = "expires = " + d.toUTCString();

    function getCoordintes() {
        var options = {
            enableHighAccuracy: true,
            timeout: 5000,
            maximumAge: 0
        };

        function success(pos) {
            var crd = pos.coords;
            var lat = crd.latitude.toString();
            var lng = crd.longitude.toString();
            var coordinates = [lat, lng];
            getCity(coordinates);
            return;
        }

        function error(err) {
            console.warn(`ERROR(${err.code}): ${err.message}`);
        }

        navigator.geolocation.getCurrentPosition(success, error, options);
        
        
        return true;
    }

    // Step 2: Get city name
    function getCity(coordinates) {
        var xhr = new XMLHttpRequest();
        var lat = coordinates[0];
        var lng = coordinates[1];

        xhr.open("GET", "https://us1.locationiq.com/v1/reverse.php?key=pk.7b51c5796f7853fb162f94bf4e6ed6c4&lat=" +
            lat + "&lon=" + lng + "&format=json", true);
        xhr.send();
        xhr.onreadystatechange = processRequest;
        xhr.addEventListener("readystatechange", processRequest, false);

        function processRequest(e) {
            if (xhr.readyState == 4 && xhr.status == 200) {
                var response = JSON.parse(xhr.responseText);
                var city = response.address.city;
                
                document.cookie = "myCityName" + "=" + city + ";" + expires + ";";
                checkCookie();
                return;
            }
        }
    }
    
    function getCookie(cname) {
      let name = cname + "=";
      let decodedCookie = decodeURIComponent(document.cookie);
      let ca = decodedCookie.split(";");
      for(let i = 0; i <ca.length; i++) {
        let c = ca[i];
        while (c.charAt(0) == " ") {
          c = c.substring(1);
        }
        if (c.indexOf(name) == 0) {
          return c.substring(name.length, c.length);
        }
      }
      return "";
    }
    
    function checkCookie() {
      let myCityName = getCookie("myCityName");
      if (myCityName != "") {
        window.location.reload();
      } else {
        getCoordintes();
      }
    }
    
    checkCookie();
    
    </script>
    ';
}

function getUserIpAddr()
{
    if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
        //ip from share internet
        $ip = $_SERVER['HTTP_CLIENT_IP'];
    } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
        //ip pass from proxy
        $ip = $_SERVER['HTTP_X_FORWARDED_FOR'];
    } else {
        $ip = $_SERVER['REMOTE_ADDR'];
    }
    return $ip;
}

$apiKey = "495b4c597fd44fa0d2676614e9198571";

$ip = getUserIpAddr(); // your ip address here

if ($ip == '::1') {
    $username = "root";
    $password = "";
    $dbname = "online_agri_services";
} else {
    $username = "extensio_agri";
    $password = "CXfQZTpD33e27Lu";
    $dbname = "extensio_agri-services";
}

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

session_start();

// Login Code Here because header set issue came if we create cookie after html content
if (isset($_POST['usrSignin'])) {

    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $pass = mysqli_real_escape_string($conn, $_POST['pass']);

    $sql = "SELECT * FROM user_data WHERE usrEmail = '$email'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {

            if ($row['acStatus'] != 'active') {
                $_SESSION['note_type'] = 'error';
                $_SESSION['note_text'] = 'Your email is not verified. Please verify it.';
            } else if ($row['usrPass'] == md5($pass)) {
                $_SESSION['note_type'] = 'success';
                $_SESSION['note_text'] = 'Welcome  <b>' . $row['usrName'] . '</b>';

                $_SESSION['usrInfo'] = $row;

                if (!empty($_POST['remember'])) {
                    setcookie('usrInfo', $row['usrId'], time() + (86400 * 30));
                }

                header('Location: profile.php');

            } else {
                $_SESSION['note_type'] = 'error';
                $_SESSION['note_text'] = 'Password is wrong';
            }
        }
    } else {
        $_SESSION['note_type'] = 'error';
        $_SESSION['note_text'] = 'This email is not registerd with us';
    }
}

// check if user logged-in ?

$usrLoggedInId = 0;

if (isset($_COOKIE["usrInfo"])) {
    $usrLoggedInId = $_COOKIE["usrInfo"];
} elseif (isset($_SESSION["usrInfo"])) {
    $usrLoggedInId = $_SESSION["usrInfo"]["usrId"];
}


// Login Code Here because header set issue came if we create cookie after html content
if (isset($_POST['trdSignin'])) {

    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $pass = mysqli_real_escape_string($conn, $_POST['pass']);

    $sql = "SELECT * FROM treader_data WHERE trdEmail = '$email'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {

            if ($row['acStatus'] != 'active') {
                $_SESSION['note_type'] = 'error';
                $_SESSION['note_text'] = 'Your email is not verified. Please verify it.';
            } else if ($row['trdPass'] == md5($pass)) {
                $_SESSION['note_type'] = 'success';
                $_SESSION['note_text'] = 'Welcome  <b>' . $row['trdName'] . '</b>';

                $_SESSION['trdInfo'] = $row;

                if (!empty($_POST['remember'])) {
                    setcookie('trdInfo', $row['trdId'], time() + (86400 * 30));
                }

                header('Location: treaderProfile.php');

            } else {
                $_SESSION['note_type'] = 'error';
                $_SESSION['note_text'] = 'Password is wrong';
            }
        }
    } else {
        $_SESSION['note_type'] = 'error';
        $_SESSION['note_text'] = 'This email is not registerd with us';
    }
}


// check if user logged-in ?

$trdLoggedInId = 0;

if (isset($_COOKIE["trdInfo"])) {
    $trdLoggedInId = $_COOKIE["trdInfo"];
} elseif (isset($_SESSION["trdInfo"])) {
    $trdLoggedInId = $_SESSION["trdInfo"]["trdId"];
}

// Add adresss

if (isset($_POST['addAddress'])) {
    $aName = mysqli_real_escape_string($conn, $_POST['aName']);
    $aMobile = mysqli_real_escape_string($conn, $_POST['aMobile']);
    $aColony = mysqli_real_escape_string($conn, $_POST['aColony']);
    $aArea = mysqli_real_escape_string($conn, $_POST['aArea']);
    $aLandmark = mysqli_real_escape_string($conn, $_POST['aLandmark']);
    $aCity = mysqli_real_escape_string($conn, $_POST['aCity']);
    $aPincode = mysqli_real_escape_string($conn, $_POST['aPincode']);
    $aState = mysqli_real_escape_string($conn, $_POST['aState']);
    $aType = mysqli_real_escape_string($conn, $_POST['aType']);

    $currentDate = date("Y-m-d H:i:s");

    if ($aType != 'none') {
        $sql = "INSERT INTO adressbook(aName,aMobile,aColony,aArea,aLandmark,aCity,aPincode,aState,aType,usrId,createdAt)VALUES('$aName',$aMobile,'$aColony','$aArea','$aLandmark','$aCity',$aPincode,'$aState','$aType',$usrLoggedInId,'$currentDate')";
        if ($conn->query($sql) === TRUE) {
            $_SESSION['note_type'] = 'success';
            $_SESSION['note_text'] = 'Adress saved successfully. '; 
        } else {
            $_SESSION['note_type'] = 'error';
            $_SESSION['note_text'] = 'Ohhh ! Something went wrong.';
        }
    } else {
        $_SESSION['note_type'] = 'error';
        $_SESSION['note_text'] = 'Please select proper adress type.';
    }
}

// Edi adresss

if (isset($_POST['editAddress'])) {
    $aName = mysqli_real_escape_string($conn, $_POST['aName']);
    $aMobile = mysqli_real_escape_string($conn, $_POST['aMobile']);
    $aColony = mysqli_real_escape_string($conn, $_POST['aColony']);
    $aArea = mysqli_real_escape_string($conn, $_POST['aArea']);
    $aLandmark = mysqli_real_escape_string($conn, $_POST['aLandmark']);
    $aCity = mysqli_real_escape_string($conn, $_POST['aCity']);
    $aPincode = mysqli_real_escape_string($conn, $_POST['aPincode']);
    $aState = mysqli_real_escape_string($conn, $_POST['aState']);
    $aType = mysqli_real_escape_string($conn, $_POST['aType']);

    $aId = mysqli_real_escape_string($conn, $_POST['aId']);

    $currentDate = date("Y-m-d H:i:s");

    if ($aType != 'none') {
        $sql = "UPDATE adressbook SET aName = '$aName',aMobile = $aMobile,aColony = '$aColony',aArea = '$aArea',aLandmark = '$aLandmark',aCity = '$aCity',aPincode = $aPincode,aState = '$aState',aType = '$aType',updatedAt = '$currentDate' WHERE aId = $aId";

        if ($conn->query($sql) === TRUE) {
            $_SESSION['note_type'] = 'success';
            $_SESSION['note_text'] = 'Adress Updated successfully. '; 
        } else {
            $_SESSION['note_type'] = 'error';
            $_SESSION['note_text'] = 'Ohhh ! Something went wrong.';
        }
    } else {
        $_SESSION['note_type'] = 'error';
        $_SESSION['note_text'] = 'Please select proper adress type.';
    }
}