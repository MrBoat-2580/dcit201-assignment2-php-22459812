<?php
declare(strict_types=1);

// Clement Boateng, 22459812, Question 3

interface PaymentMethod {
    public function getName(): string;
    public function getFee(float $amount): float;
}
