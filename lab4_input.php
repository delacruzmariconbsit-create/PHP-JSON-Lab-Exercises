<?php

header('Content-Type: application/json');

$json = file_get_contents('php://input');

$data = json_decode($json);

if ($data) {
    echo "Username: " . $data->username . "<br>";
    echo "Password: " . $data->password;
} else {
    echo "No JSON data received.";
}

?>