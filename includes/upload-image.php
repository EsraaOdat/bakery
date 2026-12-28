<?php
// Check the image from the form and save it in the images folder
// If it is good:  $image is the new file name
// If it is wrong: $error has a message

$file = $_FILES["image"];

if ($file["error"] != 0 || $file["size"] > 2000000) {
  $error = "Please choose an image up to 2 MB.";
} else {
  // getimagesize reads the file itself, so the file name cannot trick us
  $info = getimagesize($file["tmp_name"]);

  if ($info && $info["mime"] == "image/jpeg") {
    $image = time() . ".jpg";
    move_uploaded_file($file["tmp_name"], "../images/" . $image);
  } elseif ($info && $info["mime"] == "image/png") {
    $image = time() . ".png";
    move_uploaded_file($file["tmp_name"], "../images/" . $image);
  } else {
    $error = "The image must be JPG or PNG.";
  }
}
