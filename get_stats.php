<?php
include_once 'db_connect.php';
$conn = db_connect();

$data = $conn->query("SELECT DATE(date_facture) as date, SUM(total) as ca 
                      FROM factures GROUP BY DATE(date_facture) ORDER BY date ASC LIMIT 7");
$result = [];
while($row = $data->fetch_assoc()) { $result[] = $row; }
header('Content-Type: application/json');
echo json_encode($result);
?>
