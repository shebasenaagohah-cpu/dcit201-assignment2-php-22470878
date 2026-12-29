<?php
// Name: Sheba Sena Agogah
// Student ID: 22470878
// Question 2: Inheritance

declare(strict_types=1);

class Product
{
    public function __construct(
        protected string $name,
        protected float $price,
        private string $sku
    ) {
    }

    final public function getSku(): string
    {
        return $this->sku;
    }

    final public function getPrice(): float
    {
        return $this->price;
    }

    public function getSummary(): string
    {
        return "{$this->name} ({$this->sku}) - GHS " . number_format($this->price, 2);
    }

    public function applyDiscount(float $percent): void
    {
        if ($percent < 0 || $percent > 100) {
            throw new InvalidArgumentException("Discount must be from 0 to 100.");
        }
        $this->price -= $this->price * $percent / 100;
    }
}

class FoodItem extends Product
{
    public function __construct(string $name, float $price, string $sku, private string $expiryDate)
    {
        parent::__construct($name, $price, $sku);
    }

    public function isExpired(string $today): bool
    {
        return $today > $this->expiryDate;
    }

    public function getSummary(): string
    {
        return parent::getSummary() . ", expires {$this->expiryDate}";
    }
}

class ElectronicItem extends Product
{
    public function __construct(string $name, float $price, string $sku, protected int $warrantyMonths)
    {
        parent::__construct($name, $price, $sku);
    }

    public function getSummary(): string
    {
        return parent::getSummary() . ", warranty {$this->warrantyMonths} months";
    }
}

class SmartPhone extends ElectronicItem
{
    public function __construct(string $name, float $price, string $sku, int $warrantyMonths, private int $storageGb)
    {
        parent::__construct($name, $price, $sku, $warrantyMonths);
    }

    public function getSummary(): string
    {
        return parent::getSummary() . ", storage {$this->storageGb}GB";
    }
}

$rice = new FoodItem("Jasmine Rice 5kg", 120, "FD-001", "2027-06-30");
$milk = new FoodItem("Fresh Milk 1L", 18, "FD-002", "2026-12-01");
$blender = new ElectronicItem("Blender", 350, "EL-001", 12);
$phone = new SmartPhone("Galaxy A15", 2500, "PH-001", 24, 128);

foreach ([$rice, $milk, $blender, $phone] as $product) {
    echo $product->getSummary() . PHP_EOL;
}

$today = date("Y-m-d");
var_dump($rice->isExpired($today));
var_dump($milk->isExpired($today));

$phone->applyDiscount(10);
echo $phone->getSummary() . PHP_EOL;

var_dump($phone instanceof Product);
echo get_parent_class($phone) . PHP_EOL;