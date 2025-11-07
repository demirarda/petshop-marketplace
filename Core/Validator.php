<?php

namespace Core;

class Validator
{
    private $data;
    private $rules;
    private $errors = [];
    private $messages = [];

    public function __construct($data, $rules, $messages = [])
    {
        $this->data = $data;
        $this->rules = $rules;
        $this->messages = $messages;
    }

    public static function make($data, $rules, $messages = [])
    {
        return new self($data, $rules, $messages);
    }

    public function validate()
    {
        foreach ($this->rules as $field => $ruleString) {
            $rules = explode('|', $ruleString);
            
            foreach ($rules as $rule) {
                $this->validateField($field, $rule);
            }
        }

        return empty($this->errors);
    }

    public function errors()
    {
        return $this->errors;
    }

    public function hasErrors()
    {
        return !empty($this->errors);
    }

    public function firstError($field = null)
    {
        if ($field) {
            return $this->errors[$field][0] ?? null;
        }

        if (!empty($this->errors)) {
            $firstField = array_keys($this->errors)[0];
            return $this->errors[$firstField][0];
        }

        return null;
    }

    private function validateField($field, $rule)
    {
        $value = $this->getValue($field);
        
        // Handle rule with parameters (e.g., max:255)
        $parts = explode(':', $rule);
        $ruleName = $parts[0];
        $parameters = isset($parts[1]) ? explode(',', $parts[1]) : [];

        switch ($ruleName) {
            case 'required':
                if (empty($value) && $value !== '0') {
                    $this->addError($field, 'required');
                }
                break;

            case 'email':
                if (!empty($value) && !filter_var($value, FILTER_VALIDATE_EMAIL)) {
                    $this->addError($field, 'email');
                }
                break;

            case 'min':
                $min = (int)$parameters[0];
                if (!empty($value) && strlen($value) < $min) {
                    $this->addError($field, 'min', ['min' => $min]);
                }
                break;

            case 'max':
                $max = (int)$parameters[0];
                if (!empty($value) && strlen($value) > $max) {
                    $this->addError($field, 'max', ['max' => $max]);
                }
                break;

            case 'numeric':
                if (!empty($value) && !is_numeric($value)) {
                    $this->addError($field, 'numeric');
                }
                break;

            case 'integer':
                if (!empty($value) && !is_int($value) && !ctype_digit($value)) {
                    $this->addError($field, 'integer');
                }
                break;

            case 'min_value':
                $min = (int)$parameters[0];
                if (!empty($value) && (float)$value < $min) {
                    $this->addError($field, 'min_value', ['min' => $min]);
                }
                break;

            case 'max_value':
                $max = (int)$parameters[0];
                if (!empty($value) && (float)$value > $max) {
                    $this->addError($field, 'max_value', ['max' => $max]);
                }
                break;

            case 'in':
                $allowed = $parameters;
                if (!empty($value) && !in_array($value, $allowed)) {
                    $this->addError($field, 'in', ['values' => implode(', ', $allowed)]);
                }
                break;

            case 'not_in':
                $forbidden = $parameters;
                if (!empty($value) && in_array($value, $forbidden)) {
                    $this->addError($field, 'not_in', ['values' => implode(', ', $forbidden)]);
                }
                break;

            case 'same':
                $otherField = $parameters[0];
                $otherValue = $this->getValue($otherField);
                if (!empty($value) && $value !== $otherValue) {
                    $this->addError($field, 'same', ['other' => $otherField]);
                }
                break;

            case 'different':
                $otherField = $parameters[0];
                $otherValue = $this->getValue($otherField);
                if (!empty($value) && $value === $otherValue) {
                    $this->addError($field, 'different', ['other' => $otherField]);
                }
                break;

            case 'regex':
                $pattern = $parameters[0];
                if (!empty($value) && !preg_match($pattern, $value)) {
                    $this->addError($field, 'regex');
                }
                break;

            case 'unique':
                $table = $parameters[0];
                $column = $parameters[1] ?? $field;
                $except = $parameters[2] ?? null;
                
                if (!empty($value)) {
                    $db = Database::getInstance();
                    $sql = "SELECT COUNT(*) as count FROM {$table} WHERE {$column} = ?";
                    $params = [$value];
                    
                    if ($except) {
                        $sql .= " AND id != ?";
                        $params[] = $except;
                    }
                    
                    $result = $db->fetch($sql, $params);
                    if ($result['count'] > 0) {
                        $this->addError($field, 'unique');
                    }
                }
                break;

            case 'exists':
                $table = $parameters[0];
                $column = $parameters[1] ?? $field;
                
                if (!empty($value)) {
                    $db = Database::getInstance();
                    $sql = "SELECT COUNT(*) as count FROM {$table} WHERE {$column} = ?";
                    $result = $db->fetch($sql, [$value]);
                    if ($result['count'] === 0) {
                        $this->addError($field, 'exists');
                    }
                }
                break;

            case 'phone':
                if (!empty($value) && !preg_match('/^(\+90|0)?[5][0-9]{9}$/', $value)) {
                    $this->addError($field, 'phone');
                }
                break;

            case 'date':
                if (!empty($value) && !strtotime($value)) {
                    $this->addError($field, 'date');
                }
                break;

            case 'after':
                $date = $parameters[0];
                if (!empty($value) && strtotime($value) <= strtotime($date)) {
                    $this->addError($field, 'after', ['date' => $date]);
                }
                break;

            case 'before':
                $date = $parameters[0];
                if (!empty($value) && strtotime($value) >= strtotime($date)) {
                    $this->addError($field, 'before', ['date' => $date]);
                }
                break;

            case 'image':
                if (isset($_FILES[$field]) && $_FILES[$field]['error'] === UPLOAD_ERR_OK) {
                    $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
                    $fileType = $_FILES[$field]['type'];
                    
                    if (!in_array($fileType, $allowedTypes)) {
                        $this->addError($field, 'image');
                    }
                }
                break;

            case 'file':
                if (isset($_FILES[$field]) && $_FILES[$field]['error'] === UPLOAD_ERR_OK) {
                    $maxSize = isset($parameters[0]) ? (int)$parameters[0] : 5242880; // 5MB default
                    $fileSize = $_FILES[$field]['size'];
                    
                    if ($fileSize > $maxSize) {
                        $this->addError($field, 'file', ['max' => $maxSize]);
                    }
                }
                break;
        }
    }

