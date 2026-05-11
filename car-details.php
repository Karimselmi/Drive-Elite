<?php
include("config/db.php");

$id = $_GET['id'];
$result = $conn->query("SELECT * FROM cars WHERE id=$id");
$car = $result->fetch_assoc();
?>

<h2><?= $car['name'] ?></h2>
<img src="assets/images/<?= $car['image'] ?>" width="300">
<p>Brand: <?= $car['brand'] ?></p>
<p>Price: <?= $car['price_per_day'] ?> DT/day</p>

<form action="reserve.php" method="POST">
    <input type="hidden" name="car_id" value="<?= $car['id'] ?>">
    Start Date: <input type="date" name="start_date"><br>
    End Date: <input type="date" name="end_date"><br>
    <button type="submit">Reserve</button>
</form>