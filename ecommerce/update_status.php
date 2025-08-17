<?php
include 'deliv.php';

$order_id = $_POST['order_id'];
$status = $_POST['status'];

$sql = "UPDATE orders SET status='$status' WHERE id=$order_id";
if ($conn->query($sql) === TRUE) {
    echo json_encode(["message" => "Order status updated"]);
} else {
    echo json_encode(["error" => "Error: " . $conn->error]);
}

$conn->close();
?>
