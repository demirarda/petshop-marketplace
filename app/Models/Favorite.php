<?php

namespace App\Models;

class Favorite extends Model
{
    protected $table = 'favorites';
    protected $fillable = [
        'user_id', 'item_type', 'item_id'
    ];

    public function user()
    {
        return User::find($this->user_id);
    }

    public function getItem()
    {
        switch ($this->item_type) {
            case 'product':
                return Product::find($this->item_id);
            case 'vendor':
                return Vendor::find($this->item_id);
            case 'vet':
                return Vet::find($this->item_id);
            default:
                return null;
        }
    }

    public function getItemName()
    {
        $item = $this->getItem();
        if (!$item) {
            return 'Silinmiş öğe';
        }

        switch ($this->item_type) {
            case 'product':
                return $item->title;
            case 'vendor':
                return $item->business_name;
            case 'vet':
                return $item->clinic_name;
            default:
                return 'Bilinmeyen';
        }
    }

    public function getItemUrl()
    {
        switch ($this->item_type) {
            case 'product':
                return '/products/' . $this->item_id;
            case 'vendor':
                return '/vendors/' . $this->item_id;
            case 'vet':
                return '/vets/' . $this->item_id;
            default:
                return '#';
        }
    }

    public function getItemImage()
    {
        $item = $this->getItem();
        if (!$item) {
            return null;
        }

        switch ($this->item_type) {
            case 'product':
                $image = ProductImage::first('product_id', '=', $this->item_id);
                return $image ? $image->image_url : null;
            case 'vendor':
                return $item->logo_url;
            case 'vet':
                return $item->photo_url;
            default:
                return null;
        }
    }

    public static function addToFavorites($userId, $itemType, $itemId)
    {
        // Check if already favorited
        $existing = static::first('user_id', '=', $userId)
                          ->where('item_type', '=', $itemType)
                          ->where('item_id', '=', $itemId);

        if ($existing) {
            return false; // Already favorited
        }

        $favorite = new static([
            'user_id' => $userId,
            'item_type' => $itemType,
            'item_id' => $itemId
        ]);

        return $favorite->save();
    }

    public static function removeFromFavorites($userId, $itemType, $itemId)
    {
        $favorite = static::first('user_id', '=', $userId)
                          ->where('item_type', '=', $itemType)
                          ->where('item_id', '=', $itemId);

        if ($favorite) {
            return $favorite->delete();
        }

        return false;
    }

    public static function isFavorited($userId, $itemType, $itemId)
    {
        $favorite = static::first('user_id', '=', $userId)
                          ->where('item_type', '=', $itemType)
                          ->where('item_id', '=', $itemId);

        return $favorite !== null;
    }

    public static function getUserFavorites($userId, $itemType = null)
    {
        $query = static::where('user_id', '=', $userId);

        if ($itemType) {
            $query = $query->where('item_type', '=', $itemType);
        }

        return $query->orderBy('created_at', 'DESC');
    }

    public static function getFavoriteCount($itemType, $itemId)
    {
        $instance = new static();
        $result = $instance->db->fetch(
            "SELECT COUNT(*) as count FROM favorites WHERE item_type = ? AND item_id = ?",
            [$itemType, $itemId]
        );

        return $result ? $result['count'] : 0;
    }

    public static function getPopularItems($itemType, $limit = 10)
    {
        $instance = new static();
        $results = $instance->db->fetchAll(
            "SELECT item_id, COUNT(*) as favorite_count 
             FROM favorites 
             WHERE item_type = ? 
             GROUP BY item_id 
             ORDER BY favorite_count DESC 
             LIMIT ?",
            [$itemType, $limit]
        );

        $items = [];
        foreach ($results as $result) {
            switch ($itemType) {
                case 'product':
                    $item = Product::find($result['item_id']);
                    break;
                case 'vendor':
                    $item = Vendor::find($result['item_id']);
                    break;
                case 'vet':
                    $item = Vet::find($result['item_id']);
                    break;
                default:
                    $item = null;
            }

            if ($item) {
                $item->favorite_count = $result['favorite_count'];
                $items[] = $item;
            }
        }

        return $items;
    }

    public function toArray()
    {
        $array = parent::toArray();
        $array['item_name'] = $this->getItemName();
        $array['item_url'] = $this->getItemUrl();
        $array['item_image'] = $this->getItemImage();
        return $array;
    }
}
