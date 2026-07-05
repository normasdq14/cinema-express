<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\CinemaModel;
use App\Repositories\FoodItemRepository;
use App\Models\FoodItemCinemaModel;

class FoodInventoryController extends BaseController
{
    protected FoodItemRepository $foodItemRepo;
    protected CinemaModel $cinemaModel;
    protected FoodItemCinemaModel $inventoryModel;

    public function __construct()
    {
        $this->foodItemRepo = new FoodItemRepository();
        $this->cinemaModel = new CinemaModel();
        $this->inventoryModel = new FoodItemCinemaModel();
    }

    public function index()
    {
        $cinemas = $this->cinemaModel->findAll();
        
        $data = [
            'title' => 'Cinema Food Inventory',
            'breadcrumbs' => [
                'Cinema Inventory' => '#'
            ],
            'cinemas' => $cinemas
        ];
        
        return view('admin/food_inventory/index', $data);
    }

    public function show($cinemaId)
    {
        $cinema = $this->cinemaModel->find($cinemaId);
        if (!$cinema) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $items = $this->foodItemRepo->getMasterItemsForCinema($cinemaId);

        $data = [
            'title' => 'Inventory for ' . $cinema->name,
            'breadcrumbs' => [
                'Cinema Inventory' => base_url('admin/food-inventory'),
                $cinema->name => '#'
            ],
            'cinema' => $cinema,
            'items' => $items
        ];

        return view('admin/food_inventory/show', $data);
    }

    public function edit($foodItemId, $cinemaId)
    {
        $item = $this->inventoryModel->where('food_item_id', $foodItemId)->where('cinema_id', $cinemaId)->first();
        if (!$item) {
            // Need to initialize it from master
            $db = \Config\Database::connect();
            $master = $db->table('food_items')->where('id', $foodItemId)->get()->getRow();
            if (!$master) throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();

            $item = (object)[
                'food_item_id' => $foodItemId,
                'cinema_id' => $cinemaId,
                'selling_price' => $master->default_price,
                'stock' => 0,
                'is_active' => 0,
                'is_new' => true,
                'item_name' => $master->name
            ];
        } else {
            $db = \Config\Database::connect();
            $master = $db->table('food_items')->where('id', $foodItemId)->get()->getRow();
            $item->item_name = $master->name;
            $item->is_new = false;
        }

        $cinema = $this->cinemaModel->find($cinemaId);

        $data = [
            'title' => 'Edit Inventory',
            'breadcrumbs' => [
                'Cinema Inventory' => base_url('admin/food-inventory'),
                $cinema->name => base_url('admin/food-inventory/' . $cinema->id),
                'Edit' => '#'
            ],
            'item' => $item,
            'cinema' => $cinema
        ];

        return view('admin/food_inventory/edit', $data);
    }

    public function update($foodItemId, $cinemaId)
    {
        $rules = [
            'selling_price' => 'required|numeric',
            'stock' => 'required|is_natural'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $existing = $this->inventoryModel->where('food_item_id', $foodItemId)->where('cinema_id', $cinemaId)->first();

        $data = [
            'food_item_id' => $foodItemId,
            'cinema_id' => $cinemaId,
            'selling_price' => $this->request->getPost('selling_price'),
            'stock' => $this->request->getPost('stock'),
            'is_active' => $this->request->getPost('is_active') ? 1 : 0
        ];

        if ($existing) {
            $this->inventoryModel->update($existing->id, $data);
        } else {
            $this->inventoryModel->insert($data);
        }

        return redirect()->to("admin/food-inventory/{$cinemaId}")->with('success', 'Inventory updated successfully.');
    }
}
