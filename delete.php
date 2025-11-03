<?php
header('Content-Type: application/json; charset=utf-8');

try {
    $mysqli = include __DIR__ . '/conn.php';

    // Accept JSON body or form-encoded POST
    $body = json_decode(file_get_contents('php://input'), true);
    $id = null;
    if (is_array($body) && isset($body['id'])) {
        $id = (int)$body['id'];
    } elseif (isset($_POST['id'])) {
        $id = (int)$_POST['id'];
    }

    if (empty($id) || $id <= 0) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Missing or invalid id']);
        exit;
    }

    $stmt = $mysqli->prepare('DELETE FROM myrecords WHERE id = ?');
    if ($stmt === false) {
        throw new Exception('Prepare failed: ' . $mysqli->error);
    }
    $stmt->bind_param('i', $id);
    $stmt->execute();

    if ($stmt->affected_rows > 0) {
        echo json_encode(['success' => true, 'deletedId' => $id]);
    } else {
        http_response_code(404);
        echo json_encode(['success' => false, 'message' => 'Record not found']);
    }

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}

?>
