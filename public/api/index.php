<?php
die;
ini_set('display_errors', 'On');
require __DIR__ . '/vendor/autoload.php';
require_once('storage.php');


$clientId = "100E46A780284FCC990178B199C40551";
$clientSecret = "hYtpYedQ2EdO5iOcwFG7AtQeNtrpZnYMqcTC_kHp_rhco40j";
$redirectUri = "http://localhost:8000/api/callback.php";

// Storage Classe uses sessions for storing access token > extend to your DB of choice
$storage = new StorageClass();

$provider = new \League\OAuth2\Client\Provider\GenericProvider([
    'clientId'                => $clientId,
    'clientSecret'            => $clientSecret,
    'redirectUri'             => $redirectUri,
    'urlAuthorize'            => 'https://login.xero.com/identity/connect/authorize',
    'urlAccessToken'          => 'https://identity.xero.com/connect/token',
    'urlResourceOwnerDetails' => 'https://api.xero.com/api.xro/2.0/Organisation'
]);


$options = [
    'scope' => ['openid email profile offline_access assets projects accounting.settings accounting.transactions accounting.contacts accounting.journals.read accounting.reports.read accounting.attachments projects']
    // finance.accountingactivity.read finance.bankstatementsplus.read finance.cashvalidation.read finance.statements.read
];

// Fetch the authorization URL from the provider; this returns the urlAuthorize option and generates and applies any necessary parameters (e.g. state).
$authorizationUrl = $provider->getAuthorizationUrl($options);

// Get the state generated for you and store it to the session.
$_SESSION['oauth2state'] = $provider->getState();

// Redirect the user to the authorization URL.
header('Location: ' . $authorizationUrl);
exit();

?>
<html>
<head>
    <title>My App</title>
</head>
<body>
Oops! Problem redirecting .....
</body>
</html>
