<?php
// Admin Events CRUD API — protected by Firebase ID token and admin role
require_once __DIR__ . '/../../includes/config.php';
require_once __DIR__ . '/../../includes/firebase.php';
require_once __DIR__ . '/../../includes/verify_id_token.php';
require_once __DIR__ . '/../../includes/check_admin.php';

header('Content-Type: application/json');
$verified = verify_id_token_or_die();
$uid = $verified->claims()->get('sub') ?? null;
ensure_admin_or_die($uid);

$fs = firestore();
$collection = $fs->collection('Events');

$method = $_SERVER['REQUEST_METHOD'];

try {
    if ($method === 'GET') {
        // GET /admin/api/events.php or /admin/api/events.php?id=docId
        if (isset($_GET['id'])) {
            $doc = $collection->document($_GET['id'])->snapshot();
            if (!$doc->exists()) { http_response_code(404); echo json_encode(['error'=>'Not found']); exit; }
            echo json_encode(['ok'=>true,'event'=>$doc->data(),'id'=>$doc->id()]);
            exit;
        }
        $docs = $collection->documents();
        $out = [];
        foreach ($docs as $d) { $data = $d->data(); $data['id'] = $d->id(); $out[] = $data; }
        echo json_encode(['ok'=>true,'events'=>$out]);
        exit;
    }

    if ($method === 'POST') {
        $input = json_decode(file_get_contents('php://input'), true);
        if (!$input || empty($input['title'])) { http_response_code(400); echo json_encode(['error'=>'Invalid input']); exit; }
        $input['createdAt'] = new DateTime();
        $res = $collection->add($input);
        echo json_encode(['ok'=>true,'id'=>$res->id()]);
        exit;
    }

    if ($method === 'PUT' || $method === 'PATCH') {
        $raw = file_get_contents('php://input');
        parse_str($raw, $putVars);
        $input = json_decode($raw, true);
        $id = $_GET['id'] ?? ($putVars['id'] ?? null);
        if (!$id) { http_response_code(400); echo json_encode(['error'=>'Missing id']); exit; }
        if (!$input) { http_response_code(400); echo json_encode(['error'=>'Invalid input']); exit; }
        $collection->document($id)->set($input, ['merge' => true]);
        echo json_encode(['ok'=>true,'id'=>$id]);
        exit;
    }

    if ($method === 'DELETE') {
        $id = $_GET['id'] ?? null;
        if (!$id) { http_response_code(400); echo json_encode(['error'=>'Missing id']); exit; }
        $collection->document($id)->delete();
        echo json_encode(['ok'=>true]);
        exit;
    }

    http_response_code(405); echo json_encode(['error'=>'Method not allowed']);
} catch (\Throwable $e) {
    http_response_code(500);
    echo json_encode(['error'=>'Server error','message'=>$e->getMessage()]);
}
