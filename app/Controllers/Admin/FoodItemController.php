<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\FoodItemModel;
use App\Models\FoodCategoryModel;

class FoodItemController extends BaseController
{
    protected $foodItemModel;
    protected $foodCategoryModel;

    public function __construct()
    {
        $this->foodItemModel = new FoodItemModel();
        $this->foodCategoryModel = new FoodCategoryModel();
    }

    public function index()
    {
        // Join with category
        $this->foodItemModel->select('food_items.*, food_categories.name as category_name');
        $this->foodItemModel->join('food_categories', 'food_categories.id = food_items.category_id');
        
        $headerActions = '
        <a href="'.base_url('admin/food-items/create').'" class="inline-flex items-center gap-2 bg-primary hover:bg-red-700 text-white text-sm font-medium px-4 py-2 rounded-lg shadow shadow-primary/30 transition-all">
            <i class="fa-solid fa-plus"></i> Add New Item
        </a>
        ';

        $data = [
            'title'          => 'Food Items',
            'breadcrumbs'    => ['Food Items' => '#'],
            'header_actions' => $headerActions,
            'items'          => $this->foodItemModel->findAll()
        ];
        return view('admin/food_items/index', $data);
    }

    public function create()
    {
        $headerActions = '
        <a href="'.base_url('admin/food-items').'" class="inline-flex items-center gap-2 bg-card hover:bg-zinc-700 border border-zinc-700 text-zinc-400 text-sm font-medium px-4 py-2 rounded-lg transition-colors">
            <i class="fa-solid fa-arrow-left"></i> Back
        </a>
        ';

        $data = [
            'title'          => 'Create Food Item',
            'breadcrumbs'    => ['Food Items' => base_url('admin/food-items'), 'Create' => '#'],
            'header_actions' => $headerActions,
            'categories'     => $this->foodCategoryModel->where('is_active', 1)->findAll()
        ];
        return view('admin/food_items/create', $data);
    }

    public function store()
    {
        $rules = $this->foodItemModel->getValidationRules();
        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $image = $this->request->getFile('image');
        $imageName = null;
        if ($image && $image->isValid() && !$image->hasMoved()) {
            $imageName = $image->getRandomName();
            $image->move(FCPATH . 'uploads/food_items', $imageName);
        }

        $foodItemId = $this->foodItemModel->insert([
            'category_id' => $this->request->getPost('category_id'),
            'name' => $this->request->getPost('name'),
            'description' => $this->request->getPost('description'),
            'default_price' => $this->request->getPost('default_price'),
            'image' => $imageName,
            'is_active' => $this->request->getPost('is_active') ? 1 : 0
        ]);

        if ($foodItemId) {
            $cinemaRepo = new \App\Repositories\CinemaRepository();
            $cinemas = $cinemaRepo->getActiveCinemas();
            $foodItemCinemaModel = new \App\Models\FoodItemCinemaModel();

            $inventoryData = [];
            foreach ($cinemas as $cinema) {
                $inventoryData[] = [
                    'food_item_id'  => $foodItemId,
                    'cinema_id'     => $cinema->id,
                    'selling_price' => $this->request->getPost('default_price'),
                    'stock'         => 0,
                    'is_active'     => 0
                ];
            }

            if (!empty($inventoryData)) {
                $foodItemCinemaModel->insertBatch($inventoryData);
            }
        }

        return redirect()->to('admin/food-items')->with('success', 'Food item created successfully.');
    }

    public function edit($id)
    {
        $item = $this->foodItemModel->find($id);
        if (!$item) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $headerActions = '
        <a href="'.base_url('admin/food-items').'" class="inline-flex items-center gap-2 bg-card hover:bg-zinc-700 border border-zinc-700 text-zinc-400 text-sm font-medium px-4 py-2 rounded-lg transition-colors">
            <i class="fa-solid fa-arrow-left"></i> Back
        </a>
        ';

        $data = [
            'title'          => 'Edit Food Item',
            'breadcrumbs'    => ['Food Items' => base_url('admin/food-items'), 'Edit' => '#'],
            'header_actions' => $headerActions,
            'item'           => $item,
            'categories'     => $this->foodCategoryModel->where('is_active', 1)->findAll()
        ];
        return view('admin/food_items/edit', $data);
    }

    public function update($id)
    {
        $item = $this->foodItemModel->find($id);
        if (!$item) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $rules = [
            'category_id' => 'required|is_natural_no_zero',
            'name'        => 'required|max_length[100]',
            'default_price' => 'required|numeric'
        ];
        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $image = $this->request->getFile('image');
        $imageName = $item->image;
        if ($image && $image->isValid() && !$image->hasMoved()) {
            $imageName = $image->getRandomName();
            $image->move(FCPATH . 'uploads/food_items', $imageName);
            if ($item->image && file_exists(FCPATH . 'uploads/food_items/' . $item->image)) {
                unlink(FCPATH . 'uploads/food_items/' . $item->image);
            }
        }

        $this->foodItemModel->update($id, [
            'category_id' => $this->request->getPost('category_id'),
            'name' => $this->request->getPost('name'),
            'description' => $this->request->getPost('description'),
            'default_price' => $this->request->getPost('default_price'),
            'image' => $imageName,
            'is_active' => $this->request->getPost('is_active') ? 1 : 0
        ]);

        return redirect()->to('admin/food-items')->with('success', 'Food item updated successfully.');
    }

    public function delete($id)
    {
        $item = $this->foodItemModel->find($id);
        if ($item) {
            if ($item->image && file_exists(FCPATH . 'uploads/food_items/' . $item->image)) {
                unlink(FCPATH . 'uploads/food_items/' . $item->image);
            }
            $this->foodItemModel->delete($id);
            return redirect()->to('admin/food-items')->with('success', 'Food item deleted successfully.');
        }
        return redirect()->to('admin/food-items')->with('error', 'Food item not found.');
    }
}
