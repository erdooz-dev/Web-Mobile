<?php
require_once __DIR__ . '/dbConnect.php';

//Load the pizza sizes and prices from the database.
$pizzaPrices = [];
$pizzaResult = $mysqli->query('SELECT size, price FROM pizzacost ORDER BY FIELD(size, "P", "S", "M", "L", "H", "DH")');
if (!$pizzaResult) {
    exit('Could not load pizza prices: ' . htmlspecialchars($mysqli->error));
}
while ($row = $pizzaResult->fetch_assoc()) {
    $pizzaPrices[$row['size']] = (float)$row['price'];
}

//Load toppings from the database.
$toppings = [];
$toppingResult = $mysqli->query('SELECT ID, topping, cost FROM pizzatopping ORDER BY ID');
if (!$toppingResult) {
    exit('Could not load toppings: ' . htmlspecialchars($mysqli->error));
}
while ($row = $toppingResult->fetch_assoc()) {
    $toppings[] = $row;
}

//SQL-backed page hit counter.
$mysqli->query("INSERT INTO page_hits (page_name, hit_count) VALUES ('Exercise 06', 1) ON DUPLICATE KEY UPDATE hit_count = hit_count + 1");
$hitResult = $mysqli->query("SELECT hit_count FROM page_hits WHERE page_name = 'Exercise 06'");
$hitCount = $hitResult ? (int)$hitResult->fetch_assoc()['hit_count'] : 0;

$customerName = trim($_GET['customerName'] ?? '');
$errorMessage = trim($_GET['error'] ?? '');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pizza Order | Exercise 06</title>
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>
<div class="page-shell">
    <main class="card">
        <header class="site-header">
            <img class="logo" src="images/pizza-logo.svg" alt="Pizza Time logo">
            <div>
                <p class="eyebrow">Fresh from the oven</p>
                <h1>Build Your Pizza</h1>
                <p class="intro">Choose your size, add your favorite toppings, and place your order.</p>
            </div>
        </header>

        <img class="pizza-banner" src="images/pizza-illustration.svg" alt="Freshly baked pizza with pepperoni and herbs">

        <?php if ($errorMessage !== ''): ?>
            <p class="alert" role="alert"><?= htmlspecialchars($errorMessage) ?></p>
        <?php endif; ?>

        <form action="pizzaReceipt.php" method="post" class="order-form">
            <section class="panel customer-panel">
                <h2>Customer Information</h2>
                <div class="field-row">
                    <div class="field">
                        <label for="customerName">Customer Name</label>
                        <input type="text" id="customerName" name="customerName" value="<?= htmlspecialchars($customerName) ?>" maxlength="80" autocomplete="name">
                    </div>
                    <div class="field">
                        <label for="customerNumber">Customer Number</label>
                        <input type="text" id="customerNumber" name="customerNumber" maxlength="30" inputmode="numeric">
                    </div>
                </div>
            </section>

            <div class="form-columns">
                <section class="panel">
                    <h2>1. Choose Your Pizza Size</h2>
                    <p class="helper">Select one size.</p>
                    <div class="choice-list">
                        <?php
                        $sizeLabels = [
                            'P' => 'Personal Pizza', 'S' => 'Small Pizza', 'M' => 'Medium Pizza',
                            'L' => 'Large Pizza', 'H' => 'Sheet Pizza',
                            'DH' => 'Double Sheet Pizza (second sheet is half price)'
                        ];
                        foreach ($sizeLabels as $code => $label):
                            if (!isset($pizzaPrices[$code])) continue;
                        ?>
                            <label class="choice">
                                <input type="radio" name="pizzaSize" value="<?= htmlspecialchars($code) ?>">
                                <span><?= htmlspecialchars($label) ?></span>
                                <strong><?= '$' . number_format($pizzaPrices[$code], 2) ?></strong>
                            </label>
                        <?php endforeach; ?>
                    </div>
                </section>

                <section class="panel">
                    <h2>2. Choose Your Toppings</h2>
                    <p class="helper">Select as many as you like. Prices come from the database.</p>
                    <div class="choice-list topping-list">
                        <?php foreach ($toppings as $topping): ?>
                            <label class="choice">
                                <input type="checkbox" name="toppings[]" value="<?= (int)$topping['ID'] ?>">
                                <span><?= htmlspecialchars($topping['topping']) ?></span>
                                <strong><?= '$' . number_format((float)$topping['cost'], 2) ?></strong>
                            </label>
                        <?php endforeach; ?>
                    </div>
                </section>
            </div>

            <section class="panel">
                <h2>3. Pickup or Delivery?</h2>
                <div class="delivery-options">
                    <label class="choice"><input type="radio" name="deliveryOption" value="Pickup" checked onchange="toggleMiles()"><span>Customer Pick Up</span></label>
                    <label class="choice"><input type="radio" name="deliveryOption" value="Delivery" onchange="toggleMiles()"><span>Delivery</span></label>
                </div>
                <div class="field miles-field" id="milesField" hidden>
                    <label for="miles">Delivery Distance (miles, maximum 9)</label>
                    <input type="number" id="miles" name="miles" min="0.1" max="9" step="0.1" placeholder="Enter miles">
                    <p class="helper">Delivery costs $2.50 per mile.</p>
                </div>
            </section>

            <div class="form-actions">
                <button type="submit">Place My Order</button>
            </div>
        </form>

        <footer class="site-footer">
            <p>Created by Eric Mahat - ISTE 240 Exercise 06</p>
            <p>Page visits: <?= number_format($hitCount) ?></p>
        </footer>
    </main>
</div>
<script>
function toggleMiles() {
    const deliverySelected = document.querySelector('input[name="deliveryOption"][value="Delivery"]').checked;
    const milesField = document.getElementById('milesField');
    const milesInput = document.getElementById('miles');
    milesField.hidden = !deliverySelected;
    milesInput.disabled = !deliverySelected;
    if (!deliverySelected) milesInput.value = '';
}
toggleMiles();
</script>
</body>
</html>
