<?php
class Delivery
{
    private $conn;

    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    public function allForRider($riderName)
    {
        $sql = "SELECT id, order_code, customer_name, address, phone, items, dropoff_time, status
                FROM deliveries WHERE rider_name = ? ORDER BY id";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $riderName);
        $stmt->execute();
        $result = $stmt->get_result();

        $deliveries = [];
        while ($row = $result->fetch_assoc()) {
            $deliveries[] = $row;
        }

        $stmt->close();
        return $deliveries;
    }

    public function find($id)
    {
        $sql = "SELECT id, order_code, customer_name, address, phone, items, dropoff_time, status
                FROM deliveries WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $delivery = $result->fetch_assoc();
        $stmt->close();

        return $delivery;
    }

    public function markDelivered($id)
    {
        $sql = "UPDATE deliveries SET status = ? WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $status = "Delivered";
        $stmt->bind_param("si", $status, $id);
        $stmt->execute();
        $stmt->close();
    }
}
?>