    private function getValue($field)
    {
        // Handle nested fields (e.g., user.name)
        if (strpos($field, '.') !== false) {
            $keys = explode('.', $field);
            $value = $this->data;
            
            foreach ($keys as $key) {
                if (is_array($value) && isset($value[$key])) {
                    $value = $value[$key];
                } else {
                    return null;
                }
            }
            
            return $value;
        }

        return $this->data[$field] ?? null;
    }

    private function addError($field, $rule, $parameters = [])
    {
        $message = $this->getMessage($field, $rule, $parameters);
        
        if (!isset($this->errors[$field])) {
            $this->errors[$field] = [];
        }
        
        $this->errors[$field][] = $message;
    }

    private function getMessage($field, $rule, $parameters = [])
    {
        $key = "{$field}.{$rule}";
        
        if (isset($this->messages[$key])) {
            return $this->replacePlaceholders($this->messages[$key], $parameters);
        }

        // Default messages
        $defaultMessages = [
            'required' => 'Bu alan zorunludur.',
            'email' => 'Geçerli bir e-posta adresi giriniz.',
            'min' => 'Bu alan en az :min karakter olmalıdır.',
            'max' => 'Bu alan en fazla :max karakter olmalıdır.',
            'numeric' => 'Bu alan sayısal bir değer olmalıdır.',
            'integer' => 'Bu alan tam sayı olmalıdır.',
            'min_value' => 'Bu alan en az :min olmalıdır.',
            'max_value' => 'Bu alan en fazla :max olmalıdır.',
            'in' => 'Seçilen değer geçersizdir.',
            'not_in' => 'Seçilen değer geçersizdir.',
            'same' => 'Bu alan :other ile aynı olmalıdır.',
            'different' => 'Bu alan :other ile farklı olmalıdır.',
            'regex' => 'Bu alan geçersiz formattadır.',
            'unique' => 'Bu değer zaten kullanılmaktadır.',
            'exists' => 'Seçilen değer geçersizdir.',
            'phone' => 'Geçerli bir telefon numarası giriniz.',
            'date' => 'Geçerli bir tarih giriniz.',
            'after' => 'Bu tarih :date tarihinden sonra olmalıdır.',
            'before' => 'Bu tarih :date tarihinden önce olmalıdır.',
            'image' => 'Bu alan geçerli bir resim dosyası olmalıdır.',
            'file' => 'Dosya boyutu çok büyük.',
        ];

        $message = $defaultMessages[$rule] ?? 'Geçersiz değer.';
        return $this->replacePlaceholders($message, $parameters);
    }

    private function replacePlaceholders($message, $parameters)
    {
        foreach ($parameters as $key => $value) {
            $message = str_replace(":{$key}", $value, $message);
        }
        return $message;
    }
}
