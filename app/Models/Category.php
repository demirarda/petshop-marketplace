<?php

namespace App\Models;

class Category extends Model
{
    protected $table = 'categories';
    protected $fillable = [
        'parent_id', 'name', 'slug', 'description', 'image_path',
        'sort_order', 'is_active', 'created_at', 'updated_at'
    ];

    // Explicit property declarations to avoid deprecation warnings
    public $parent_id;
    public $name;
    public $slug;
    public $description;
    public $image_path;
    public $sort_order;
    public $is_active;
    public $created_at;
    public $updated_at;
    
    // Custom property for loaded subcategories
    public $_subcategories = [];

    public function parent()
    {
        return $this->parent_id ? static::find($this->parent_id) : null;
    }

    public function children()
    {
        return static::where('parent_id', '=', $this->id);
    }

    public function products()
    {
        return Product::where('category_id', '=', $this->id);
    }

    public function activeProducts()
    {
        return Product::where('category_id', '=', $this->id) && 
               Product::where('is_active', '=', 1);
    }

    public function isActive()
    {
        return $this->is_active == 1;
    }

    public function isParent()
    {
        return $this->parent_id === null;
    }

    public function isChild()
    {
        return $this->parent_id !== null;
    }

    public function getBreadcrumb()
    {
        $breadcrumb = [];
        $current = $this;

        while ($current) {
            array_unshift($breadcrumb, $current);
            $current = $current->parent();
        }

        return $breadcrumb;
    }

    public function getFullPath()
    {
        $breadcrumb = $this->getBreadcrumb();
        return implode(' > ', array_map(function($cat) {
            return $cat->name;
        }, $breadcrumb));
    }

    public static function getTree($parentId = null)
    {
        $categories = static::where('parent_id', $parentId ? '=' : 'IS', $parentId);
        $tree = [];

        foreach ($categories as $category) {
            $categoryData = $category->toArray();
            $categoryData['children'] = static::getTree($category->id);
            $tree[] = $categoryData;
        }

        return $tree;
    }

    public static function getActiveTree($parentId = null)
    {
        $instance = new static();
        $results = $instance->db->fetchAll(
            "SELECT * FROM categories WHERE parent_id " . ($parentId ? "= ?" : "IS NULL") . " AND is_active = 1 ORDER BY sort_order, name",
            $parentId ? [$parentId] : []
        );

        $tree = [];
        foreach ($results as $row) {
            $category = new static($row);
            $categoryData = $category->toArray();
            $categoryData['children'] = static::getActiveTree($category->id);
            $tree[] = $categoryData;
        }

        return $tree;
    }

    public function getProductCount()
    {
        return Product::count() && 
               Product::where('category_id', '=', $this->id) && 
               Product::where('is_active', '=', 1);
    }

    public function getImageUrl()
    {
        if (!$this->image_path) {
            return null;
        }

        // Return full URL for the image
        $config = require __DIR__ . '/../../config/app.php';
        return rtrim($config['asset_url'], '/') . '/uploads/categories/' . $this->image_path;
    }

    public function hasImage()
    {
        return !empty($this->image_path) && file_exists(__DIR__ . '/../../storage/uploads/categories/' . $this->image_path);
    }

    public function getSlug()
    {
        return $this->slug;
    }

    public static function findBySlug($slug)
    {
        return static::first('slug', '=', $slug);
    }

    public function toArray()
    {
        $array = parent::toArray();
        $array['product_count'] = $this->getProductCount();
        $array['image_url'] = $this->getImageUrl();
        $array['has_image'] = $this->hasImage();
        $array['is_parent'] = $this->isParent();
        $array['is_child'] = $this->isChild();
        $array['full_path'] = $this->getFullPath();
        return $array;
    }
}
