<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\FoodCategoryModel;

class FoodCategoryController extends BaseController
{
    protected $foodCategoryModel;

    public function __construct()
    {
        $this->foodCategoryModel = new FoodCategoryModel();
    }

    public function index()
    {
        $headerActions = '
        <a href="'.base_url('admin/food-categories/create').'" class="inline-flex items-center gap-2 bg-primary hover:bg-red-700 text-white text-sm font-medium px-4 py-2 rounded-lg shadow shadow-primary/30 transition-all">
            <i class="fa-solid fa-plus"></i> Add New Category
        </a>
        ';

        $data = [
            'title'          => 'Food Categories',
            'breadcrumbs'    => ['Food Categories' => '#'],
            'header_actions' => $headerActions,
            'categories'     => $this->foodCategoryModel->findAll()
        ];
        return view('admin/food_categories/index', $data);
    }

    public function create()
    {
        $headerActions = '
        <a href="'.base_url('admin/food-categories').'" class="inline-flex items-center gap-2 bg-card hover:bg-zinc-700 border border-zinc-700 text-zinc-400 text-sm font-medium px-4 py-2 rounded-lg transition-colors">
            <i class="fa-solid fa-arrow-left"></i> Back
        </a>
        ';

        $data = [
            'title'          => 'Create Food Category',
            'breadcrumbs'    => ['Food Categories' => base_url('admin/food-categories'), 'Create' => '#'],
            'header_actions' => $headerActions
        ];
        return view('admin/food_categories/create', $data);
    }

    public function store()
    {
        $rules = $this->foodCategoryModel->getValidationRules();
        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $image = $this->request->getFile('image');
        $imageName = null;
        if ($image && $image->isValid() && !$image->hasMoved()) {
            $imageName = $image->getRandomName();
            $image->move(FCPATH . 'uploads/food_categories', $imageName);
        }

        $this->foodCategoryModel->insert([
            'name' => $this->request->getPost('name'),
            'description' => $this->request->getPost('description'),
            'image' => $imageName,
            'is_active' => $this->request->getPost('is_active') ? 1 : 0
        ]);

        return redirect()->to('admin/food-categories')->with('success', 'Food category created successfully.');
    }

    public function edit($id)
    {
        $category = $this->foodCategoryModel->find($id);
        if (!$category) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $headerActions = '
        <a href="'.base_url('admin/food-categories').'" class="inline-flex items-center gap-2 bg-card hover:bg-zinc-700 border border-zinc-700 text-zinc-400 text-sm font-medium px-4 py-2 rounded-lg transition-colors">
            <i class="fa-solid fa-arrow-left"></i> Back
        </a>
        ';

        $data = [
            'title'          => 'Edit Food Category',
            'breadcrumbs'    => ['Food Categories' => base_url('admin/food-categories'), 'Edit' => '#'],
            'header_actions' => $headerActions,
            'category'       => $category
        ];
        return view('admin/food_categories/edit', $data);
    }

    public function update($id)
    {
        $category = $this->foodCategoryModel->find($id);
        if (!$category) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $rules = $this->foodCategoryModel->getValidationRules();
        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $image = $this->request->getFile('image');
        $imageName = $category->image;
        if ($image && $image->isValid() && !$image->hasMoved()) {
            $imageName = $image->getRandomName();
            $image->move(FCPATH . 'uploads/food_categories', $imageName);
            // Optionally delete old image
            if ($category->image && file_exists(FCPATH . 'uploads/food_categories/' . $category->image)) {
                unlink(FCPATH . 'uploads/food_categories/' . $category->image);
            }
        }

        $this->foodCategoryModel->update($id, [
            'name' => $this->request->getPost('name'),
            'description' => $this->request->getPost('description'),
            'image' => $imageName,
            'is_active' => $this->request->getPost('is_active') ? 1 : 0
        ]);

        return redirect()->to('admin/food-categories')->with('success', 'Food category updated successfully.');
    }

    public function delete($id)
    {
        $category = $this->foodCategoryModel->find($id);
        if ($category) {
            // Delete image if exists
            if ($category->image && file_exists(FCPATH . 'uploads/food_categories/' . $category->image)) {
                unlink(FCPATH . 'uploads/food_categories/' . $category->image);
            }
            $this->foodCategoryModel->delete($id);
            return redirect()->to('admin/food-categories')->with('success', 'Food category deleted successfully.');
        }
        return redirect()->to('admin/food-categories')->with('error', 'Category not found.');
    }
}
