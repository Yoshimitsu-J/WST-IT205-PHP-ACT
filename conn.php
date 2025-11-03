<?php
// Simple MySQL connection. Update credentials as needed.
$host = '127.0.0.1';
$user = 'root';
$pass = '';
$db   = 'Payrollrecords';

// Use exceptions for mysqli errors to avoid accidental HTML output
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
try {
    $mysqli = new mysqli($host, $user, $pass);
    if ($mysqli->connect_error) {
        throw new Exception('Connect Error (' . $mysqli->connect_errno . ') ' . $mysqli->connect_error);
    }
    if (!$mysqli->set_charset('utf8mb4')) {
        throw new Exception('Error setting charset: ' . $mysqli->error);
    }

    // Create database if not exists and select it
    $mysqli->query("CREATE DATABASE IF NOT EXISTS `" . $mysqli->real_escape_string($db) . "` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    $mysqli->select_db($db);

    // Create table if not exists
    $createTableSql = "CREATE TABLE IF NOT EXISTS myrecords (
        id INT AUTO_INCREMENT PRIMARY KEY,
        s_name VARCHAR(100) NOT NULL,
        f_name VARCHAR(100) NOT NULL,
        m_name VARCHAR(10),
        d_rate DECIMAL(10,2) NOT NULL,
        h_work DECIMAL(10,2) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    $mysqli->query($createTableSql);

    // Ensure created_at column exists (in case the table was created earlier without it)
    $dbEsc = $mysqli->real_escape_string($db);
    $resCol = $mysqli->query("SELECT COUNT(*) AS cnt FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA='".$dbEsc."' AND TABLE_NAME='myrecords' AND COLUMN_NAME='created_at'");
    $colInfo = $resCol->fetch_assoc();
    if (isset($colInfo['cnt']) && intval($colInfo['cnt']) === 0) {
        // Add column
        $mysqli->query("ALTER TABLE myrecords ADD COLUMN created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP");
    }

    return $mysqli;
} catch (Exception $e) {
    // Re-throw so callers can handle and ensure no HTML is emitted here
    throw $e;
}
?>