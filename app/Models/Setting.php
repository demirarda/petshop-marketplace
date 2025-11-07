<?php

namespace App\Models;

class Setting extends Model
{
    protected $table = 'settings';
    protected $fillable = [
        'key', 'value', 'description', 'type', 'is_public', 'created_at', 'updated_at'
    ];

    // Explicit property declarations to avoid deprecation warnings
    public $key;
    public $value;
    public $description;
    public $type;
    public $is_public;
    public $created_at;
    public $updated_at;

    public static function get($key, $default = null)
    {
        $setting = static::first('key', '=', $key);
        return $setting ? $setting->value : $default;
    }

    public static function set($key, $value, $description = null, $type = 'string', $isPublic = 0)
    {
        $setting = static::first('key', '=', $key);
        
        if ($setting) {
            $setting->value = $value;
            $setting->description = $description;
            $setting->type = $type;
            $setting->is_public = $isPublic;
            $setting->updated_at = date('Y-m-d H:i:s');
            return $setting->save();
        } else {
            $setting = new static([
                'key' => $key,
                'value' => $value,
                'description' => $description,
                'type' => $type,
                'is_public' => $isPublic
            ]);
            return $setting->save();
        }
    }

    public static function getPublicSettings()
    {
        $instance = new static();
        $results = $instance->db->fetchAll(
            "SELECT key, value FROM settings WHERE is_public = 1"
        );

        $settings = [];
        foreach ($results as $row) {
            $settings[$row['key']] = $row['value'];
        }

        return $settings;
    }

    public static function getAllSettings()
    {
        $instance = new static();
        $results = $instance->db->fetchAll("SELECT * FROM settings ORDER BY key");

        return array_map(function($row) {
            return new static($row);
        }, $results);
    }

    public function getTypedValue()
    {
        switch ($this->type) {
            case 'integer':
                return (int)$this->value;
            case 'float':
                return (float)$this->value;
            case 'boolean':
                return (bool)$this->value;
            case 'json':
                return json_decode($this->value, true);
            default:
                return $this->value;
        }
    }

    public function setTypedValue($value)
    {
        switch ($this->type) {
            case 'json':
                $this->value = json_encode($value);
                break;
            default:
                $this->value = (string)$value;
                break;
        }
    }

    public function isPublic()
    {
        return $this->is_public == 1;
    }

    public function isPrivate()
    {
        return $this->is_public == 0;
    }

    public static function getSiteName()
    {
        return static::get('site_name', 'PetShop Marketplace');
    }

    public static function getSiteDescription()
    {
        return static::get('site_description', 'Evcil hayvan sahipleri için pazar yeri');
    }

    public static function getDefaultCommissionRate()
    {
        return (float)static::get('default_commission_rate', 0.10);
    }

    public static function getAppointmentSlotDuration()
    {
        return (int)static::get('appointment_slot_duration', 30);
    }

    public static function getMaxUploadSize()
    {
        return (int)static::get('max_upload_size', 5242880);
    }

    public static function getCurrency()
    {
        return static::get('currency', 'TRY');
    }

    public static function getTimezone()
    {
        return static::get('timezone', 'Europe/Istanbul');
    }

    public static function isMaintenanceMode()
    {
        return (bool)static::get('maintenance_mode', false);
    }

    public static function setMaintenanceMode($enabled)
    {
        return static::set('maintenance_mode', $enabled ? '1' : '0', 'Bakım modu', 'boolean');
    }

    public function toArray()
    {
        $array = parent::toArray();
        $array['typed_value'] = $this->getTypedValue();
        return $array;
    }
}
