<?php
header('Content-Type: application/json');
require_once (__DIR__ . "/db_conn.php");
$stmt = $pdo->query("SELECT category, SUM(amount) as total FROM transactions WHERE type='expense' GROUP BY category");
$data = ['labels'=>[], 'values'=>[]];
while ($row=$stmt->fetch()){
    $data['labels'][] = $row['category'];
    $data['values'][] = $row['total'];
}
echo json_encode($data);
?>