<?php
  $server_name = "localhost";
  $user_name = "root";
  $password = "";
  $db_name = "php_crud";

  // Create connection
  $conn = mysqli_connect($server_name, $user_name, $password, $db_name);

  // Check connection
  if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
  }