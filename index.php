
<?php
// =========================================
// Truckwiz Universal / App Link Redirector
// =========================================
// This handles deep links for Truckwiz and routes
// users to the app or fallback store pages.

$userAgent = $_SERVER['HTTP_USER_AGENT'] ?? '';
$requestUri = $_SERVER['REQUEST_URI'] ?? '/';

// ---- Truckwiz App URLs ----
$iosAppScheme = " "; //"truckwiz://navigate" . $requestUri;
// $androidIntent = "intent://navigate$requestUri#Intent;scheme=truckwiz;package=co.roadwiz.tones.truckin;end";
$androidIntent = "http://links.truckwiz.co";
// ---- Store fallback links ----
$appStoreLink = "https://apps.apple.com/us/app/truckwiz-navigation/id6499373514";
$playStoreLink = "https://play.google.com/store/apps/details?id=co.roadwiz.tones.truckin";

// ---- Routing Logic ----
if (stripos($userAgent, 'iPhone') !== false || stripos($userAgent, 'iPad') !== false) {
 // iOS Device
 header("Location: $iosAppScheme");
 echo "<html><head><meta http-equiv='refresh' content='1;url=$appStoreLink'></head>
<body><p>Opening Truckwiz app...</p></body></html>";
 exit;
}

if (stripos($userAgent, 'Android') !== false) {
 // Android Device
 header("Location: $androidIntent");
 echo "<html><head><meta http-equiv='refresh' content='1;url=$playStoreLink'></head>
<body><p>Opening Truckwiz app...</p></body></html>";
 exit;
}

// Fallback for desktop or unsupported devices
echo "<h2>Truckwiz Deep Link</h2><p>Please open this link on a mobile device with the Truckwiz app installed.</p>";
?>

