<?php
declare(strict_types=1);

// Clement Boateng, 22459812, Question 3

require_once __DIR__ . "/PaymentMethod.php";

class CardPayment implements PaymentMethod {
    private string $cardNumber;

    public function __construct(string $cardNumber) {
        $this->cardNumber = $cardNumber;
    }

    public function getName(): string {
        $lastFour = substr($this->cardNumber, -4);
        return "Card ending " . $lastFour;
    }

    public function getFee(float $amount): float {
        return round($amount * 0.025, 2);
    }
}
