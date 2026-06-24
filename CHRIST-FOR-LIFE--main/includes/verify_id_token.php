<?php
require_once __DIR__ . '/firebase.php';

function get_bearer_token()
{
    $headers = null;
    if (function_exists('getallheaders')) {
        $headers = getallheaders();
    }
    $authHeader = null;
    if ($headers) {
        if (isset($headers['Authorization'])) $authHeader = $headers['Authorization'];
        if (isset($headers['authorization'])) $authHeader = $headers['authorization'];
    }
    if ($authHeader && preg_match('/Bearer\s+(\S+)/i', $authHeader, $m)) {
        return $m[1];
    }
    if (isset($_COOKIE['token']) && !empty($_COOKIE['token'])) {
        return $_COOKIE['token'];
    }
    if (isset($_GET['token'])) return $_GET['token'];
    return null;
}

function verify_id_token_or_die()
{
    $idToken = get_bearer_token();
    if (!$idToken) {
        http_response_code(401);
        header('Content-Type: application/json');
        echo json_encode(['error' => 'Missing authentication token']);
        exit;
    }

    try {
        $auth = firebase_auth();
        $verifiedToken = $auth->verifyIdToken($idToken);
        return $verifiedToken;
    } catch (\Throwable $e) {
        http_response_code(401);
        header('Content-Type: application/json');
        echo json_encode(['error' => 'Invalid token', 'message' => $e->getMessage()]);
        exit;
    }
}
