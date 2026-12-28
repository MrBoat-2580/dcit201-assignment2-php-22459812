<?php
declare(strict_types=1);

// Clement Boateng, 22459812, Question 2

class Product {
    public function __construct(protected string $name, protected float $price, private string $sku) {
        if (!is_finite($price) || $price < 0) {
            throw new InvalidArgumentException("Invalid price");
        }
    }

    final public function getSku(): string {
        return $this->sku;
    }

    public function getPrice(): float {
        return $this->price;
    }

    public function getSummary(): string {
        $formattedPrice = number_format($this->price, 2, ".", "");
        return $this->name . " (" . $this->sku . ") - GHS " . $formattedPrice;
    }

    public function applyDiscount(float $percent): void {
        if (!is_finite($percent) || $percent < 0 || $percent > 100) {
            throw new InvalidArgumentException("Invalid discount");
        }
        $discount = $this->price * $percent / 100;
        $this->price = round($this->price - $discount, 2);
    }
}
