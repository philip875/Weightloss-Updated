<?php

namespace App\Repositories\Interfaces;

interface DiscountRepositoryInterface
{
    public function getAllDiscounts($filters = []);
    public function getDiscountById($id);
    public function getDiscountByCode($code);
    public function createDiscount(array $data);
    public function updateDiscount($id, array $data);
    public function deleteDiscount($id);
    public function toggleStatus($id);
    public function validateDiscount($code, $orderAmount);
    public function applyDiscountToOrder($code, $orderAmount, $items = []);
    public function getFirstOrderDiscount($userId);

}
