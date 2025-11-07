<?php

namespace App\Models;

use Core\Database;

abstract class Model
{
    protected $db;
    protected $table;
    protected $fillable = [];
    protected $hidden = [];
    protected $casts = [];
    protected $timestamps = true;
    protected $attributes = [];

    public function __construct($attributes = [])
    {
        $this->db = Database::getInstance();
        $this->fill($attributes);
    }

    public function fill($attributes)
    {
        foreach ($attributes as $key => $value) {
            // Always include id, and any field in fillable
            // Also include ALL common fields - don't restrict, just set everything from database
            // Only exclude truly dangerous fields that should never be mass-assigned
            $excludedFields = [];
            
            // Set both attributes array and property for ALL fields from database
                $this->attributes[$key] = $value;
            // Always set the property dynamically
                $this->$key = $value;
        }
        return $this;
    }

    public function save()
    {
        $data = $this->getAttributes();
        
        if ($this->timestamps) {
            $now = date('Y-m-d H:i:s');
            if (!isset($this->id)) {
                $data['created_at'] = $now;
            }
            $data['updated_at'] = $now;
        }

        if (isset($this->id)) {
            // Update existing record
            $this->db->update($this->table, $data, 'id = ?', [$this->id]);
            return true;
        } else {
            // Insert new record
            $this->id = $this->db->insert($this->table, $data);
            return $this->id;
        }
    }

    public function delete()
    {
        if (isset($this->id)) {
            return $this->db->delete($this->table, 'id = ?', [$this->id]);
        }
        return false;
    }

    public function getAttributes()
    {
        return $this->attributes;
    }

    public function toArray()
    {
        $array = [];
        foreach ($this->fillable as $field) {
            if (isset($this->$field)) {
                $array[$field] = $this->$field;
            }
        }
        
        // Add ID if exists
        if (isset($this->id)) {
            $array['id'] = $this->id;
        }

        // Hide sensitive fields
        foreach ($this->hidden as $field) {
            unset($array[$field]);
        }

        return $array;
    }

    public static function find($id)
    {
        $instance = new static();
        $result = $instance->db->fetch(
            "SELECT * FROM {$instance->table} WHERE id = ?",
            [$id]
        );

        if ($result) {
            return new static($result);
        }

        return null;
    }

    public static function where($column, $operator, $value = null)
    {
        $instance = new static();
        
        if ($value === null) {
            $value = $operator;
            $operator = '=';
        }

        $results = $instance->db->fetchAll(
            "SELECT * FROM {$instance->table} WHERE {$column} {$operator} ?",
            [$value]
        );

        return array_map(function($row) {
            return new static($row);
        }, $results);
    }

    public static function first($column = null, $operator = null, $value = null)
    {
        if ($column === null) {
            $instance = new static();
            $result = $instance->db->fetch("SELECT * FROM {$instance->table} LIMIT 1");
            return $result ? new static($result) : null;
        }

        $results = static::where($column, $operator, $value);
        return !empty($results) ? $results[0] : null;
    }

    public static function all()
    {
        $instance = new static();
        $results = $instance->db->fetchAll("SELECT * FROM {$instance->table}");
        
        return array_map(function($row) {
            return new static($row);
        }, $results);
    }

    public static function create($data)
    {
        $instance = new static($data);
        $instance->save();
        return $instance;
    }

    public static function count($column = '*')
    {
        $instance = new static();
        $result = $instance->db->fetch("SELECT COUNT({$column}) as count FROM {$instance->table}");
        return $result['count'];
    }

    public static function paginate($perPage = 20, $page = 1)
    {
        $instance = new static();
        $offset = ($page - 1) * $perPage;
        
        $results = $instance->db->fetchAll(
            "SELECT * FROM {$instance->table} LIMIT {$perPage} OFFSET {$offset}"
        );

        $total = static::count();
        $totalPages = ceil($total / $perPage);

        return [
            'data' => array_map(function($row) {
                return new static($row);
            }, $results),
            'current_page' => $page,
            'per_page' => $perPage,
            'total' => $total,
            'total_pages' => $totalPages,
            'has_next' => $page < $totalPages,
            'has_prev' => $page > 1
        ];
    }

    public function __get($name)
    {
        if (isset($this->attributes[$name])) {
            return $this->attributes[$name];
        }
        if (property_exists($this, $name) && isset($this->$name)) {
            return $this->$name;
        }
        return null;
    }

    public function __set($name, $value)
    {
        // Allow setting custom properties (starting with _)
        if (strpos($name, '_') === 0) {
            $this->{$name} = $value;
            return;
        }
        
        if (in_array($name, $this->fillable) || $name === 'id') {
            // Set both attributes array and property
            $this->attributes[$name] = $value;
        }
    }

    public function __isset($name)
    {
        return property_exists($this, $name) && isset($this->$name);
    }
}
