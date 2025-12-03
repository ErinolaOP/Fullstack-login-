<?php

$host ="localhost";
$user ="root";
$password = ""; //no password due to local setup
$database = "users_db";

//STORE DB connection object. attempts to connect using the values
$conn = new mysqli($host, $user, $password, $database);

//Check for connection errors
if($conn->connect_error){
    die("Connection failed: ". $conn->connect_error);
}

?>