<?php
die;
ini_set('display_errors', 'On');
require __DIR__ . '/vendor/autoload.php';
require_once('storage.php');

$clientId = "100E46A780284FCC990178B199C40551";
$clientSecret = "hYtpYedQ2EdO5iOcwFG7AtQeNtrpZnYMqcTC_kHp_rhco40j";
$redirectUri = "http://localhost:8000/api/callback.php";

// Storage Classe uses sessions for storing token > extend to your DB of choice
$storage = new StorageClass();

$provider = new \League\OAuth2\Client\Provider\GenericProvider([
    'clientId'                => $clientId,
    'clientSecret'            => $clientSecret,
    'redirectUri'             => $redirectUri,
    'urlAuthorize'            => 'https://login.xero.com/identity/connect/authorize',
    'urlAccessToken'          => 'https://identity.xero.com/connect/token',
    'urlResourceOwnerDetails' => 'https://api.xero.com/api.xro/2.0/Organisation'
]);

// If we don't have an authorization code then get one
if (!isset($_GET['code'])) {
    echo "Something went wrong, no authorization code found";
    header("Location: index.php?error=true");
    exit();

    // Check given state against previously stored one to mitigate CSRF attack
} elseif (empty($_GET['state']) || ($_GET['state'] !== $_SESSION['oauth2state'])) {
    echo "Invalid State";
    unset($_SESSION['oauth2state']);
    exit('Invalid state');
} else {
    try {
        // Try to get an access token using the authorization code grant.
        $accessToken = $provider->getAccessToken('authorization_code', [
            'code' => $_GET['code']
        ]);

        $jwt = new XeroAPI\XeroPHP\JWTClaims();
        $jwt->setTokenId($accessToken->getValues()["id_token"]);

        $jwt->decode();

        $config = XeroAPI\XeroPHP\Configuration::getDefaultConfiguration()->setAccessToken( (string)$accessToken->getToken() );
        $identityInstance = new XeroAPI\XeroPHP\Api\IdentityApi(
            new GuzzleHttp\Client(),
            $config
        );

        // Get Array of Tenant Ids
        $result = $identityInstance->getConnections();

        // Save my token, expiration and tenant_id
        $storage->setToken(
            $accessToken->getToken(),
            $accessToken->getExpires(),
            $result[0]->getTenantId(),
            $accessToken->getRefreshToken(),
            $accessToken->getValues()["id_token"]
        );
print_r($_SESSION); die;
        header('Location: ' . './get.php');
        exit();

    } catch (\League\OAuth2\Client\Provider\Exception\IdentityProviderException $e) {
        echo "Failed!!!";
        // Failed to get the access token or user details.
        exit($e->getMessage());
    }
}
?>
