<?php
    define('DB_HOST', 'sql113.infinityfree.com');
    define('DB_USER', 'if0_39963739');
    define('DB_PASS', 'lkVKAGPTPAi30'); //pass falsa, .env file incluirá estas
    define('DB_NAME', 'if0_39963739_aurea_feedback_form');

$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if($conn->connect_error){
    die('Connection Failed ' . $conn->connect_error);
}
