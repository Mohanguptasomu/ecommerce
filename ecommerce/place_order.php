<?php
include 'deliv.php';

$user_id = $_POST['user_id'];

$sql = "INSERT INTO orders (user_id) VALUES ('$user_id')";
if ($conn->query($sql) === TRUE) {
    echo json_encode([
        "message" => "Order placed successfully",
        "order_id" => $conn->insert_id,
    ]);
} else {
    echo json_encode(["error" => "Error: " . $conn->error]);
}

$conn->close();
?>
