<?php
session_start();
require_once '../dbCon.php';

#we are going to start by openeing the file
$filename = "Appointment.txt";

//function to display file contents with label
function displayFileContent($filename, $when): void {
    echo "<h4>File Contents $when Appending:</h4>";

    if (file_exists(filename: $filename)) {
        $content = file_get_contents(filename: $filename);
        echo "<pre>$content</pre>";
    } else {
        echo "The file does not exist.<br>";
    }
}

//display contents before appending
displayFileContent(filename: $filename, when: "Before");


//append to the file
$file = fopen(filename: $filename, mode: "a");

if ($file) {
    fwrite(stream: $file, data: $newLine);
    fclose(stream: $file);
    echo "One record appended succcessfully!<br><br>";

    //display updated content
    displayFileContent(filename: $filename, when: "After");
} else {
    echo "Error! Failed to open the file.";
}


?>