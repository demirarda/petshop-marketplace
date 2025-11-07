<?php

namespace App\Models;

class Follow extends Model
{
    protected $table = 'follows';
    protected $fillable = [
        'follower_id', 'followable_type', 'followable_id'
    ];

    public function follower()
    {
        return User::find($this->follower_id);
    }

    public function getFollowable()
    {
        switch ($this->followable_type) {
            case 'vendor':
                return Vendor::find($this->followable_id);
            case 'vet':
                return Vet::find($this->followable_id);
            default:
                return null;
        }
    }

    public function getFollowableName()
    {
        $item = $this->getFollowable();
        if (!$item) {
            return 'Silinmiş öğe';
        }

        switch ($this->followable_type) {
            case 'vendor':
                return $item->business_name;
            case 'vet':
                return $item->clinic_name;
            default:
                return 'Bilinmeyen';
        }
    }

    public function getFollowableUrl()
    {
        switch ($this->followable_type) {
            case 'vendor':
                return '/vendors/' . $this->followable_id;
            case 'vet':
                return '/vets/' . $this->followable_id;
            default:
                return '#';
        }
    }

    public function getFollowableImage()
    {
        $item = $this->getFollowable();
        if (!$item) {
            return null;
        }

        switch ($this->followable_type) {
            case 'vendor':
                return $item->logo_url;
            case 'vet':
                return $item->photo_url;
            default:
                return null;
        }
    }

    public function notifications()
    {
        return FollowNotification::where('follow_id', '=', $this->id);
    }

    public static function follow($followerId, $followableType, $followableId)
    {
        // Check if already following
        $existing = static::first('follower_id', '=', $followerId)
                          ->where('followable_type', '=', $followableType)
                          ->where('followable_id', '=', $followableId);

        if ($existing) {
            return false; // Already following
        }

        $follow = new static([
            'follower_id' => $followerId,
            'followable_type' => $followableType,
            'followable_id' => $followableId
        ]);

        return $follow->save();
    }

    public static function unfollow($followerId, $followableType, $followableId)
    {
        $follow = static::first('follower_id', '=', $followerId)
                        ->where('followable_type', '=', $followableType)
                        ->where('followable_id', '=', $followableId);

        if ($follow) {
            return $follow->delete();
        }

        return false;
    }

    public static function isFollowing($followerId, $followableType, $followableId)
    {
        $follow = static::first('follower_id', '=', $followerId)
                        ->where('followable_type', '=', $followableType)
                        ->where('followable_id', '=', $followableId);

        return $follow !== null;
    }

    public static function getUserFollows($followerId, $followableType = null)
    {
        $query = static::where('follower_id', '=', $followerId);

        if ($followableType) {
            $query = $query->where('followable_type', '=', $followableType);
        }

        return $query->orderBy('created_at', 'DESC');
    }

    public static function getFollowers($followableType, $followableId)
    {
        return static::where('followable_type', '=', $followableType)
                    ->where('followable_id', '=', $followableId);
    }

    public static function getFollowerCount($followableType, $followableId)
    {
        $instance = new static();
        $result = $instance->db->fetch(
            "SELECT COUNT(*) as count FROM follows WHERE followable_type = ? AND followable_id = ?",
            [$followableType, $followableId]
        );

        return $result ? $result['count'] : 0;
    }

    public static function getPopularFollowables($followableType, $limit = 10)
    {
        $instance = new static();
        $results = $instance->db->fetchAll(
            "SELECT followable_id, COUNT(*) as follower_count 
             FROM follows 
             WHERE followable_type = ? 
             GROUP BY followable_id 
             ORDER BY follower_count DESC 
             LIMIT ?",
            [$followableType, $limit]
        );

        $items = [];
        foreach ($results as $result) {
            switch ($followableType) {
                case 'vendor':
                    $item = Vendor::find($result['followable_id']);
                    break;
                case 'vet':
                    $item = Vet::find($result['followable_id']);
                    break;
                default:
                    $item = null;
            }

            if ($item) {
                $item->follower_count = $result['follower_count'];
                $items[] = $item;
            }
        }

        return $items;
    }

    public static function notifyFollowers($followableType, $followableId, $notificationType, $title, $message)
    {
        $follows = static::getFollowers($followableType, $followableId)->all();

        foreach ($follows as $follow) {
            $notification = new FollowNotification([
                'follow_id' => $follow->id,
                'notification_type' => $notificationType,
                'title' => $title,
                'message' => $message
            ]);

            $notification->save();
        }
    }

    public function toArray()
    {
        $array = parent::toArray();
        $array['followable_name'] = $this->getFollowableName();
        $array['followable_url'] = $this->getFollowableUrl();
        $array['followable_image'] = $this->getFollowableImage();
        return $array;
    }
}
