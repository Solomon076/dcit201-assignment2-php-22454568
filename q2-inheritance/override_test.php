<?php
declare(strict_types=1);
// Name: Solomon Mawuli Otsyina | Student ID: 22454568 | Question 2 (override experiment)
require_once __DIR__ . '/Products.php';

class BadFoodItem extends FoodItem
{
    public function getSku(): string
    {
        return 'HACKED';
    }
}