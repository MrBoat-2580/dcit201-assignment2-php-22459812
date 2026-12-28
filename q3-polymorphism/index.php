<?php
declare(strict_types=1);

// Clement Boateng, 22459812, Question 3

require_once __DIR__ . "/MobileMoney.php";
require_once __DIR__ . "/CardPayment.php";
require_once __DIR__ . "/CashPayment.php";
require_once __DIR__ . "/BankTransfer.php";
require_once __DIR__ . "/checkout.php";

$payments = [
    new MobileMoney(Network::MTN, '0244123456'),
    new CardPayment('4111111111111234'),
    new CashPayment(),
    new BankTransfer('GCB Bank')
];

$totalFees = 0;


foreach ($payments as $payment) {
    echo checkout($payment, 200) . "\n";
    $totalFees = $totalFees + $payment->getFee(200);
}

echo "Total fees: GHS " . number_format($totalFees, 2) . "\n";

try {
    $wrong = new MobileMoney(Network::MTN, '12345');
} catch (InvalidArgumentException $e) {
    echo "Rejected: " . $e->getMessage() . "\n";
}