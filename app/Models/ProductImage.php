<?php

namespace App\Models;

class ProductImage extends Model
{
    protected $table = 'product_images';
    protected $fillable = [
        'product_id', 'path', 'alt_text', 'sort_order', 'is_primary', 'created_at'
    ];

    // Dynamic properties to avoid PHP 8.4 deprecation warnings
    public $product_id;
    public $path;
    public $alt_text;
    public $sort_order;
    public $is_primary;
    public $created_at;
    public $id;

    public function fill($attributes)
    {
        foreach ($attributes as $key => $value) {
            if (in_array($key, $this->fillable) || $key === 'id') {
                $this->attributes[$key] = $value;
                if (property_exists($this, $key)) {
                    $this->$key = $value;
                }
            }
        }
        return $this;
    }


    public function product()
    {
        return Product::find($this->product_id);
    }

    public function getUrl()
    {
        if (!$this->path) {
            return null;
        }

        // If path is already a full URL, return it as is
        if (strpos($this->path, 'http://') === 0 || strpos($this->path, 'https://') === 0) {
            return $this->path;
        }

        // Return path relative to public directory
        return '/uploads/products/' . $this->path;
    }

    public function getThumbnailUrl()
    {
        if (!$this->path) {
            return null;
        }

        $config = require __DIR__ . '/../../config/app.php';
        $pathInfo = pathinfo($this->path);
        $thumbnailPath = $pathInfo['dirname'] . '/thumb_' . $pathInfo['basename'];
        
        return rtrim($config['asset_url'], '/') . '/uploads/products/' . $thumbnailPath;
    }

    public function getFilePath()
    {
        return __DIR__ . '/../../storage/uploads/products/' . $this->path;
    }

    public function getThumbnailFilePath()
    {
        $pathInfo = pathinfo($this->path);
        $thumbnailPath = $pathInfo['dirname'] . '/thumb_' . $pathInfo['basename'];
        
        return __DIR__ . '/../../storage/uploads/products/' . $thumbnailPath;
    }

    public function exists()
    {
        return file_exists($this->getFilePath());
    }

    public function thumbnailExists()
    {
        return file_exists($this->getThumbnailFilePath());
    }

    public function isPrimary()
    {
        return $this->is_primary == 1;
    }

    public function setAsPrimary()
    {
        // Remove primary from other images of this product
        $this->db->update(
            'product_images',
            ['is_primary' => 0],
            'product_id = ? AND id != ?',
            [$this->product_id, $this->id]
        );

        // Set this image as primary
        $this->is_primary = 1;
        return $this->save();
    }

    public function delete()
    {
        // Delete physical files
        if ($this->exists()) {
            unlink($this->getFilePath());
        }

        if ($this->thumbnailExists()) {
            unlink($this->getThumbnailFilePath());
        }

        return parent::delete();
    }

    public function getAltText()
    {
        return $this->alt_text ?: $this->product()->title;
    }

    public function getFileSize()
    {
        if (!$this->exists()) {
            return 0;
        }

        return filesize($this->getFilePath());
    }

    public function getFileSizeFormatted()
    {
        $size = $this->getFileSize();
        
        if ($size < 1024) {
            return $size . ' B';
        } elseif ($size < 1024 * 1024) {
            return round($size / 1024, 2) . ' KB';
        } else {
            return round($size / (1024 * 1024), 2) . ' MB';
        }
    }

    public function getImageInfo()
    {
        if (!$this->exists()) {
            return null;
        }

        $info = getimagesize($this->getFilePath());
        
        if ($info) {
            return [
                'width' => $info[0],
                'height' => $info[1],
                'mime' => $info['mime'],
                'type' => $info[2]
            ];
        }

        return null;
    }

    public function toArray()
    {
        $array = parent::toArray();
        $array['url'] = $this->getUrl();
        $array['thumbnail_url'] = $this->getThumbnailUrl();
        $array['exists'] = $this->exists();
        $array['thumbnail_exists'] = $this->thumbnailExists();
        $array['alt_text'] = $this->getAltText();
        $array['file_size'] = $this->getFileSize();
        $array['file_size_formatted'] = $this->getFileSizeFormatted();
        $array['image_info'] = $this->getImageInfo();
        return $array;
    }
}
