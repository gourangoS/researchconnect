<?php
// Small helper functions used in controllers and views.

// Make text safe to print in HTML
function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

// Build a link like index.php?page=login
function url(string $page, array $params = []): string
{
    return 'index.php?' . http_build_query(array_merge(['page' => $page], $params));
}

// Save a message for the next page, or read (and clear) it
function flash(?string $message = null): ?string
{
    if ($message !== null) {
        $_SESSION['flash'] = $message;
        return null;
    }
    $saved = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $saved;
}

// The red message under a field (empty when there is no error)
function err(array $errors, string $key): string
{
    return '<span class="error">' . e($errors[$key] ?? '') . '</span>';
}

// Adds the "invalid" class (red border) when the field has an error
function invalid(array $errors, string $key): string
{
    return isset($errors[$key]) ? 'invalid' : '';
}

// Builds <option> tags for a dropdown
function options(array $list, string $selected = ''): string
{
    $html = '<option value="">Select</option>';
    foreach ($list as $item) {
        $isSelected = ($item === $selected) ? ' selected' : '';
        $html .= '<option value="' . e($item) . '"' . $isSelected . '>' . e($item) . '</option>';
    }
    return $html;
}

// Same dropdown, but the value is an id and the text is a name
function optionsById(array $rows, string $selected = ''): string
{
    $html = '<option value="">Select</option>';
    foreach ($rows as $row) {
        $isSelected = ((string) $row['id'] === $selected) ? ' selected' : '';
        $html .= '<option value="' . e($row['id']) . '"' . $isSelected . '>' . e($row['name']) . '</option>';
    }
    return $html;
}

// True if the text is a real date (YYYY-MM-DD) that is today or later
function isFutureDate(string $date): bool
{
    $parsed = DateTime::createFromFormat('Y-m-d', $date);
    return $parsed && $parsed->format('Y-m-d') === $date && $date >= date('Y-m-d');
}
