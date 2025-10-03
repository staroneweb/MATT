<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

$cafile = "C:\\xampp\\php\\extras\\ssl\\cacert.pem";
if (file_exists($cafile)) {
    echo "CA file exists at: $cafile<br>";
    if (is_readable($cafile)) {
        echo "CA file is readable!<br>";
        echo "File contents (first 100 bytes): " . substr(file_get_contents($cafile), 0, 100) . "...";
    } else {
        echo "CA file is NOT readable. Check permissions.";
    }
} else {
    echo "CA file NOT found at: $cafile";
}
?>