<?php

namespace App\Http\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\Http;

class CategoryManagement extends Component
{
    public $categories = [];
    public $categoryName = '';
    public $editingCategoryId = null;
    public $editingCategoryName = '';

    protected $rules = [
        'categoryName' => 'required|string|min:2|max:100',
        'editingCategoryName' => 'required|string|min:2|max:100',
    ];

    public function mount()
    {
        $this->loadCategories();
    }

    public function loadCategories()
    {
        try {
            $response = Http::get('https://motivation.mywebsolutions.co.in:3000/api/category');
            
            if ($response->successful()) {
                $this->categories = $response->json();
                \Log::info('Categories loaded successfully', [
                    'count' => count($this->categories)
                ]);
            } else {
                \Log::error('Failed to load categories', [
                    'status' => $response->status(),
                    'body' => $response->body()
                ]);
                $this->categories = [];
                session()->flash('error', 'Failed to load categories');
            }
        } catch (\Exception $e) {
            \Log::error('Exception loading categories', [
                'error' => $e->getMessage()
            ]);
            $this->categories = [];
            session()->flash('error', 'Error loading categories: ' . $e->getMessage());
        }
    }

    public function addCategory()
    {
        $this->validate(['categoryName' => 'required|string|min:2|max:100']);

        try {
            $response = Http::post('https://motivation.mywebsolutions.co.in:3000/api/category', [
                'category' => $this->categoryName
            ]);

            if ($response->successful()) {
                session()->flash('success', 'Category added successfully');
                $this->categoryName = '';
                $this->loadCategories();
            } else {
                session()->flash('error', 'Failed to add category: ' . $response->body());
                \Log::error('Failed to add category', [
                    'status' => $response->status(),
                    'body' => $response->body()
                ]);
            }
        } catch (\Exception $e) {
            session()->flash('error', 'Error adding category: ' . $e->getMessage());
            \Log::error('Exception adding category', [
                'error' => $e->getMessage()
            ]);
        }
    }

    public function editCategory($categoryId)
    {
        $category = collect($this->categories)->firstWhere('_id', $categoryId);
        if ($category) {
            $this->editingCategoryId = $categoryId;
            $this->editingCategoryName = $category['category'];
        }
    }

    public function updateCategory()
    {
        $this->validate(['editingCategoryName' => 'required|string|min:2|max:100']);

        try {
            $response = Http::put("https://motivation.mywebsolutions.co.in:3000/api/category/{$this->editingCategoryId}", [
                'category' => $this->editingCategoryName
            ]);

            if ($response->successful()) {
                session()->flash('success', 'Category updated successfully');
                $this->resetEditing();
                $this->loadCategories();
            } else {
                session()->flash('error', 'Failed to update category: ' . $response->body());
                \Log::error('Failed to update category', [
                    'status' => $response->status(),
                    'body' => $response->body()
                ]);
            }
        } catch (\Exception $e) {
            session()->flash('error', 'Error updating category: ' . $e->getMessage());
            \Log::error('Exception updating category', [
                'error' => $e->getMessage()
            ]);
        }
    }

    public function deleteCategory($categoryId)
    {
        // Add confirmation check
        if (!$categoryId) {
            session()->flash('error', 'Invalid category ID');
            return;
        }

        try {
            $response = Http::delete("https://motivation.mywebsolutions.co.in:3000/api/category/{$categoryId}");

            if ($response->successful()) {
                session()->flash('success', 'Category deleted successfully');
                $this->loadCategories();
            } else {
                session()->flash('error', 'Failed to delete category: ' . $response->body());
                \Log::error('Failed to delete category', [
                    'categoryId' => $categoryId,
                    'status' => $response->status(),
                    'body' => $response->body()
                ]);
            }
        } catch (\Exception $e) {
            session()->flash('error', 'Error deleting category: ' . $e->getMessage());
            \Log::error('Exception deleting category', [
                'categoryId' => $categoryId,
                'error' => $e->getMessage()
            ]);
        }
    }

    public function cancelEdit()
    {
        $this->resetEditing();
    }

    private function resetEditing()
    {
        $this->editingCategoryId = null;
        $this->editingCategoryName = '';
    }

    public function testConnection()
    {
        try {
            $response = Http::timeout(10)->get('https://motivation.mywebsolutions.co.in:3000/api/category');
            
            if ($response->successful()) {
                session()->flash('success', 'API connection successful. Found ' . count($response->json()) . ' categories.');
            } else {
                session()->flash('error', 'API connection failed. Status: ' . $response->status());
            }
        } catch (\Exception $e) {
            session()->flash('error', 'Connection error: ' . $e->getMessage());
        }
    }

    public function render()
    {
        return view('livewire.category-management', [
            'title' => 'Category Management'
        ])->layout('layouts.admin', ['title' => 'Category Management']);
    }
}
