<?php
declare(strict_types=1);

// Clement Boateng, 22459812, Question 3

require_once __DIR__ . "/PaymentMethod.php";

class BankTransfer implements PaymentMethod {
    private string $bankName;

    public function __construct(string $bankName) {
        $this->bankName = $bankName;
    }

    public function getName(): string {
        return "Bank transfer (" . $this->bankName . ")";
    }

    public function getFee(float $amount): float {
        return 3.50;
    }
}
