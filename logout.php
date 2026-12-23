<?php
include "config.php";
session_start();
$idToken = $_SESSION['idToken'] ?? null;
if (isset($_SESSION['refreshToken'])) {
    $options = [];
    $options['headers']['content-type'] = 'application/x-www-form-urlencoded';
    $options['body'] = http_build_query(['token'=>$_SESSION['refreshToken']]);
    $request = $provider->getRequest(
        'POST',
        $appUrl. '/oauth2/revoke',
        $options
    );
    $provider->getResponse($request);
}
$_SESSION = [];
session_destroy();

// End the Authgear session too, then return to the post logout redirect URI.
$params = ['post_logout_redirect_uri' => $postLogoutRedirectUri];
if ($idToken !== null) {
    $params['id_token_hint'] = $idToken;
}
header('Location: ' . $appUrl . '/oauth2/end_session?' . http_build_query($params));
exit;
