<?php include "header.php"; ?>

<form action="process.php" method="POST" class="p-4 border rounded">
    <div class="mb-3">
        <label for="name" class="form-label">Full Name</label>
        <input type="text" id="name" name="name" class="form-control" required>
    </div>

    <div class="mb-3">
        <label for="email" class="form-label">Email</label>
        <input type="email" id="email" name="email" class="form-control" required>
    </div>

    <div class="mb-3">
        <label for="phone" class="form-label">Phone</label>
        <input type="tel" id="phone" name="phone" class="form-control" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Pizza Size</label>
        <select name="size" class="form-select" required>
            <option value="">Select size</option>
            <option value="Small">Small</option>
            <option value="Medium">Medium</option>
            <option value="Large">Large</option>
        </select>
    </div>

    <div class="mb-3">
        <label class="form-label">Toppings</label><br>
        <input type="checkbox" name="toppings[]" value="Cheese"> Cheese
        <input type="checkbox" name="toppings[]" value="Pepperoni"> Pepperoni
        <input type="checkbox" name="toppings[]" value="Mushrooms"> Mushrooms
        <input type="checkbox" name="toppings[]" value="Onions"> Onions
    </div>

    <div class="mb-3">
        <label class="form-label">Crust Type</label><br>
        <input type="radio" name="crust" value="Thin" required> Thin
        <input type="radio" name="crust" value="Thick"> Thick
        <input type="radio" name="crust" value="Stuffed"> Stuffed
    </div>

    <button type="submit" class="btn btn-primary">Place Order</button>
</form>

<?php include "footer.php"; ?>
