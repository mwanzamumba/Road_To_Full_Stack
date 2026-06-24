<?php
require_once __DIR__ . '/firebase.php';

function is_admin_uid($uid)
{
    if (!$uid) return false;
    $fs = firestore();
    try {
        $doc = $fs->collection('Users')->document($uid)->snapshot();
        if (!$doc->exists()) return false;
        $data = $doc->data();
        return isset($data['role']) && strtolower($data['role']) === 'admin';
    } catch (\Throwable $e) {
        return false;
    }
}

function ensure_admin_or_die($uid)
{
    if (!is_admin_uid($uid)) {
        http_response_code(403);
        header('Content-Type: application/json');
        echo json_encode(['error' => 'Forbidden: admin role required']);
        exit;
    }
}
