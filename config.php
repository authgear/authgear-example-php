<?php
require 'vendor/autoload.php';

$dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
$dotenv->load();

$appUrl = $_ENV["APP_URL"];
$clientID = $_ENV["CLIENT_ID"];
$clientSecret = $_ENV["CLIENT_SECRET"];
$redirectUri = $_ENV["REDIRECT_URI"];
$postLogoutRedirectUri = $_ENV["POST_LOGOUT_REDIRECT_URI"];

$provider = new \League\OAuth2\Client\Provider\GenericProvider([
    'clientId'                => $clientID,    // The client ID assigned to you by the provider
    'clientSecret'            => $clientSecret,    // The client password assigned to you by the provider
    'redirectUri'             => $redirectUri,
    'urlAuthorize'            => $appUrl.'/oauth2/authorize',
    'urlAccessToken'          => $appUrl.'/oauth2/token',
    'urlResourceOwnerDetails' => $appUrl.'/oauth2/userinfo',
    'scopes' => 'openid offline_access'
]);
?>