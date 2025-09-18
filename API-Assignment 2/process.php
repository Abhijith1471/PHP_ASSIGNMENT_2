<?php
require_once "Order.php";
include "header.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST["name"];
    $email = $_POST["email"];
    $phone = $_POST["phone"];
    $size = $_POST["size"];
    $toppings = isset($_POST["toppings"]) ? $_POST["toppings"] : [];
    $crust = $_POST["crust"];

    $order = new Order();
    if ($order->saveOrder($name, $email, $phone, $size, $toppings, $crust)) {
        echo "<div class='alert alert-success mt-3'>Thank you, $name! Your order has been placed successfully.</div>";
    } else {
        echo "<div class='alert alert-danger mt-3'>There was a problem saving your order. Please try again.</div>";
    }
}

include "footer.php";
?>
