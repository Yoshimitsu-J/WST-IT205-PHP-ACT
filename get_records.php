<?php
header('Content-Type: application/json; charset=utf-8');

try {
    $mysqli = include __DIR__ . '/conn.php';
    // Get current DB name
    $result = $mysqli->query('SELECT DATABASE()');
    if (!$result) {
        throw new Exception('Could not determine current database');
    }
    $db = $mysqli->real_escape_string((string)$result->fetch_row()[0]);
    $result->free();

    // Determine if created_at column exists
    $colRes = $mysqli->query("SELECT COUNT(*) AS cnt FROM INFORMATION_SCHEMA.COLUMNS 
                             WHERE TABLE_SCHEMA='".$db."' 
                             AND TABLE_NAME='myrecords' 
                             AND COLUMN_NAME='created_at'");
    if (!$colRes) {
        throw new Exception('Could not check column existence');
    }
    
    $hasCreated = false;
    if ($colInfo = $colRes->fetch_assoc()) {
        $hasCreated = intval($colInfo['cnt']) > 0;
    }
    $colRes->free();

    $select = 'SELECT id, s_name, f_name, m_name, d_rate, h_work' . 
              ($hasCreated ? ', created_at' : '') . 
              ' FROM myrecords ORDER BY id ASC';
              
    $res = $mysqli->query($select);
    if (!$res) {
        throw new Exception('Failed to fetch records: ' . $mysqli->error);
    }

    $rows = [];
    while ($r = $res->fetch_assoc()) {
        // Cast numeric fields
        $r['d_rate'] = (float)$r['d_rate'];
        $r['h_work'] = (float)$r['h_work'];
        $rows[] = $r;
    }

    echo json_encode(['success' => true, 'data' => $rows]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>