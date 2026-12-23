<?php
include "config.php";
session_start();

// if code is set, get access token
if (isset($_GET['code'])) {
    // Reject a callback this browser did not start. The state is single use.
    $expectedState = $_SESSION['oauth2state'] ?? null;
    unset($_SESSION['oauth2state']);
    if (!is_string($_GET['state'] ?? null) || !is_string($expectedState) || !hash_equals($expectedState, $_GET['state'])) {
        http_response_code(400);
        exit('Invalid state');
    }

    $code = $_GET['code'];

    try {
        $accessToken = $provider->getAccessToken('authorization_code', [
            'code' => $code
        ]);
        $_SESSION['accessToken'] = $accessToken;
        $_SESSION['refreshToken'] = $accessToken->getRefreshToken(); //store refresh token so that you can use it later
        $_SESSION['idToken'] = $accessToken->getValues()['id_token'] ?? null; // id_token_hint for logout
    } catch (\League\OAuth2\Client\Provider\Exception\IdentityProviderException $e) {
        // Failed to get the access token or user details.
        exit($e->getMessage());
    }

    header("Location: /");
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP Demo - Home</title>
</head>

<body style="background-color: #DEDEDE">
    <div style="max-width: 650px; margin: 16px auto; background-color: #FFFFFF; padding: 16px;">
        <h3>Hello world!</h3>
        <p>This demo app shows you how to add user authentication to your app using Authgear</p>
        <p>Checkout <a href="https://docs.authgear.com">docs.authgear.com</a> to learn more about adding Authgear to your apps.</p>
        <?php
        if (isset($_SESSION['accessToken'])) {

            try {
                //if access token exists in session, attempt to fetch user info
                $storedAccessToken = $_SESSION['accessToken'];
                $refreshToken = $storedAccessToken->getRefreshToken();
                if ($storedAccessToken->hasExpired()) {

                    $newAccesstoken = $provider->getAccessToken('refresh_token', [
                        'refresh_token' => $_SESSION['refreshToken']
                    ]);

                    $_SESSION['accessToken'] = $newAccesstoken;
                    $resourceOwner = $provider->getResourceOwner($newAccesstoken);
                } else {
                    $resourceOwner = $provider->getResourceOwner($storedAccessToken);
                }

                $userInfo = $resourceOwner->toArray();

                echo "Welcome back " . $userInfo['sub']; //outputing sub because it is always present per user, unlike email/phone/username
                echo "<br/>";
                echo '<a href="logout.php">Logout</a>';
            } catch (\League\OAuth2\Client\Provider\Exception\IdentityProviderException $e) {
                // Failed to get the access token or user details.
                exit($e->getMessage());
            }
        } else { ?>
            <p><a href="login.php">Login/Signup</a></p>

        <?php
        }
        ?>
    </div>
</body>

</html>