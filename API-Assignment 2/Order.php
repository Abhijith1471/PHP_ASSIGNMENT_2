<?php
require_once "db.php";

class Order {
    private $db;

    public function __construct() {
        $this->db = new Database();
    }

    public function saveOrder($name, $email, $phone, $size, $toppings, $crust) {
        $stmt = $this->db->conn->prepare(
            "INSERT INTO orders (customer_name, email, phone, pizza_size, toppings, crust_type) VALUES (?, ?, ?, ?, ?, ?)"
        );
        $toppingsString = implode(", ", $toppings);

        $stmt->bind_param("ssssss", $name, $email, $phone, $size, $toppingsString, $crust);
        return $stmt->execute();
    }
}
?>
