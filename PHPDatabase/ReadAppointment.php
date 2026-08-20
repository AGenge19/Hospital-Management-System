<?php
session_start();
require_once '../dbCon.php';

if (!file_exists(filename: "Appointment")) //check if the file exits
{
    die("File not found.");
}

$fh = fopen(filename: "Appointment", mode: "r") or die("Can't open the file.");
    $content = fread(stream: $fh, length: filesize(filename: "Appointment"));
    fclose(stream: $fh);
    echo "<pre>" . htmlspecialchars(string: $content) . "</pre>";

?>