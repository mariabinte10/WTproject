<?php
require_once __DIR__ . "/db.php";
require_once __DIR__ . "/models/Delivery.php";

$deliveryModel = new Delivery($conn);

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $deliveryId = (int) ($_POST["delivery_id"] ?? 0);
    $delivery = $deliveryModel->find($deliveryId);

    if ($delivery && $delivery["status"] !== "Delivered") {
        $deliveryModel->markDelivered($deliveryId);
    }

    header("Location: delivery_details.php?id=" . $deliveryId);
    exit;
}

$deliveryId = (int) ($_GET["id"] ?? 0);
$delivery = $deliveryModel->find($deliveryId);

if (!$delivery) {
    echo "Delivery not found. <a href=\"index.php\">Back to queue</a>";
    exit;
}

require __DIR__ . "/views/confirm_delivery.php";
?>
