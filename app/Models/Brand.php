<?php

namespace App\Models;

class Brand extends Model
{
    protected $table = 'brands';
    protected $fillable = [
        'name', 'slug', 'description', 'logo_path', 'website', 'is_active'
    ];

    // Explicit property declarations
    public $id;
    public $name;
    public $slug;
    public $description;
    public $logo_path;
    public $website;
    public $is_active;
    public $created_at;
    public $updated_at;

    public function products()
    {
        return Product::where('brand_id', '=', $this->id);
    }

    public function activeProducts()
    {
        $db = $this->db;
        return $db->fetchAll(
            "SELECT * FROM products WHERE brand_id = ? AND is_active = 1",
            [$this->id]
        );
    }

    public function isActive()
    {
        return $this->is_active == 1;
    }

    public function getLogoUrl()
    {
        if (!$this->logo_path) {
            return null;
        }

        return '/uploads/brands/' . $this->logo_path;
    }

    public function hasLogo()
    {
        return !empty($this->logo_path) && file_exists(__DIR__ . '/../../public/uploads/brands/' . $this->logo_path);
    }

    public static function findBySlug($slug)
    {
        return static::first('slug', '=', $slug);
    }

    public static function getActive()
    {
        $instance = new static();
        $results = $instance->db->fetchAll(
            "SELECT * FROM brands WHERE is_active = 1 ORDER BY name"
        );

        return array_map(function($row) {
            return new static($row);
        }, $results);
    }

    public function getProductCount()
    {
        $db = $this->db;
        $result = $db->fetch(
            "SELECT COUNT(*) as count FROM products WHERE brand_id = ? AND is_active = 1",
            [$this->id]
        );
        
        return $result['count'] ?? 0;
    }
}

