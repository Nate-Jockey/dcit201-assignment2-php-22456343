<?php

require_once "Network.php";
require_once "PaymentMethod.php";
require_once "MobileMoney.php";
require_once "CardPayment.php";
require_once "CashPayment.php";
require_once "BankTransfer.php";

// Checkout function
function checkout(PaymentMethod $method, float $amount): string
{
    $fee = $method->getFee($amount);
    $total = $amount + $fee;

    return sprintf(
        "Payment Method: %s<br>Amount: GHS %.2f<br>Fee: GHS %.2f<br>Total: GHS %.2f<br>",
        $method->getName(),
        $amount,
        $fee,
        $total
    );
}

// Creating payment objects
$payments = [
    new MobileMoney(Network::MTN, "0241234567"),
    new CardPayment("1234567890123456"),
    new CashPayment(),
    new BankTransfer("GCB Bank")
];

$amount = 200.00;
$totalFees = 0.00;

echo "<h2>Checkout Payment Methods</h2>";

foreach ($payments as $payment) {

    echo "<h3>" . $payment->getName() . "</h3>";

    echo checkout($payment, $amount);

    $totalFees += $payment->getFee($amount);

    echo "<hr>";
}

echo "<h3>Total of All Fees</h3>";

echo "GHS " . number_format($totalFees, 2);

// Testing invalid mobile money number
echo "<h3>Invalid Mobile Money Test</h3>";

try {

    $invalidPayment = new MobileMoney(
        Network::MTN,
        "123456"
    );

    echo "Invalid phone number accepted.";

} catch (InvalidArgumentException $e) {

    echo "Invalid phone number rejected: " . $e->getMessage();
}
