<?php
/*
File Name db.php
Dir: /inc/
Author: Hamza khan (magic.ha2001@gmail.com)
Desc: Mysql database connection
*/
// $servername = 'localhost';
// $username = 'nexlvatn_nexemsdbuser101';
// $password = '#e(XwrqYU&*r';
// $dbname = 'nexlvatn_nexemsdb101';
$servername = 'localhost';
$username = 'root';
$password = '';
$dbname = 'nexlinks';

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection Failed: " . $conn->connect_error);
}
