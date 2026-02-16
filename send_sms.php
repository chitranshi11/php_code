<?php
$mobile = $_GET['mobile'];
$message = $_GET['message'];

$apiKey = "ZUbk78tSdTa4YWs5V60PLeNJ2KRjgpDOQ9yCfx1GinMozrBFHwVyrMXG2DHE8jmR5b7elvJIdxiTFh6Q";

$url = "https://www.fast2sms.com/dev/bulkV2";

$data = [
    "route" => "q",
    "message" => $message,
    "language" => "english",
    "numbers" => $mobile,
];

$curl = curl_init();

curl_setopt_array($curl, [
    CURLOPT_URL => $url,
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST => true,
    CURLOPT_POSTFIELDS => json_encode($data),
    CURLOPT_HTTPHEADER => [
        "authorization: $apiKey",
        "content-type: application/json"
    ],
]);

$response = curl_exec($curl);
curl_close($curl);

echo "SMS Sent";
?>
