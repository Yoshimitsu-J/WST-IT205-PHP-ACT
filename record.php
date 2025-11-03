<?php
// Accept POST JSON or form-encoded data, compute payroll, save to DB, and return JSON result
header('Content-Type: application/json');

// Include connection
try {
    $mysqli = include __DIR__ . '/conn.php';

        $input = null;
    // Read raw input and decode if JSON, otherwise use $_POST
    $raw = file_get_contents('php://input');
    if ($raw) {
        $decoded = json_decode($raw, true);
        if (json_last_error() === JSON_ERROR_NONE) {
            $input = $decoded;
        }
    }
    if (!$input) {
        $input = $_POST;
    }

    if (!$input) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'No input provided']);
        exit;
    }

    $surname = trim($input['surname'] ?? '');
    $firstname = trim($input['firstname'] ?? '');
    $middlename = trim($input['middlename'] ?? '');
    $rate = floatval($input['rate'] ?? 0);
    $days = floatval($input['daysWorked'] ?? ($input['days'] ?? 0));

    // Validate input lengths and format
    if (strlen($surname) > 100 || strlen($firstname) > 100 || strlen($middlename) > 10) {
        http_response_code(422);
        echo json_encode(['success' => false, 'message' => 'Name fields exceed maximum length']);
        exit;
    }

    // Validate name format (letters, spaces, hyphens, periods, and apostrophes)
    if (!preg_match("/^[A-Za-z\s\-\.']+$/", $surname) || !preg_match("/^[A-Za-z\s\-\.']+$/", $firstname) || 
        ($middlename !== '' && !preg_match("/^[A-Za-z\s\-\.']+$/", $middlename))) {
        http_response_code(422);
        echo json_encode(['success' => false, 'message' => 'Names can only contain letters, spaces, hyphens, periods, and apostrophes']);
        exit;
    }

if ($surname === '' || $firstname === '' || $rate <= 0 || $days <= 0) {
    http_response_code(422);
    echo json_encode(['success' => false, 'message' => 'Invalid input']);
    exit;
}

$gross = $rate * $days;
$sss = $gross * 0.05;
$pagibig = $gross * 0.03;
$philhealth = $gross * 0.02;
$tax = $gross * 0.05;
$totalDeduction = $sss + $pagibig + $philhealth + $tax;
$net = $gross - $totalDeduction;

    $stmt = $mysqli->prepare("INSERT INTO myrecords (s_name, f_name, m_name, d_rate, h_work) VALUES (?, ?, ?, ?, ?)");
    if (!$stmt) {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => $mysqli->error]);
        exit;
    }
    $stmt->bind_param('sssdd', $surname, $firstname, $middlename, $rate, $days);
    $ok = $stmt->execute();

    if ($ok) {
        // Return computed payroll values along with insert id
        echo json_encode([
            'success' => true,
            'id' => $stmt->insert_id,
            'gross' => $gross,
            'totalDeduction' => $totalDeduction,
            'net' => $net
        ]);
    } else {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => $stmt->error]);
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}

?>