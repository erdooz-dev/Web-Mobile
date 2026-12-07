<?php
require_once __DIR__ . '/dbConnect.php';

function returnToOrder(string $message, string $name = ''): never {
    $query = http_build_query(['error' => $message, 'customerName' => $name]);
    header('Location: orderPizza.php?' . $query);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: orderPizza.php');
    exit;
}

$customerName = trim($_POST['customerName'] ?? '');
$customerNumber = trim($_POST['customerNumber'] ?? '');

if ($customerName === '') {
    returnToOrder('Please enter your name before placing your order.', $customerName);
}
if ($customerNumber === '') {
    returnToOrder('Please enter your customer number. Your name has been kept.', $customerName);
}

$sizeCode = $_POST['pizzaSize'] ?? '';
$deliveryOption = $_POST['deliveryOption'] ?? 'Pickup';
$validSizes = ['P', 'S', 'M', 'L', 'H', 'DH'];
if (!in_array($sizeCode, $validSizes, true)) {
    returnToOrder('Please select a pizza size.', $customerName);
}
if (!in_array($deliveryOption, ['Pickup', 'Delivery'], true)) {
    returnToOrder('Please select pickup or delivery.', $customerName);
}

// Retrieve the selected pizza price from MySQL.
$pizzaStmt = $mysqli->prepare('SELECT size, price FROM pizzacost WHERE size = ?');
$pizzaStmt->bind_param('s', $sizeCode);
$pizzaStmt->execute();
$pizza = $pizzaStmt->get_result()->fetch_assoc();
if (!$pizza) {
    returnToOrder('The selected pizza size could not be found. Please try again.', $customerName);
}

$sizeLabels = [
    'P' => 'Personal Pizza', 'S' => 'Small Pizza', 'M' => 'Medium Pizza',
    'L' => 'Large Pizza', 'H' => 'Sheet Pizza', 'DH' => 'Double Sheet Pizza'
];
$pizzaCost = (float)$pizza['price'];

// For the DH database price, the provided SQL stores the double-sheet total
// (one sheet plus the second sheet at half price).
$selectedToppings = [];
$toppingCost = 0.0;
$toppingIds = $_POST['toppings'] ?? [];
if (!is_array($toppingIds)) $toppingIds = [];
$toppingIds = array_values(array_unique(array_filter(array_map('intval', $toppingIds), fn($id) => $id > 0)));

if ($toppingIds) {
    $placeholders = implode(',', array_fill(0, count($toppingIds), '?'));
    $types = str_repeat('i', count($toppingIds));
    $toppingStmt = $mysqli->prepare("SELECT ID, topping, cost FROM pizzatopping WHERE ID IN ($placeholders) ORDER BY ID");
    $toppingStmt->bind_param($types, ...$toppingIds);
    $toppingStmt->execute();
    $toppingResult = $toppingStmt->get_result();
    while ($row = $toppingResult->fetch_assoc()) {
        $row['cost'] = (float)$row['cost'];
        $selectedToppings[] = $row;
        $toppingCost += $row['cost'];
    }
}

$deliveryMiles = 0.0;
$deliveryCost = 0.0;
if ($deliveryOption === 'Delivery') {
    $deliveryMiles = filter_var($_POST['miles'] ?? null, FILTER_VALIDATE_FLOAT);
    if ($deliveryMiles === false || $deliveryMiles <= 0 || $deliveryMiles > 9) {
        returnToOrder('Delivery is available for distances greater than 0 and up to 9 miles.', $customerName);
    }
    $deliveryCost = $deliveryMiles * 2.50;
}

$subtotal = $pizzaCost + $toppingCost + $deliveryCost;
$taxRate = 0.08;
$taxAmount = $subtotal * $taxRate;
$grandTotal = $subtotal + $taxAmount;

function money(float $amount): string {
    return '$' . number_format($amount, 2);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Pizza Receipt | Exercise 06</title>
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>
<div class="page-shell">
    <main class="card receipt-card">
        <header class="site-header">
            <img class="logo" src="images/pizza-logo.svg" alt="Pizza Time logo">
            <div>
                <p class="eyebrow">Thanks for ordering</p>
                <h1>Your Pizza Receipt</h1>
                <p class="intro">Here is the cost breakdown for your order.</p>
            </div>
        </header>

        <img class="pizza-banner" src="images/pizza-illustration.svg" alt="Freshly baked pizza with pepperoni and herbs">

        <div class="receipt-layout">
            <section class="panel receipt-customer">
                <h2>Customer Details</h2>
                <p><strong>Name:</strong> <?= htmlspecialchars($customerName) ?></p>
                <p><strong>Customer Number:</strong> <?= htmlspecialchars($customerNumber) ?></p>
                <p><strong>Order Type:</strong> <?= htmlspecialchars($deliveryOption) ?></p>
                <?php if ($deliveryOption === 'Delivery'): ?>
                    <p><strong>Distance:</strong> <?= number_format($deliveryMiles, 1) ?> miles</p>
                <?php endif; ?>
            </section>

            <section class="panel">
                <h2>Order Details</h2>
                <div class="receipt-line"><span><?= htmlspecialchars($sizeLabels[$sizeCode]) ?></span><strong><?= money($pizzaCost) ?></strong></div>
                <?php if ($selectedToppings): ?>
                    <?php foreach ($selectedToppings as $topping): ?>
                        <div class="receipt-line"><span><?= htmlspecialchars($topping['topping']) ?></span><strong><?= money($topping['cost']) ?></strong></div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="helper">No additional toppings selected.</p>
                <?php endif; ?>
                <div class="receipt-line"><span>Toppings total</span><strong><?= money($toppingCost) ?></strong></div>
                <div class="receipt-line"><span>Delivery charge</span><strong><?= money($deliveryCost) ?></strong></div>
                <div class="receipt-line"><span>Subtotal</span><strong><?= money($subtotal) ?></strong></div>
                <div class="receipt-line"><span>Sales tax (8%)</span><strong><?= money($taxAmount) ?></strong></div>
                <div class="receipt-line total-line"><span>Total</span><strong><?= money($grandTotal) ?></strong></div>
            </section>
        </div>

        <div class="form-actions receipt-actions">
            <a class="button-link" href="orderPizza.php">Start Another Order</a>
            <button type="button" onclick="window.print()">Print Receipt</button>
        </div>
        <footer class="site-footer">
            <p>Created by Eric Mahat - ISTE 240 Exercise 06</p>
            <p>Thank you for choosing Pizza Time!</p>
        </footer>
    </main>
</div>
</body>
</html>
