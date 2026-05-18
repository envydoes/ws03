<?php

namespace Framework;

class Validation {
    
    /**
     * Validate a string within min and max length
     * 
     * @param string $value The value to validate
     * @param int $min Minimum length (default: 1)
     * @param int $max Maximum length (default: INF)
     * @return bool
     */
    public static function string($value, $min = 1, $max = INF) {
        if (!is_string($value)) {
            return false;
        }
        
        $value = trim($value);
        $length = strlen($value);
        
        return $length >= $min && $length <= $max;
    }
    
    /**
     * Validate an email address
     * 
     * @param string $value The email value to validate
     * @return mixed
     */
    public static function email($value) {
        $value = trim($value);
        
        return filter_var($value, FILTER_VALIDATE_EMAIL);
    }
    
    /**
     * Check if two values match
     * 
     * @param string $value1 First value
     * @param string $value2 Second value
     * @return bool
     */
    public static function match($value1, $value2) {
        $value1 = trim($value1);
        $value2 = trim($value2);
        
        return $value1 === $value2;
    }
}
?>
