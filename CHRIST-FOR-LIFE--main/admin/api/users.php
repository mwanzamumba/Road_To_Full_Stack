<?php
// Example admin API: list users (requires verified Firebase ID token)
require_once __DIR__ . '/../../includes/config.php';
require_once __DIR__ . '/../../includes/firebase.php';
require_once __DIR__ . '/../../includes/verify_id_token.php';
require_once __DIR__ . '/../../includes/check_admin.php';

header('Content-Type: application/json');
$verified = verify_id_token_or_die();
$uid = $verified->claims()->get('sub') ?? null;
ensure_admin_or_die($uid);

$fs = firestore();
$usersCollection = $fs->collection('Users');
try {
    $documents = $usersCollection->documents();
    $out = [];
    foreach ($documents as $doc) {
        $d = $doc->data();
        $d['id'] = $doc->id();
        unset($d['password']);
        $out[] = $d;
    }
    echo json_encode(['ok' => true, 'users' => $out]);
} catch (\Throwable $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Failed to read users', 'message' => $e->getMessage()]);
}
