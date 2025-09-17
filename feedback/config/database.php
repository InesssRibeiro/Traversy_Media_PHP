<?php
    define('DB_HOST', 'localhost');
    define('DB_USER', 'Inês');
    define('DB_PASS', '12345'); //pass falsa
    define('DB_NAME', 'php_dev');

$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if($conn->connect_error){
    die('Connection Failed ' . $conn->connect_error);
}
