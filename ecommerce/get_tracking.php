<?php
include 'deliv.php';

$order_id = $_GET['order_id'];

$sql = "SELECT * FROM orders WHERE id=$order_id";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    echo json_encode([
        "location" => [
            "lat" => $row['latitude'],
            "lng" => $row['longitude']
        ],
        "status" => $row['status']
    ]);
} else {
    echo json_encode(["error" => "Order not found"]);
}

$conn->close();
?>
