<?php
/*$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, "https://api.github.com");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_CAINFO, "C:\\xampp\\php\\extras\\ssl\\cacert.pem");
$response = curl_exec($ch);
if ($response === false) {
    echo 'Curl error: ' . curl_error($ch);
} else {
    echo 'SSL connection successful!';
}
curl_close($ch);*/
?>
<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

$cafile = "C:\\xampp\\php\\extras\\ssl\\cacert.pem";
//$cafile = "C:\\xampp\\php\\extras\\ssl\\github_ca.pem";
//$cafile = "C:\\xampp\\php\\extras\\ssl\\DigiCertGlobalRootCA.crt.pem";

echo "Checking CA file: $cafile<br>";
echo "File exists: " . (file_exists($cafile) ? "Yes" : "No") . "<br>";
echo "File readable: " . (is_readable($cafile) ? "Yes" : "No") . "<br>";
echo "curl.cainfo: " . ini_get('curl.cainfo') . "<br>";
echo "openssl.cafile: " . ini_get('openssl.cafile') . "<br>";

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, "https://api.github.com");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_CAINFO, $cafile);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);
curl_setopt($ch, CURLOPT_VERBOSE, true);
$verbose = fopen('php://temp', 'w+');
curl_setopt($ch, CURLOPT_STDERR, $verbose);

$response = curl_exec($ch);

if ($response === false) {
    echo 'Curl error: ' . curl_error($ch) . ' (Error code: ' . curl_errno($ch) . ')<br>';
    rewind($verbose);
    echo 'Verbose output: <pre>' . htmlspecialchars(stream_get_contents($verbose)) . '</pre>';
} else {
    echo 'SSL connection successful! Response: ' . substr($response, 0, 100) . '...<br>';
}

curl_close($ch);
fclose($verbose);
?>
