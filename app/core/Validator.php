<?php
/**
 * Validator — Input Validation & File Upload Validation
 * 
 * Usage:
 *   $v = new Validator($_POST, [
 *       'name'  => 'required|min:2|max:100',
 *       'email' => 'required|email|unique:users,email',
 *       'age'   => 'numeric|min_val:18',
 *   ]);
 * 
 *   if ($v->fails()) {
 *       // $v->errors()  → ['name' => 'Name is required.', ...]
 *       // $v->firstError() → 'Name is required.'
 *   }
 * 
 * File validation:
 *   $result = Validator::validateFile($_FILES['resume'], 'resume');
 *   if ($result !== true) { echo $result; } // error message
 */
class Validator
{
    private array $data;
    private array $rules;
    private array $errors = [];

    /**
     * @param array $data  Input data (typically $_POST)
     * @param array $rules Validation rules keyed by field name
     */
    public function __construct(array $data, array $rules)
    {
        $this->data  = $data;
        $this->rules = $rules;
        $this->run();
    }

    /**
     * Check if validation failed.
     */
    public function fails(): bool
    {
        return !empty($this->errors);
    }

    /**
     * Get all validation errors (field => first error message).
     */
    public function errors(): array
    {
        return $this->errors;
    }

    /**
     * Get the error for a specific field.
     */
    public function error(string $field): ?string
    {
        return $this->errors[$field] ?? null;
    }

    /**
     * Get the first error message across all fields.
     */
    public function firstError(): ?string
    {
        return $this->errors ? reset($this->errors) : null;
    }

    // ─── Validation Runner ──────────────────────────────────

    private function run(): void
    {
        foreach ($this->rules as $field => $ruleString) {
            $rules = explode('|', $ruleString);
            $label = $this->humanize($field);
            $value = $this->data[$field] ?? null;

            foreach ($rules as $rule) {
                // Parse rule:param format
                $param = null;
                if (str_contains($rule, ':')) {
                    [$rule, $param] = explode(':', $rule, 2);
                }

                $error = $this->applyRule($field, $value, $rule, $param, $label);
                if ($error) {
                    $this->errors[$field] = $error;
                    break;  // Stop at first error per field
                }
            }
        }
    }

    private function applyRule(string $field, $value, string $rule, ?string $param, string $label): ?string
    {
        return match ($rule) {
            'required'   => $this->ruleRequired($value, $label),
            'email'      => $this->ruleEmail($value, $label),
            'min'        => $this->ruleMin($value, (int)$param, $label),
            'max'        => $this->ruleMax($value, (int)$param, $label),
            'min_val'    => $this->ruleMinVal($value, (float)$param, $label),
            'max_val'    => $this->ruleMaxVal($value, (float)$param, $label),
            'numeric'    => $this->ruleNumeric($value, $label),
            'integer'    => $this->ruleInteger($value, $label),
            'url'        => $this->ruleUrl($value, $label),
            'date'       => $this->ruleDate($value, $label),
            'in'         => $this->ruleIn($value, $param, $label),
            'unique'     => $this->ruleUnique($value, $param, $label, $field),
            'confirmed'  => $this->ruleConfirmed($field, $label),
            'alpha_num'  => $this->ruleAlphaNum($value, $label),
            'slug'       => $this->ruleSlug($value, $label),
            default      => null,  // Unknown rules are silently skipped
        };
    }

    // ─── Individual Rule Methods ────────────────────────────

    private function ruleRequired($value, string $label): ?string
    {
        if ($value === null || $value === '' || (is_array($value) && empty($value))) {
            return "{$label} is required.";
        }
        return null;
    }

    private function ruleEmail($value, string $label): ?string
    {
        if ($value && !filter_var($value, FILTER_VALIDATE_EMAIL)) {
            return "{$label} must be a valid email address.";
        }
        return null;
    }

    private function ruleMin($value, int $min, string $label): ?string
    {
        if ($value && mb_strlen($value) < $min) {
            return "{$label} must be at least {$min} characters.";
        }
        return null;
    }

    private function ruleMax($value, int $max, string $label): ?string
    {
        if ($value && mb_strlen($value) > $max) {
            return "{$label} must not exceed {$max} characters.";
        }
        return null;
    }

    private function ruleMinVal($value, float $min, string $label): ?string
    {
        if ($value !== null && $value !== '' && (float)$value < $min) {
            return "{$label} must be at least {$min}.";
        }
        return null;
    }

    private function ruleMaxVal($value, float $max, string $label): ?string
    {
        if ($value !== null && $value !== '' && (float)$value > $max) {
            return "{$label} must not exceed {$max}.";
        }
        return null;
    }

    private function ruleNumeric($value, string $label): ?string
    {
        if ($value !== null && $value !== '' && !is_numeric($value)) {
            return "{$label} must be a number.";
        }
        return null;
    }

    private function ruleInteger($value, string $label): ?string
    {
        if ($value !== null && $value !== '' && filter_var($value, FILTER_VALIDATE_INT) === false) {
            return "{$label} must be a whole number.";
        }
        return null;
    }

    private function ruleUrl($value, string $label): ?string
    {
        if ($value && !filter_var($value, FILTER_VALIDATE_URL)) {
            return "{$label} must be a valid URL.";
        }
        return null;
    }

    private function ruleDate($value, string $label): ?string
    {
        if ($value && strtotime($value) === false) {
            return "{$label} must be a valid date.";
        }
        return null;
    }

    private function ruleIn($value, string $allowed, string $label): ?string
    {
        $options = explode(',', $allowed);
        if ($value && !in_array($value, $options, true)) {
            return "{$label} must be one of: " . implode(', ', $options) . '.';
        }
        return null;
    }

