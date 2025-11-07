<?php

namespace App\Models;

class Message extends Model
{
    protected $table = 'messages';
    protected $fillable = [
        'conversation_id', 'sender_id', 'message_type', 'content', 
        'attachment_path', 'attachment_name', 'attachment_size', 'is_read', 'read_at'
    ];

    public function conversation()
    {
        return Conversation::find($this->conversation_id);
    }

    public function sender()
    {
        return User::find($this->sender_id);
    }

    public function isText()
    {
        return $this->message_type === 'text';
    }

    public function isImage()
    {
        return $this->message_type === 'image';
    }

    public function isFile()
    {
        return $this->message_type === 'file';
    }

    public function isSystem()
    {
        return $this->message_type === 'system';
    }

    public function isRead()
    {
        return $this->is_read == 1;
    }

    public function markAsRead()
    {
        if (!$this->isRead()) {
            $this->is_read = 1;
            $this->read_at = date('Y-m-d H:i:s');
            return $this->save();
        }
        return true;
    }

    public function hasAttachment()
    {
        return !empty($this->attachment_path);
    }

    public function getAttachmentUrl()
    {
        if ($this->hasAttachment()) {
            return url('/uploads/messages/' . basename($this->attachment_path));
        }
        return null;
    }

    public function getAttachmentSize()
    {
        if ($this->attachment_size) {
            return $this->formatFileSize($this->attachment_size);
        }
        return null;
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

    public function getShortContent($length = 100)
    {
        if (strlen($this->content) <= $length) {
            return $this->content;
        }
        return substr($this->content, 0, $length) . '...';
    }

    public static function getMessagesForConversation($conversationId, $limit = 50, $offset = 0)
    {
        $instance = new static();
        $results = $instance->db->fetchAll(
            "SELECT m.*, u.name as sender_name, u.role as sender_role
             FROM messages m
             JOIN users u ON m.sender_id = u.id
             WHERE m.conversation_id = ?
             ORDER BY m.created_at DESC
             LIMIT ? OFFSET ?",
            [$conversationId, $limit, $offset]
        );

        return array_map(function($row) {
            return new static($row);
        }, $results);
    }

    public static function getUnreadMessagesForUser($userId)
    {
        $instance = new static();
        $results = $instance->db->fetchAll(
            "SELECT m.*, c.subject as conversation_subject, c.type as conversation_type,
                    u.name as sender_name, u.role as sender_role
             FROM messages m
             JOIN conversations c ON m.conversation_id = c.id
             JOIN users u ON m.sender_id = u.id
             JOIN conversation_participants cp ON c.id = cp.conversation_id
             WHERE cp.user_id = ? AND m.sender_id != ? AND m.is_read = 0
             ORDER BY m.created_at DESC",
            [$userId, $userId]
        );

        return array_map(function($row) {
            return new static($row);
        }, $results);
    }

    public static function getUnreadCountForUser($userId)
    {
        $instance = new static();
        $result = $instance->db->fetch(
            "SELECT COUNT(*) as count FROM messages m
             JOIN conversations c ON m.conversation_id = c.id
             JOIN conversation_participants cp ON c.id = cp.conversation_id
             WHERE cp.user_id = ? AND m.sender_id != ? AND m.is_read = 0",
            [$userId, $userId]
        );

        return $result ? $result['count'] : 0;
    }

    public function validateAttachment($file)
    {
        $allowedTypes = [
            'image/jpeg', 'image/png', 'image/gif', 'image/webp',
            'application/pdf', 'application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            'text/plain', 'application/zip', 'application/x-rar-compressed'
        ];

        $maxSize = 10 * 1024 * 1024; // 10MB

        if (!in_array($file['type'], $allowedTypes)) {
            return ['success' => false, 'error' => 'Desteklenmeyen dosya türü.'];
        }

        if ($file['size'] > $maxSize) {
            return ['success' => false, 'error' => 'Dosya boyutu çok büyük. Maksimum 10MB.'];
        }

        return ['success' => true];
    }

    public function saveAttachment($file)
    {
        $uploadDir = BASE_PATH . '/storage/uploads/messages/';
        
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
        $filename = uniqid() . '_' . time() . '.' . $extension;
        $filepath = $uploadDir . $filename;

        if (move_uploaded_file($file['tmp_name'], $filepath)) {
            $this->attachment_path = $filepath;
            $this->attachment_name = $file['name'];
            $this->attachment_size = $file['size'];
            $this->message_type = $this->isImageType($file['type']) ? 'image' : 'file';
            
            return ['success' => true, 'filename' => $filename];
        }

        return ['success' => false, 'error' => 'Dosya yüklenemedi.'];
    }

    private function isImageType($mimeType)
    {
        return in_array($mimeType, ['image/jpeg', 'image/png', 'image/gif', 'image/webp']);
    }

    private function formatFileSize($bytes)
    {
        if ($bytes >= 1073741824) {
            return number_format($bytes / 1073741824, 2) . ' GB';
        } elseif ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 2) . ' MB';
        } elseif ($bytes >= 1024) {
            return number_format($bytes / 1024, 2) . ' KB';
        } else {
            return $bytes . ' bytes';
        }
    }

    public function toArray()
    {
        $array = parent::toArray();
        $array['sender_name'] = $this->sender()->name ?? 'Bilinmeyen';
        $array['formatted_time'] = $this->getFormattedTime();
        $array['short_content'] = $this->getShortContent();
        $array['attachment_url'] = $this->getAttachmentUrl();
        $array['attachment_size_formatted'] = $this->getAttachmentSize();
        $array['has_attachment'] = $this->hasAttachment();
        return $array;
    }
}
