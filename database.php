<?php
$servername = getenv('DB_HOST');
$username = getenv('DB_USER');
$password = getenv('DB_PASSWORD');
$dbname = getenv('DB_NAME');
if ($servername === false || trim($servername) === '' || $username === false || trim($username) === '' || $dbname === false || trim($dbname) === '' || $password === false) {
    http_response_code(500);
    exit('Database configuration is missing.');
}
try {
    $connection = new mysqli($servername, $username, $password, $dbname);
    if ($connection->connect_error) {
        http_response_code(500);
        exit('Database connection failed.');
    }
    return $connection;
} catch (mysqli_sql_exception $error) {
    http_response_code(500);
    exit('Database connection failed.');
}
