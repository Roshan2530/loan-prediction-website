<?php
// db.php
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

function db() {
  $host = "127.0.0.1";
  $user = "root";
  $pass = "";
  $name = "loan_app";
  $port = 3306;

  $conn = new mysqli($host, $user, $pass, $name, $port);
  $conn->set_charset("utf8mb4");
  return $conn;
}