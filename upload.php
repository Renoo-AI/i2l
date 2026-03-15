<?php

$uploadDir = "files/";

if (!file_exists($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}

$chars = "abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789";
$name = substr(str_shuffle($chars), 0, 6);

$ext = pathinfo($_FILES["file"]["name"], PATHINFO_EXTENSION);

$filename = $name . "." . $ext;

$target = $uploadDir . $filename;

if (move_uploaded_file($_FILES["file"]["tmp_name"], $target)) {

    echo "https://ticktok.ct.ws/files/" . $filename;

} else {

    http_response_code(500);
    echo "Upload failed";

}

?>
