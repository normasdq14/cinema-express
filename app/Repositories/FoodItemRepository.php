<?php

namespace App\Repositories;

use App\Models\FoodItemModel;
use App\Models\FoodItemCinemaModel;

class FoodItemRepository extends ScopedRepository
{
    protected FoodItemModel $foodItemModel;
    protected FoodItemCinemaModel $foodItemCinemaModel;

    public function __construct()
    {
        $this->foodItemModel = new FoodItemModel();
        $this->foodItemCinemaModel = new FoodItemCinemaModel();
    }

    /**
     * Get all active food items for the active cinema
     */
    public function getActiveItems(?int $cinemaId = null)
    {
        $cinemaId = $cinemaId ?? \App\Services\CinemaContext::id();
        if (!$cinemaId) return [];
        
        $db = \Config\Database::connect();
        $builder = $db->table('food_item_cinemas fic');
        $builder->select('fi.id, fi.name, fi.description, fi.image, fi.category_id, fic.selling_price as price, fic.stock, fic.cinema_id');
        $builder->join('food_items fi', 'fi.id = fic.food_item_id');
        $builder->where('fic.cinema_id', $cinemaId);
        $builder->where('fic.is_active', 1);
        $builder->where('fi.is_active', 1);

        return $builder->get()->getResult();
    }

    /**
     * Find a specific food item with its cinema pricing and stock
     */
    public function findItem(int $foodItemId)
    {
        $cinemaId = \App\Services\CinemaContext::id();
        if (!$cinemaId) return null;
        
        $db = \Config\Database::connect();
        $builder = $db->table('food_item_cinemas fic');
        $builder->select('fi.id, fi.name, fi.description, fi.image, fi.category_id, fic.selling_price as price, fic.stock, fic.cinema_id');
        $builder->join('food_items fi', 'fi.id = fic.food_item_id');
        $builder->where('fic.food_item_id', $foodItemId);
        $builder->where('fic.cinema_id', $cinemaId);
        $builder->where('fic.is_active', 1);
        $builder->where('fi.is_active', 1);

        return $builder->get()->getRow();
    }

    /**
     * Get a specific food_item_cinemas row for locking/updating stock
     */
    public function getInventoryForUpdate(int $foodItemId, ?int $cinemaId = null)
    {
        if (!$cinemaId) {
            $cinemaId = \App\Services\CinemaContext::id();
        }
        if (!$cinemaId) return null;
        
        $db = \Config\Database::connect();
        $query = $db->query(
            "SELECT fic.id, fi.name, fic.selling_price as price, fic.stock, fic.is_active, fi.is_active as master_active 
             FROM food_item_cinemas fic 
             JOIN food_items fi ON fi.id = fic.food_item_id 
             WHERE fic.food_item_id = ? AND fic.cinema_id = ? 
             FOR UPDATE",
            [$foodItemId, $cinemaId]
        );
        return $query->getRow();
    }

    /**
     * Reduce stock
     */
    public function reduceStock(int $foodItemId, int $cinemaId, int $quantity)
    {
        $db = \Config\Database::connect();
        $builder = $db->table('food_item_cinemas');
        $builder->where('food_item_id', $foodItemId);
        $builder->where('cinema_id', $cinemaId);
        $builder->set('stock', 'stock - ' . $quantity, false);
        return $builder->update();
    }

    public function addStock(int $foodItemId, int $cinemaId, int $quantity)
    {
        $db = \Config\Database::connect();
        $builder = $db->table('food_item_cinemas');
        $builder->where('food_item_id', $foodItemId);
        $builder->where('cinema_id', $cinemaId);
        $builder->set('stock', 'stock + ' . $quantity, false);
        return $builder->update();
    }

    /**
     * Get all master items with their cinema-specific inventory data
     */
    public function getMasterItemsForCinema(int $cinemaId)
    {
        $db = \Config\Database::connect();
        $query = $db->query(
            "SELECT fi.id as food_item_id, fi.name, fi.default_price, 
                    fic.selling_price, fic.stock, fic.is_active as cinema_active 
             FROM food_items fi
             LEFT JOIN food_item_cinemas fic ON fic.food_item_id = fi.id AND fic.cinema_id = ?
             ORDER BY fi.name ASC",
            [$cinemaId]
        );
        return $query->getResult();
    }
}
