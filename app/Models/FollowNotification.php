<?php

namespace App\Models;

class FollowNotification extends Model
{
    protected $table = 'follow_notifications';
    protected $fillable = [
        'follow_id', 'notification_type', 'title', 'message', 'is_read'
    ];

    public function follow()
    {
        return Follow::find($this->follow_id);
    }

    public function isRead()
    {
        return $this->is_read == 1;
    }

    public function markAsRead()
    {
        $this->is_read = 1;
        return $this->save();
    }

    public function getTypeName()
    {
        $types = [
            'new_product' => 'Yeni Ürün',
            'new_appointment_slot' => 'Yeni Randevu Saati',
            'promotion' => 'Promosyon',
            'announcement' => 'Duyuru'
        ];

        return $types[$this->notification_type] ?? $this->notification_type;
    }

    public function getFormattedTime()
    {
        $timestamp = strtotime($this->created_at);
        $now = time();
        $diff = $now - $timestamp;

        if ($diff < 60) {
            return 'Az önce';
        } elseif ($diff < 3600) {
            return floor($diff / 60) . ' dakika önce';
        } elseif ($diff < 86400) {
            return floor($diff / 3600) . ' saat önce';
        } elseif ($diff < 604800) {
            return floor($diff / 86400) . ' gün önce';
        } else {
            return date('d.m.Y H:i', $timestamp);
        }
    }

    public static function getUnreadForUser($userId)
    {
        $instance = new static();
        $results = $instance->db->fetchAll(
            "SELECT fn.*, f.followable_type, f.followable_id, f.follower_id
             FROM follow_notifications fn
             JOIN follows f ON fn.follow_id = f.id
             WHERE f.follower_id = ? AND fn.is_read = 0
             ORDER BY fn.created_at DESC",
            [$userId]
        );

        return array_map(function($row) {
            return new static($row);
        }, $results);
    }

    public static function getUnreadCountForUser($userId)
    {
        $instance = new static();
        $result = $instance->db->fetch(
            "SELECT COUNT(*) as count FROM follow_notifications fn
             JOIN follows f ON fn.follow_id = f.id
             WHERE f.follower_id = ? AND fn.is_read = 0",
            [$userId]
        );

        return $result ? $result['count'] : 0;
    }

    public static function markAllAsReadForUser($userId)
    {
        $instance = new static();
        return $instance->db->update(
            'follow_notifications',
            ['is_read' => 1],
            'follow_id IN (SELECT id FROM follows WHERE follower_id = ?)',
            [$userId]
        );
    }

    public function toArray()
    {
        $array = parent::toArray();
        $array['type_name'] = $this->getTypeName();
        $array['formatted_time'] = $this->getFormattedTime();
        return $array;
    }
}
