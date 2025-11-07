<?php

namespace App\Models;

class AuditLog extends Model
{
    protected $table = 'audit_logs';
    protected $fillable = [
        'user_id', 'action', 'entity', 'entity_id', 'old_values', 'new_values',
        'meta_json', 'ip_address', 'user_agent', 'created_at', 'updated_at'
    ];

    public function user()
    {
        return $this->user_id ? User::find($this->user_id) : null;
    }

    public function getOldValues()
    {
        if (!$this->old_values) {
            return null;
        }

        return json_decode($this->old_values, true);
    }

    public function setOldValues($values)
    {
        $this->old_values = json_encode($values);
    }

    public function getNewValues()
    {
        if (!$this->new_values) {
            return null;
        }

        return json_decode($this->new_values, true);
    }

    public function setNewValues($values)
    {
        $this->new_values = json_encode($values);
    }

    public function getMeta()
    {
        if (!$this->meta_json) {
            return null;
        }

        return json_decode($this->meta_json, true);
    }

    public function setMeta($meta)
    {
        $this->meta_json = json_encode($meta);
    }

    public static function log($action, $entity, $entityId = null, $oldValues = null, $newValues = null, $meta = null)
    {
        $log = new static([
            'user_id' => \Core\Auth::id(),
            'action' => $action,
            'entity' => $entity,
            'entity_id' => $entityId,
            'ip_address' => $_SERVER['REMOTE_ADDR'] ?? null,
            'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? null
        ]);

        if ($oldValues) {
            $log->setOldValues($oldValues);
        }

        if ($newValues) {
            $log->setNewValues($newValues);
        }

        if ($meta) {
            $log->setMeta($meta);
        }

        return $log->save() ? $log : false;
    }

    public static function logCreate($entity, $entityId, $newValues, $meta = null)
    {
        return static::log('create', $entity, $entityId, null, $newValues, $meta);
    }

    public static function logUpdate($entity, $entityId, $oldValues, $newValues, $meta = null)
    {
        return static::log('update', $entity, $entityId, $oldValues, $newValues, $meta);
    }

    public static function logDelete($entity, $entityId, $oldValues, $meta = null)
    {
        return static::log('delete', $entity, $entityId, $oldValues, null, $meta);
    }

    public static function logLogin($userId, $meta = null)
    {
        return static::log('login', 'user', $userId, null, null, $meta);
    }

    public static function logLogout($userId, $meta = null)
    {
        return static::log('logout', 'user', $userId, null, null, $meta);
    }

    public static function logFailedLogin($email, $meta = null)
    {
        return static::log('failed_login', 'user', null, null, ['email' => $email], $meta);
    }

    public static function logPasswordChange($userId, $meta = null)
    {
        return static::log('password_change', 'user', $userId, null, null, $meta);
    }

    public static function getLogsForEntity($entity, $entityId = null, $limit = 50)
    {
        $instance = new static();
        $sql = "SELECT * FROM audit_logs WHERE entity = ?";
        $params = [$entity];

        if ($entityId) {
            $sql .= " AND entity_id = ?";
            $params[] = $entityId;
        }

        $sql .= " ORDER BY created_at DESC LIMIT ?";
        $params[] = $limit;

        $results = $instance->db->fetchAll($sql, $params);

        return array_map(function($row) {
            return new static($row);
        }, $results);
    }

    public static function getLogsForUser($userId, $limit = 50)
    {
        $instance = new static();
        $results = $instance->db->fetchAll(
            "SELECT * FROM audit_logs WHERE user_id = ? ORDER BY created_at DESC LIMIT ?",
            [$userId, $limit]
        );

        return array_map(function($row) {
            return new static($row);
        }, $results);
    }

    public static function getRecentLogs($limit = 100)
    {
        $instance = new static();
        $results = $instance->db->fetchAll(
            "SELECT * FROM audit_logs ORDER BY created_at DESC LIMIT ?",
            [$limit]
        );

        return array_map(function($row) {
            return new static($row);
        }, $results);
    }

    public function getActionName()
    {
        $actions = [
            'create' => 'Oluşturuldu',
            'update' => 'Güncellendi',
            'delete' => 'Silindi',
            'login' => 'Giriş Yapıldı',
            'logout' => 'Çıkış Yapıldı',
            'failed_login' => 'Başarısız Giriş',
            'password_change' => 'Şifre Değiştirildi'
        ];

        return $actions[$this->action] ?? $this->action;
    }

    public function getEntityName()
    {
        $entities = [
            'user' => 'Kullanıcı',
            'vendor' => 'Satıcı',
            'product' => 'Ürün',
            'order' => 'Sipariş',
            'category' => 'Kategori',
            'vet' => 'Veteriner',
            'appointment' => 'Randevu',
            'lost_post' => 'Kayıp İlanı',
            'breeding_post' => 'Çiftleştirme İlanı',
            'review' => 'Yorum',
            'notification' => 'Bildirim',
            'setting' => 'Ayar'
        ];

        return $entities[$this->entity] ?? $this->entity;
    }

    public function getFormattedCreatedAt()
    {
        return date('d.m.Y H:i:s', strtotime($this->created_at));
    }

    public function toArray()
    {
        $array = parent::toArray();
        $array['old_values'] = $this->getOldValues();
        $array['new_values'] = $this->getNewValues();
        $array['meta'] = $this->getMeta();
        $array['action_name'] = $this->getActionName();
        $array['entity_name'] = $this->getEntityName();
        $array['formatted_created_at'] = $this->getFormattedCreatedAt();
        return $array;
    }
}