    private function ruleUnique($value, string $param, string $label, string $field): ?string
    {
        if (!$value) return null;

        // Format: unique:table,column or unique:table,column,except_id
        $parts    = explode(',', $param);
        $table    = $parts[0];
        $column   = $parts[1] ?? $field;
        $exceptId = $parts[2] ?? null;

        $sql    = "SELECT COUNT(*) FROM `{$table}` WHERE `{$column}` = ?";
        $params = [$value];

        if ($exceptId) {
            $sql      .= " AND `id` != ?";
            $params[] = $exceptId;
        }

        $count = db()->fetchColumn($sql, $params);
        if ($count > 0) {
            return "{$label} is already taken.";
        }
        return null;
    }

    private function ruleConfirmed(string $field, string $label): ?string
    {
        $confirmation = $this->data[$field . '_confirmation'] ?? null;
        $value        = $this->data[$field] ?? null;
        if ($value && $value !== $confirmation) {
            return "{$label} confirmation does not match.";
        }
        return null;
    }

    private function ruleAlphaNum($value, string $label): ?string
    {
        if ($value && !ctype_alnum($value)) {
            return "{$label} must contain only letters and numbers.";
        }
        return null;
    }

    private function ruleSlug($value, string $label): ?string
    {
        if ($value && !preg_match('/^[a-z0-9]+(?:-[a-z0-9]+)*$/', $value)) {
            return "{$label} must be a valid URL slug (lowercase, hyphens, no spaces).";
        }
        return null;
    }

    // ─── File Upload Validation ─────────────────────────────

    /**
     * Validate an uploaded file by MIME type + extension whitelist.
     *
     * @param array  $file  $_FILES['field'] entry
     * @param string $type  'resume' or 'image'
     * @return true|string  true if valid, error message string if not
     */
    public static function validateFile(array $file, string $type = 'image')
    {
        // Check for upload errors
        if ($file['error'] !== UPLOAD_ERR_OK) {
            return match ($file['error']) {
                UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE => 'File is too large.',
                UPLOAD_ERR_NO_FILE => 'No file was uploaded.',
                default => 'File upload failed. Please try again.',
            };
        }

        // Check file size
        $maxSize = config('uploads.max_size');
        if ($file['size'] > $maxSize) {
            $maxMB = round($maxSize / (1024 * 1024), 1);
            return "File must be smaller than {$maxMB} MB.";
        }

        // Determine allowed extensions and MIME types
        $allowedExt   = config("uploads.allowed_{$type}_ext") ?? [];
        $allowedMimes = config("uploads.allowed_{$type}_mimes") ?? [];

        // Check extension
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, $allowedExt, true)) {
            return 'File type not allowed. Accepted: ' . implode(', ', $allowedExt) . '.';
        }

        // Check MIME type using finfo (server-side, not trusting the browser)
        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime  = $finfo->file($file['tmp_name']);
        if (!in_array($mime, $allowedMimes, true)) {
            return 'File content type is not allowed.';
        }

        return true;
    }

    /**
     * Move a validated uploaded file to the uploads directory.
     * Returns the relative path (for DB storage) or false on failure.
     *
     * @param array  $file      $_FILES['field'] entry
     * @param string $subdir    Subdirectory under uploads/ (e.g., 'resumes', 'logos', 'banners')
     * @return string|false     Relative path like 'resumes/a1b2c3d4.pdf'
     */
    public static function moveUploadedFile(array $file, string $subdir = 'general')
    {
        $uploadBase = config('uploads.path');
        $targetDir  = $uploadBase . '/' . $subdir;

        // Create directory if it doesn't exist
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0755, true);
        }

        // Generate a unique filename to prevent overwrites and hide original name
        $ext      = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $filename = bin2hex(random_bytes(16)) . '.' . $ext;
        $fullPath = $targetDir . '/' . $filename;

        if (move_uploaded_file($file['tmp_name'], $fullPath)) {
            return $subdir . '/' . $filename;
        }

        return false;
    }

    // ─── Sanitization Helpers ───────────────────────────────

    /**
     * Sanitize rich-text HTML content (for CMS pages).
     * Uses a whitelist approach — strips everything except allowed tags and attributes.
     * 
     * Note: For production, integrate HTMLPurifier via Composer for robust sanitization.
     * This is a basic fallback.
     */
    public static function sanitizeHtml(string $html): string
    {
        // Allow a safe subset of HTML tags
        $allowed = '<h1><h2><h3><h4><h5><h6><p><br><strong><b><em><i><u>'
                 . '<ul><ol><li><a><img><blockquote><pre><code><hr><table>'
                 . '<thead><tbody><tr><th><td><span><div>';

        $clean = strip_tags($html, $allowed);

        // Remove any on* event attributes (onclick, onload, etc.)
        $clean = preg_replace('/\s+on\w+\s*=\s*["\'][^"\']*["\']/i', '', $clean);

        // Remove javascript: URLs
        $clean = preg_replace('/href\s*=\s*["\']javascript:[^"\']*["\']/i', 'href="#"', $clean);
        $clean = preg_replace('/src\s*=\s*["\']javascript:[^"\']*["\']/i', 'src=""', $clean);

        return $clean;
    }

    // ─── Utility ────────────────────────────────────────────

    /**
     * Convert a field name to a human-readable label.
     * e.g., 'company_name' → 'Company name'
     */
    private function humanize(string $field): string
    {
        return ucfirst(str_replace('_', ' ', $field));
    }
}
