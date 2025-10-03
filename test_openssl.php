<?php
if (extension_loaded('openssl')) {
    echo "OpenSSL is enabled!\n";
    echo "OpenSSL version: " . OPENSSL_VERSION_TEXT . "\n";
} else {
    echo "OpenSSL is not enabled.\n";
}
if (extension_loaded('zip')) {
    echo "Zip is enabled!\n";
    echo "Zip version: " . phpversion('zip') . "\n";
} else {
    echo "Zip is not enabled.\n";
}

$url = "https://www.example.com";
$context = stream_context_create([
    "ssl" => [
        "verify_peer" => true,
        "verify_peer_name" => true,
        "cafile" => "C:\\xampp\\php\\extras\\ssl\\cacert.pem"
    ]
]);
$response = file_get_contents($url, false, $context);
if ($response === false) {
    echo "Failed to fetch URL. Check error logs.\n";
} else {
    echo "Successfully fetched URL!\n";
}
echo "OpenSSL extension: " . (extension_loaded('openssl') ? "Enabled (Version: " . OPENSSL_VERSION_TEXT . ")" : "Not enabled") . "\n";


$ch = curl_init("https://www.example.com");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_CAINFO, "C:\\xampp\\php\\extras\\ssl\\cacert.pem");
$response = curl_exec($ch);
if ($response === false) {
    echo "cURL error: " . curl_error($ch) . "\n";
} else {
    echo "cURL request successful!\n";
}
curl_close($ch);
?>

<?php echo "<br/>-------------------------------------------------------------------------<br/>"; ?>
<?php
$context = stream_context_create([
    'ssl' => [
        'verify_peer' => true,
        'verify_peer_name' => true,
        'cafile' => 'C:\\xampp\\php\\extras\\ssl\\cacert.pem'
    ]
]);
$result = file_get_contents('https://api.github.com', false, $context);
var_dump($result);
?>