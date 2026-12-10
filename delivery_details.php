<?php
require_once __DIR__ . "/db.php";
require_once __DIR__ . "/models/Delivery.php";

$deliveryModel = new Delivery($conn);
$deliveryId = (int) ($_GET["id"] ?? 0);
$delivery = $deliveryModel->find($deliveryId);

if (!$delivery) {
    echo "Delivery not found. <a href=\"index.php\">Back to queue</a>";
    exit;
}

require __DIR__ . "/views/delivery_details.php";
?>
