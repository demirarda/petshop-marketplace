<?php

namespace App\Controllers;

use App\Models\Favorite;
use App\Models\Follow;
use App\Models\FollowNotification;

class FavoritesController extends Controller
{
    public function index()
    {
        if (!$this->requireAuth()) {
            return;
        }

        $type = $_GET['type'] ?? null;
        
        // Direct database query since Favorite::getUserFavorites returns an array
        try {
            $db = \Core\Database::getInstance();
            
            if ($type) {
                $favorites = $db->fetchAll(
                    "SELECT f.*, 
                     CASE 
                         WHEN f.item_type = 'product' THEN p.title
                         WHEN f.item_type = 'vendor' THEN v.shop_name
                         WHEN f.item_type = 'vet' THEN u.name
                     END as title,
                     CASE 
                         WHEN f.item_type = 'product' THEN p.price
                     END as price,
                     CASE 
                         WHEN f.item_type = 'vendor' THEN v.email
                     END as email,
                     CASE 
                         WHEN f.item_type = 'vet' THEN v2.specialization
                     END as specialization,
                     CASE 
                         WHEN f.item_type = 'vendor' THEN v.shop_name
                     END as shop_name
                     FROM favorites f
                     LEFT JOIN products p ON f.item_type = 'product' AND f.item_id = p.id
                     LEFT JOIN vendors v ON f.item_type = 'vendor' AND f.item_id = v.id
                     LEFT JOIN users u ON f.item_type = 'vet' AND f.item_id = u.id
                     LEFT JOIN vets v2 ON f.item_type = 'vet' AND f.item_id = v2.user_id
                     WHERE f.user_id = ? AND f.item_type = ?
                     ORDER BY f.created_at DESC",
                    [$this->user->id, $type]
                );
            } else {
                $favorites = $db->fetchAll(
                    "SELECT f.*, 
                     CASE 
                         WHEN f.item_type = 'product' THEN p.title
                         WHEN f.item_type = 'vendor' THEN v.shop_name
                         WHEN f.item_type = 'vet' THEN u.name
                     END as title,
                     CASE 
                         WHEN f.item_type = 'product' THEN p.price
                     END as price,
                     CASE 
                         WHEN f.item_type = 'vendor' THEN v.email
                     END as email,
                     CASE 
                         WHEN f.item_type = 'vet' THEN v2.specialization
                     END as specialization,
                     CASE 
                         WHEN f.item_type = 'vendor' THEN v.shop_name
                     END as shop_name
                     FROM favorites f
                     LEFT JOIN products p ON f.item_type = 'product' AND f.item_id = p.id
                     LEFT JOIN vendors v ON f.item_type = 'vendor' AND f.item_id = v.id
                     LEFT JOIN users u ON f.item_type = 'vet' AND f.item_id = u.id
                     LEFT JOIN vets v2 ON f.item_type = 'vet' AND f.item_id = v2.user_id
                     WHERE f.user_id = ?
                     ORDER BY f.created_at DESC",
                    [$this->user->id]
                );
            }
        } catch (\Exception $e) {
            $favorites = [];
        }

        $data = [
            'favorites' => $favorites,
            'type' => $type
        ];

        $this->render('favorites.index', $data);
    }

    public function toggle($itemType, $itemId)
    {
        if (!$this->requireAuth()) {
            return;
        }

        $rules = [
            'item_type' => 'in:product,vendor,vet',
            'item_id' => 'integer|min:1'
        ];

        if (!$this->validate(['item_type' => $itemType, 'item_id' => $itemId], $rules)) {
            $this->json(['success' => false, 'message' => 'Geçersiz parametreler.'], 400);
            return;
        }

        // Check if item exists
        $item = $this->getItemById($itemType, $itemId);
        if (!$item) {
            $this->json(['success' => false, 'message' => 'Öğe bulunamadı.'], 404);
            return;
        }

        $isFavorited = Favorite::isFavorited($this->user->id, $itemType, $itemId);

        if ($isFavorited) {
            // Remove from favorites
            if (Favorite::removeFromFavorites($this->user->id, $itemType, $itemId)) {
                $this->json([
                    'success' => true,
                    'action' => 'removed',
                    'message' => 'Favorilerden çıkarıldı.',
                    'favorite_count' => Favorite::getFavoriteCount($itemType, $itemId)
                ]);
            } else {
                $this->json(['success' => false, 'message' => 'İşlem başarısız.'], 500);
            }
        } else {
            // Add to favorites
            if (Favorite::addToFavorites($this->user->id, $itemType, $itemId)) {
                $this->json([
                    'success' => true,
                    'action' => 'added',
                    'message' => 'Favorilere eklendi.',
                    'favorite_count' => Favorite::getFavoriteCount($itemType, $itemId)
                ]);
            } else {
                $this->json(['success' => false, 'message' => 'İşlem başarısız.'], 500);
            }
        }
    }

    public function check($itemType, $itemId)
    {
        if (!$this->requireAuth()) {
            return;
        }

        $isFavorited = Favorite::isFavorited($this->user->id, $itemType, $itemId);
        $favoriteCount = Favorite::getFavoriteCount($itemType, $itemId);

        $this->json([
            'success' => true,
            'is_favorited' => $isFavorited,
            'favorite_count' => $favoriteCount
        ]);
    }

    public function getPopular($itemType)
    {
        $rules = [
            'item_type' => 'in:product,vendor,vet'
        ];

        if (!$this->validate(['item_type' => $itemType], $rules)) {
            $this->json(['success' => false, 'message' => 'Geçersiz öğe türü.'], 400);
            return;
        }

        $limit = (int)($_GET['limit'] ?? 10);
        $popularItems = Favorite::getPopularItems($itemType, $limit);

        $this->json([
            'success' => true,
            'data' => $popularItems
        ]);
    }

