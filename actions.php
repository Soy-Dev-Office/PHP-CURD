<?php
include("config.php");

if(isset($_POST["save-card"]) && $_FILES["files"]["size"][0] > 0) {

  $title = $_POST["title"];
  $description = $_POST["description"];

  $sql = "INSERT INTO cards (title, description) VALUES ('$title', '$description')";
  mysqli_query($conn, $sql);
  $card_id = mysqli_insert_id($conn);

  $path_names = uploads($_FILES["files"]); // ['name.png', 'name.jpen', 'name.pne']
  foreach($path_names as $path_name){
    $sql = "INSERT INTO images (path_name, card_id) VALUES ('$path_name', $card_id)";
    mysqli_query($conn, $sql);
  }

  mysqli_close($conn);

  echo "<div class='toast theme-success show position-fixed bottom-0 m-3 z-toast' 
    role='alert' aria-live='assertive' aria-atomic='true'>
    <div class='toast-header'>
      <strong class='me-auto'>Bootstrap</strong>
      <small>11 mins ago</small>
      <button 
        type='button' 
        class='btn-close' 
        data-bs-dismiss='toast' 
        aria-label='Close'>
      </button>
    </div>
    <div class='toast-body'>
      Create successfully!
    </div>
  </div>";
}

if(isset($_POST["update-card"])) {

  $id = $_POST["id"];
  $title = $_POST["title"];
  $description = $_POST["description"];

  $sql = "UPDATE cards SET title='$title', description='$description' WHERE id=$id";
  mysqli_query($conn, $sql); 

  $images_id = $_POST["images_id"] ?? [];
  $array_id = $images_id ? join(',', $images_id) : "''";

  $sql = "DELETE FROM images
          WHERE card_id = $id
          AND id NOT IN ($array_id)";

  mysqli_query($conn, $sql);

  if($_FILES["files"]["size"][0] > 0) {
    $path_names = uploads($_FILES["files"]);
    foreach($path_names as $path_name){
      $sql = "INSERT INTO images (path_name, card_id) VALUES ('$path_name', $id)";
      mysqli_query($conn, $sql);
    }
  }
  
  mysqli_close($conn);
  echo "<div class='toast theme-success show position-fixed bottom-0 m-3 z-toast' 
    role='alert' aria-live='assertive' aria-atomic='true'>
    <div class='toast-header'>
      <strong class='me-auto'>Bootstrap</strong>
      <small>11 mins ago</small>
      <button 
        type='button' 
        class='btn-close' 
        data-bs-dismiss='toast' 
        aria-label='Close'>
      </button>
    </div>
    <div class='toast-body'>
      Update successfully!
    </div>
  </div>";
}

if(isset($_GET["delete-card"])) {

  $id = $_GET["delete-card"];
  $sql = "DELETE FROM cards WHERE id = $id";

  mysqli_query($conn, $sql);
  mysqli_close($conn);
  
  echo "<div class='toast theme-success show position-fixed bottom-0 m-3 z-toast' 
    role='alert' aria-live='assertive' aria-atomic='true'>
    <div class='toast-header'>
      <strong class='me-auto'>Bootstrap</strong>
      <small>11 mins ago</small>
      <button 
        type='button' 
        class='btn-close' 
        data-bs-dismiss='toast' 
        aria-label='Close'>
      </button>
    </div>
    <div class='toast-body'>
      Update successfully!
    </div>
  </div>";
}

function uploads(mixed $files) {

  $path_names = [];
  $uploadDir = "uploads/";
  $allowedMimeTypes = ["image/jpeg", "image/png"];
  $maxFileSize = 10 * 1024 * 1024; // 10 MB

  // Create upload directory if it doesn"t exist
  if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0755, true);
  }

  // Loop through each uploaded file
  foreach ($files["tmp_name"] as $key => $tmpName) {
    $error = $files["error"][$key];
    $fileSize = $files["size"][$key];
    $originalName = $files["name"][$key];

    // 1. Check for upload errors
    if ($error !== UPLOAD_ERR_OK) {
      echo "Error uploading {$originalName} (Code: {$error})<br>";
      continue;
    }

    // 2. Validate file size
    if ($fileSize > $maxFileSize) {
      echo "Error: {$originalName} exceeds the 10MB limit.<br>";
      continue;
    }

    // 3. Validate true MIME type (never trust $_FILES["files"]["type"])
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mimeType = $finfo->file($tmpName);
    if (!in_array($mimeType, $allowedMimeTypes, true)) {
      echo "Error: {$originalName} has an invalid file type.<br>";
      continue;
    }

    // 4. Generate a safe, unique filename to prevent overwrites & path traversal
    $extension = pathinfo($originalName, PATHINFO_EXTENSION);
    $random_name = "file_".bin2hex(random_bytes(16)).".".strtolower($extension);
    $destination = $uploadDir . $random_name;

    // 5. Move file from temporary directory to destination
    if (move_uploaded_file($tmpName, $destination)) {
      $path_names[] = $destination;
    } else {
      echo "Failed to save {$originalName}.<br>";
    }
  }

  return $path_names;
}