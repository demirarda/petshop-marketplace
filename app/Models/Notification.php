<?php

namespace App\Models;

class Notification extends Model
{
    protected $table = 'notifications';
    protected $fillable = [
        'user_id', 'type', 'title', 'message', 'data_json', 'is_read',
        'read_at', 'created_at'
    ];

    public function user()
    {
        return User::find($this->user_id);
    }

    public function isRead()
    {
        return $this->is_read == 1;
    }

    public function isUnread()
    {
        return $this->is_read == 0;
    }

    public function getData()
    {
        if (!$this->data_json) {
            return null;
        }

        return json_decode($this->data_json, true);
    }

    public function setData($data)
    {
        $this->data_json = json_encode($data);
    }

    public function markAsRead()
    {
        $this->is_read = 1;
        $this->read_at = date('Y-m-d H:i:s');
        return $this->save();
    }

    public function markAsUnread()
    {
        $this->is_read = 0;
        $this->read_at = null;
        return $this->save();
    }

    public function getTimeAgo()
    {
        $diff = time() - strtotime($this->created_at);
        
        if ($diff < 60) {
            return 'Az önce';
        } elseif ($diff < 3600) {
            $minutes = floor($diff / 60);
            return $minutes . ' dakika önce';
        } elseif ($diff < 86400) {
            $hours = floor($diff / 3600);
            return $hours . ' saat önce';
        } elseif ($diff < 2592000) {
            $days = floor($diff / 86400);
            return $days . ' gün önce';
        } elseif ($diff < 31536000) {
            $months = floor($diff / 2592000);
            return $months . ' ay önce';
        } else {
            $years = floor($diff / 31536000);
            return $years . ' yıl önce';
        }
    }

    public static function createForUser($userId, $type, $title, $message, $data = null)
    {
        $notification = new static([
            'user_id' => $userId,
            'type' => $type,
            'title' => $title,
            'message' => $message,
            'is_read' => 0
        ]);

        if ($data) {
            $notification->setData($data);
        }

        return $notification->save() ? $notification : false;
    }

    public static function markAllAsReadForUser($userId)
    {
        $instance = new static();
        return $instance->db->update(
            'notifications',
            [
                'is_read' => 1,
                'read_at' => date('Y-m-d H:i:s')
            ],
            'user_id = ? AND is_read = 0',
            [$userId]
        );
    }

    public static function getUnreadCountForUser($userId)
    {
        $instance = new static();
        $result = $instance->db->fetch(
            "SELECT COUNT(*) as count FROM notifications WHERE user_id = ? AND is_read = 0",
            [$userId]
        );

        return $result ? $result['count'] : 0;
    }

    public static function getRecentForUser($userId, $limit = 10)
    {
        $instance = new static();
        $results = $instance->db->fetchAll(
            "SELECT * FROM notifications WHERE user_id = ? ORDER BY created_at DESC LIMIT ?",
            [$userId, $limit]
        );

        return array_map(function($row) {
            return new static($row);
        }, $results);
    }

    public static function getUnreadForUser($userId, $limit = 10)
    {
        $instance = new static();
        $results = $instance->db->fetchAll(
            "SELECT * FROM notifications WHERE user_id = ? AND is_read = 0 ORDER BY created_at DESC LIMIT ?",
            [$userId, $limit]
        );

        return array_map(function($row) {
            return new static($row);
        }, $results);
    }

    public function toArray()
    {
        $array = parent::toArray();
        $array['data'] = $this->getData();
        $array['time_ago'] = $this->getTimeAgo();
        return $array;
    }
}
