<?php
declare(strict_types=1);

// Clement Boateng, 22459812, Question 3

require_once __DIR__ . "/Network.php";
require_once __DIR__ . "/PaymentMethod.php";

class MobileMoney implements PaymentMethod {
    private Network $network;
    private string $phone;

    public function __construct(Network $network, string $phone) {
        if (strlen($phone) !== 10 || !ctype_digit($phone)) {
            throw new InvalidArgumentException("Invalid mobile money number");
        }
        if ($phone[0] !== "0") {
            throw new InvalidArgumentException("Invalid mobile money number");
        }
        $this->network = $network;
        $this->phone = $phone;
    }

    public function getName(): string {
        return $this->network->value . " Mobile Money";
    }

    public function getFee(float $amount): float {
        return round($amount * 0.01, 2);
    }
}