    public function follows()
    {
        if (!$this->requireAuth()) {
            return;
        }

        $type = $_GET['type'] ?? null;
        $follows = Follow::getUserFollows($this->user->id, $type)->all();

        $data = [
            'follows' => $follows,
            'type' => $type
        ];

        $this->render('follows.index', $data);
    }

    public function toggleFollow($followableType, $followableId)
    {
        if (!$this->requireAuth()) {
            return;
        }

        $rules = [
            'followable_type' => 'in:vendor,vet',
            'followable_id' => 'integer|min:1'
        ];

        if (!$this->validate(['followable_type' => $followableType, 'followable_id' => $followableId], $rules)) {
            $this->json(['success' => false, 'message' => 'Geçersiz parametreler.'], 400);
            return;
        }

        // Check if item exists
        $item = $this->getFollowableById($followableType, $followableId);
        if (!$item) {
            $this->json(['success' => false, 'message' => 'Öğe bulunamadı.'], 404);
            return;
        }

        $isFollowing = Follow::isFollowing($this->user->id, $followableType, $followableId);

        if ($isFollowing) {
            // Unfollow
            if (Follow::unfollow($this->user->id, $followableType, $followableId)) {
                $this->json([
                    'success' => true,
                    'action' => 'unfollowed',
                    'message' => 'Takip edilmiyor.',
                    'follower_count' => Follow::getFollowerCount($followableType, $followableId)
                ]);
            } else {
                $this->json(['success' => false, 'message' => 'İşlem başarısız.'], 500);
            }
        } else {
            // Follow
            if (Follow::follow($this->user->id, $followableType, $followableId)) {
                $this->json([
                    'success' => true,
                    'action' => 'followed',
                    'message' => 'Takip ediliyor.',
                    'follower_count' => Follow::getFollowerCount($followableType, $followableId)
                ]);
            } else {
                $this->json(['success' => false, 'message' => 'İşlem başarısız.'], 500);
            }
        }
    }

    public function checkFollow($followableType, $followableId)
    {
        if (!$this->requireAuth()) {
            return;
        }

        $isFollowing = Follow::isFollowing($this->user->id, $followableType, $followableId);
        $followerCount = Follow::getFollowerCount($followableType, $followableId);

        $this->json([
            'success' => true,
            'is_following' => $isFollowing,
            'follower_count' => $followerCount
        ]);
    }

    public function getPopularFollowables($followableType)
    {
        $rules = [
            'followable_type' => 'in:vendor,vet'
        ];

        if (!$this->validate(['followable_type' => $followableType], $rules)) {
            $this->json(['success' => false, 'message' => 'Geçersiz öğe türü.'], 400);
            return;
        }

        $limit = (int)($_GET['limit'] ?? 10);
        $popularFollowables = Follow::getPopularFollowables($followableType, $limit);

        $this->json([
            'success' => true,
            'data' => $popularFollowables
        ]);
    }

    public function followNotifications()
    {
        if (!$this->requireAuth()) {
            return;
        }

        $notifications = FollowNotification::getUnreadForUser($this->user->id);

        $this->json([
            'success' => true,
            'data' => $notifications
        ]);
    }

    public function markFollowNotificationAsRead($notificationId)
    {
        if (!$this->requireAuth()) {
            return;
        }

        $notification = FollowNotification::find($notificationId);
        if (!$notification) {
            $this->json(['success' => false, 'message' => 'Bildirim bulunamadı.'], 404);
            return;
        }

        // Check if user owns this notification
        $follow = $notification->follow();
        if (!$follow || $follow->follower_id != $this->user->id) {
            $this->json(['success' => false, 'message' => 'Bu bildirime erişim yetkiniz yok.'], 403);
            return;
        }

        if ($notification->markAsRead()) {
            $this->json(['success' => true, 'message' => 'Bildirim okundu olarak işaretlendi.']);
        } else {
            $this->json(['success' => false, 'message' => 'İşlem başarısız.'], 500);
        }
    }

    public function markAllFollowNotificationsAsRead()
    {
        if (!$this->requireAuth()) {
            return;
        }

        if (FollowNotification::markAllAsReadForUser($this->user->id)) {
            $this->json(['success' => true, 'message' => 'Tüm bildirimler okundu olarak işaretlendi.']);
        } else {
            $this->json(['success' => false, 'message' => 'İşlem başarısız.'], 500);
        }
    }

    public function getFollowStats()
    {
        if (!$this->requireAuth()) {
            return;
        }

        $followStats = [
            'following_vendors' => Follow::getUserFollows($this->user->id, 'vendor')->count(),
            'following_vets' => Follow::getUserFollows($this->user->id, 'vet')->count(),
            'unread_notifications' => FollowNotification::getUnreadCountForUser($this->user->id)
        ];

        $this->json([
            'success' => true,
            'data' => $followStats
        ]);
    }

    private function getItemById($itemType, $itemId)
    {
        switch ($itemType) {
            case 'product':
                return \App\Models\Product::find($itemId);
            case 'vendor':
                return \App\Models\Vendor::find($itemId);
            case 'vet':
                return \App\Models\Vet::find($itemId);
            default:
                return null;
        }
    }

    private function getFollowableById($followableType, $followableId)
    {
        switch ($followableType) {
            case 'vendor':
                return \App\Models\Vendor::find($followableId);
            case 'vet':
                return \App\Models\Vet::find($followableId);
            default:
                return null;
        }
    }
}
