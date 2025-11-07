<?php

namespace App\Models;

class ConversationParticipant extends Model
{
    protected $table = 'conversation_participants';
    protected $fillable = [
        'conversation_id', 'user_id', 'role', 'joined_at', 'last_read_at', 'is_active'
    ];

    public function conversation()
    {
        return Conversation::find($this->conversation_id);
    }

    public function user()
    {
        return User::find($this->user_id);
    }

    public function isActive()
    {
        return $this->is_active == 1;
    }

    public function getRoleName()
    {
        $roles = [
            'customer' => 'Müşteri',
            'vendor' => 'Satıcı',
            'vet' => 'Veteriner',
            'admin' => 'Yönetici',
            'support' => 'Destek'
        ];

        return $roles[$this->role] ?? $this->role;
    }

    public function getUnreadCount()
    {
        $instance = new Message();
        $result = $instance->db->fetch(
            "SELECT COUNT(*) as count FROM messages 
             WHERE conversation_id = ? AND sender_id != ? AND is_read = 0 
             AND created_at > ?",
            [$this->conversation_id, $this->user_id, $this->last_read_at ?: '1970-01-01 00:00:00']
        );

        return $result ? $result['count'] : 0;
    }

    public function markAsRead()
    {
        $this->last_read_at = date('Y-m-d H:i:s');
        $this->save();

        // Mark messages as read
        $this->db->update(
            'messages',
            ['is_read' => 1, 'read_at' => date('Y-m-d H:i:s')],
            'conversation_id = ? AND sender_id != ?',
            [$this->conversation_id, $this->user_id]
        );
    }

    public function leave()
    {
        $this->is_active = 0;
        return $this->save();
    }

    public function rejoin()
    {
        $this->is_active = 1;
        $this->joined_at = date('Y-m-d H:i:s');
        return $this->save();
    }

    public static function getConversationsForUser($userId, $type = null)
    {
        $instance = new static();
        
        $sql = "SELECT c.*, cp.role, cp.last_read_at, cp.joined_at,
                       (SELECT COUNT(*) FROM messages m WHERE m.conversation_id = c.id AND m.sender_id != ? AND m.is_read = 0) as unread_count,
                       (SELECT m.content FROM messages m WHERE m.conversation_id = c.id ORDER BY m.created_at DESC LIMIT 1) as last_message_content,
                       (SELECT m.created_at FROM messages m WHERE m.conversation_id = c.id ORDER BY m.created_at DESC LIMIT 1) as last_message_time
                FROM conversations c
                JOIN conversation_participants cp ON c.id = cp.conversation_id
                WHERE cp.user_id = ? AND cp.is_active = 1";

        $params = [$userId, $userId];

        if ($type) {
            $sql .= " AND c.type = ?";
            $params[] = $type;
        }

        $sql .= " ORDER BY c.last_message_at DESC";

        $results = $instance->db->fetchAll($sql, $params);

        return array_map(function($row) {
            return new static($row);
        }, $results);
    }

    public static function getActiveParticipants($conversationId)
    {
        return static::where('conversation_id', '=', $conversationId)
                    ->where('is_active', '=', 1);
    }

    public function toArray()
    {
        $array = parent::toArray();
        $array['role_name'] = $this->getRoleName();
        $array['is_active'] = $this->isActive();
        $array['unread_count'] = $this->getUnreadCount();
        return $array;
    }
}
