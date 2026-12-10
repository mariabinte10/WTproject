<?php
require_once __DIR__ . "/db.php";
require_once __DIR__ . "/models/Delivery.php";

$riderName = "Shihab Rider";
$deliveryModel = new Delivery($conn);
$deliveries = $deliveryModel->allForRider($riderName);

require __DIR__ . "/views/delivery_queue.php";
?>
