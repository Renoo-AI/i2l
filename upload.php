<?php

/* Upload folder */
$uploadDir = "files/";

/* Create folder if it doesn't exist */
if (!file_exists($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}

/* Check file exists */
if (!isset($_FILES["file"])) {
    http_response_code(400);
    echo "No file uploaded";
    exit;
}

$file = $_FILES["file"];

/* Maximum size (100MB) */
$maxSize = 100 * 1024 * 1024;

if ($file["size"] > $maxSize) {
    http_response_code(400);
    echo "File too large";
    exit;
}

/* Allowed extensions (media, docs, code, archives) */
$allowed = [
"png","jpg","jpeg","gif","webp",
"mp4","webm","mkv","mov",
"mp3","wav","flac","ogg",
"pdf","doc","docx",
"xls","xlsx",
"ppt","pptx",
"zip","rar","7z","tar","gz",
"txt","json","xml","csv",
"py","lua","js","html","css",
"md","yaml","yml"
];

$ext = strtolower(pathinfo($file["name"], PATHINFO_EXTENSION));

if (!in_array($ext, $allowed)) {
    http_response_code(400);
    echo "File type not allowed";
    exit;
}

/* Generate random filename */
$chars = "abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789";
$name = substr(str_shuffle($chars), 0, 10);

$filename = $name . "." . $ext;
$target = $uploadDir . $filename;

/* Move uploaded file */
if (move_uploaded_file($file["tmp_name"], $target)) {

    /* Return the file URL */
    echo "https://ticktok.ct.ws/files/" . $filename;

} else {

    http_response_code(500);
    echo "Upload failed";
}

?>
