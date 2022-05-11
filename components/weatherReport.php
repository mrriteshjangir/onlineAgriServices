<?php

if (!isset($_COOKIE['myCityName'])) {
    getLocation();
} else {
    $myCityName = '';

    $pizza = explode(' ', $_COOKIE['myCityName']);
    foreach ($pizza as $piece) {
        if ($piece != 'City') {
            $myCityName .= $piece;
        }
    }
}


function WeatherUrl($url)
{
    $cn = curl_init();
    curl_setopt($cn, CURLOPT_RETURNTRANSFER, 1);
    curl_setopt($cn, CURLOPT_URL, $url);    // get the contents using url
    $weatherdata = curl_exec($cn); // execute the curl request
    curl_close($cn); //close the cURL
    return $weatherdata;
}

$url = "http://api.openweathermap.org/data/2.5/weather?q=" . $myCityName . "&lang=en&units=metric&APPID=" . $apiKey;

$response = WeatherUrl($url);

$data = json_decode($response);

$currentTime = time();

?>

<div class="modal fade" id="myModalWedth" tabindex="-1" role="dialog">
    <div class="modal-dialog">
        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-body modal-body-sub_agile">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <?php
                if ($data->cod != '404') {
                ?>
                    <br>
                    <div class="row bg-primary p-t-b">
                        <div class="col-xs-4 text-left"><?php echo date("F d", $currentTime); ?></div>
                        <div class="col-xs-4 text-center"><?php echo date("l", $currentTime); ?></div>
                        <div class="col-xs-4 text-right"><?php echo date("g:i A", $currentTime); ?></div>
                    </div>
                    <div class="row">
                        <div class="col-xs-6 text-left text-primary">
                            <h4 class="mt-3">
                                <?php echo ucwords($data->weather[0]->description); ?>
                            </h4>

                            <div class="bigText">
                                <?php $gt = explode('.', $data->main->feels_like);
                                echo $gt[0]; ?><sup> &deg;</sup>
                            </div>

                            <div>Humidity: <?php echo $data->main->humidity; ?> %</div>
                            <div>Wind: <?php echo $data->wind->speed; ?> km/h</div>
                        </div>
                        <div class="col-xs-6 text-left">
                            <img class="cludeImg" src="http://openweathermap.org/img/w/<?php echo $data->weather[0]->icon; ?>.png" />
                        </div>
                    </div>

                    <div class="row bg-primary text-center mt-3 p-t-b">
                        <?php echo $data->name; ?>
                    </div>
                    <div class="row" style="margin-top: 5px;cursor:pointer">
                        <a class="text-decoration-none text-danger" onclick="setCity()">Not from <span class="bg-danger" style="padding:0 5px 0 5px;border-radius:5px;font-weight: bold;"><?php echo $data->name; ?></span> city ?</a>
                    </div>
                <?php
                } else {
                    echo '
                    <div class="row">
                        <div class="col-md-3 text-center">
                            <div style="padding:10px;border-radius:5px;background:#ccffcc">
                                <img src="dist/images/oops.png" alt="opps not found" style="width:100px" />
                            </div>
                        </div>
                        <div class="col-md-9">
                            <h4 class="text-danger mt-2">
                                Wrong ! <span class="bg-danger" style="padding:0 5px 0 5px;border-radius:5px;font-weight: bold;">' . $myCityName . '</span> is not a valid city name.
                            </h4>
                            <<a class="text-decoration-none mt-2" style="cursor:pointer" onclick="setCity()">Enter city name again ?</a>
                        </div>
                        
                    </div>';
                }
                ?>
            </div>
        </div>
    </div>
    <!-- //Modal content-->
</div>

<script>
    const windowPrompt = window.prompt;

    function setCity() {
        const city = windowPrompt(
            'Enter your current city name :-'
        );
        console.log(`user entered: ${city}`);

        document.cookie = "myCityName" + "=" + city + ";" + expires + ";";

        location.reload();
    }
</script>