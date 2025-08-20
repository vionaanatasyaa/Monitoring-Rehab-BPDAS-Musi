<?php

namespace App\Validation;

use CodeIgniter\HTTP\Files\UploadedFile;
use Config\Services; // Import Services

class CustomFileRules
{
    // ... (Metode optionalFile dan optionalMultiFile Anda yang sudah ada)

    /**
     * Custom validation rule to validate optional 4-digit year format.
     *
     * @param string|null $str The value to validate.
     * @return bool True if valid, false otherwise.
     */
    public function validateYearFormat(string $str = null): bool
    {
        // If the string is empty or null, it passes because it's permit_empty
        if (empty($str)) {
            return true;
        }

        // If it's not empty, it must be a numeric value and exactly 4 characters long
        // Use filter_var with FILTER_VALIDATE_INT for a robust integer check
        if (filter_var($str, FILTER_VALIDATE_INT) === false) {
            return false; // Not a valid integer
        }

        // Check if it's exactly 4 digits
        return strlen($str) === 4;
    }
}