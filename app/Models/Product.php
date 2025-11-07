<?php

namespace App\Models;

class Product extends Model
{
    protected $table = 'products';
    protected $fillable = [
        'id', 'vendor_id', 'category_id', 'title', 'slug', 'description', 'short_description',
        'price', 'compare_price', 'stock', 'sku', 'weight', 'dimensions',
        'is_active', 'is_featured', 'meta_title', 'meta_description',
        'created_at', 'updated_at'
    ];

    // Explicit property declarations to avoid deprecation warnings
    public $id;
    public $vendor_id;
    public $category_id;
    public $title;
    public $slug;
    public $description;
    public $short_description;
    public $price;
    public $compare_price;
    public $stock;
    public $sku;
    public $weight;
    public $dimensions;
    public $is_active;
    public $is_featured;
    public $meta_title;
    public $meta_description;
    public $created_at;
    public $updated_at;
    
    // Custom property for loaded images (to avoid conflict with images() method)
    public $_images = [];

    public function vendor()
    {
        return Vendor::find($this->vendor_id);
    }

    public function category()
    {
        return Category::find($this->category_id);
    }

    public function images()
    {
        return ProductImage::where('product_id', '=', $this->id);
    }

    public function primaryImage()
    {
        return ProductImage::first('product_id', '=', $this->id) && 
               ProductImage::first('is_primary', '=', 1);
    }

    public function getMainImage()
    {
        // Try to get primary image first
        $db = \Core\Database::getInstance();
        $primaryImage = $db->fetch(
            "SELECT * FROM product_images WHERE product_id = ? AND is_primary = 1 LIMIT 1",
            [$this->id]
        );
        
        if ($primaryImage) {
            $image = new ProductImage($primaryImage);
            return $image->getUrl();
        }

        // If no primary image, get the first image
        $firstImage = $db->fetch(
            "SELECT * FROM product_images WHERE product_id = ? ORDER BY sort_order ASC LIMIT 1",
            [$this->id]
        );
        
        if ($firstImage) {
            $image = new ProductImage($firstImage);
            return $image->getUrl();
        }

        return null;
    }

    public function orderItems()
    {
        return OrderItem::where('product_id', '=', $this->id);
    }

    public function reviews()
    {
        return Review::where('target_type', '=', 'product') && 
               Review::where('target_id', '=', $this->id);
    }

    public function getAverageRating()
    {
        $result = $this->db->fetch(
            "SELECT AVG(rating) as average FROM reviews WHERE target_type = 'product' AND target_id = ?",
            [$this->id]
        );

        if ($result && $result['average'] !== null) {
            return round($result['average'], 1);
        }

        return 0;
    }

    public function getReviewCount()
    {
        $result = $this->db->fetch(
            "SELECT COUNT(*) as count FROM reviews WHERE target_type = 'product' AND target_id = ?",
            [$this->id]
        );

        return $result ? (int)$result['count'] : 0;
    }

    public function isActive()
    {
        return $this->is_active == 1;
    }

    public function isFeatured()
    {
        return $this->is_featured == 1;
    }

    public function isInStock()
    {
        return $this->stock > 0;
    }

    public function isOutOfStock()
    {
        return $this->stock <= 0;
    }

    public function isLowStock($threshold = 10)
    {
        return $this->stock <= $threshold && $this->stock > 0;
    }

    public function getStockStatus()
    {
        if ($this->isOutOfStock()) {
            return 'out_of_stock';
        } elseif ($this->isLowStock()) {
            return 'low_stock';
        } else {
            return 'in_stock';
        }
    }

    public function getStockStatusText()
    {
        $statuses = [
            'in_stock' => 'Stokta',
            'low_stock' => 'Az Stokta',
            'out_of_stock' => 'Stokta Yok'
        ];

        return $statuses[$this->getStockStatus()] ?? 'Bilinmiyor';
    }

    public function getStockStatusColor()
    {
        $colors = [
            'in_stock' => 'green',
            'low_stock' => 'yellow',
            'out_of_stock' => 'red'
        ];

        return $colors[$this->getStockStatus()] ?? 'gray';
    }

    public function hasDiscount()
    {
        return $this->compare_price && $this->compare_price > $this->price;
    }

    public function getDiscountPercentage()
    {
        if (!$this->hasDiscount()) {
            return 0;
        }

        return round((($this->compare_price - $this->price) / $this->compare_price) * 100);
    }

    public function getFormattedPrice()
    {
        return number_format($this->price, 2, ',', '.') . ' ₺';
    }

    public function getFormattedComparePrice()
    {
        if (!$this->compare_price) {
            return null;
        }

        return number_format($this->compare_price, 2, ',', '.') . ' ₺';
    }

    public function getPrimaryImageUrl()
    {
        $primaryImage = $this->primaryImage();
        if ($primaryImage) {
            return $primaryImage->getUrl();
        }

        // Return placeholder if no image
        return 'https://via.placeholder.com/300x300?text=No+Image';
    }

    public function getImageUrls()
    {
        $images = $this->images();
        $urls = [];

        foreach ($images as $image) {
            $urls[] = $image->getUrl();
        }

        return $urls;
    }

    public function getSlug()
    {
        return $this->slug;
    }

    public static function findBySlug($slug)
    {
        return static::first('slug', '=', $slug);
    }

    public function getDimensions()
    {
        if (!$this->dimensions) {
            return null;
        }

        $dimensions = json_decode($this->dimensions, true);
        return $dimensions;
    }

    public function setDimensions($dimensions)
    {
        $this->dimensions = json_encode($dimensions);
    }

    public function getWeightText()
    {
        if (!$this->weight) {
            return null;
        }

        if ($this->weight >= 1000) {
            return ($this->weight / 1000) . ' kg';
        } else {
            return $this->weight . ' g';
        }
    }

    public function getTotalSales()
    {
        $result = $this->db->fetch(
            "SELECT SUM(qty) as total FROM order_items WHERE product_id = ?",
            [$this->id]
        );

        return $result ? $result['total'] : 0;
    }

    public function getTotalRevenue()
    {
        $result = $this->db->fetch(
            "SELECT SUM(total) as total FROM order_items WHERE product_id = ?",
            [$this->id]
        );

        return $result ? $result['total'] : 0;
    }

    public function reduceStock($quantity)
    {
        if ($this->stock >= $quantity) {
            $this->stock -= $quantity;
            return $this->save();
        }
        return false;
    }

    public function increaseStock($quantity)
    {
        $this->stock += $quantity;
        return $this->save();
    }

    public function toArray()
    {
        $array = parent::toArray();
        $array['average_rating'] = $this->getAverageRating();
        $array['review_count'] = $this->getReviewCount();
        $array['stock_status'] = $this->getStockStatus();
        $array['stock_status_text'] = $this->getStockStatusText();
        $array['stock_status_color'] = $this->getStockStatusColor();
        $array['has_discount'] = $this->hasDiscount();
        $array['discount_percentage'] = $this->getDiscountPercentage();
        $array['formatted_price'] = $this->getFormattedPrice();
        $array['formatted_compare_price'] = $this->getFormattedComparePrice();
        $array['primary_image_url'] = $this->getPrimaryImageUrl();
        $array['image_urls'] = $this->getImageUrls();
        $array['total_sales'] = $this->getTotalSales();
        $array['total_revenue'] = $this->getTotalRevenue();
        $array['weight_text'] = $this->getWeightText();
        $array['dimensions'] = $this->getDimensions();
        return $array;
    }
}
