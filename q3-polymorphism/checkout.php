<?php
declare(strict_types=1);

// Clement Boateng, 22459812, Question 3

require_once __DIR__ . "/PaymentMethod.php";

function checkout(PaymentMethod $method, float $amount): string {
    $fee = $method->getFee($amount);
    $total = $amount + $fee;
    $name = $method->getName();
    $amountText = number_format($amount, 2);
    $feeText = number_format($fee, 2);
    $totalText = number_format($total, 2);
    return "Amount: GHS " . $amountText . ", Method: " . $name .
        ", Fee: GHS " . $feeText . ", Total: GHS " . $totalText;
}
