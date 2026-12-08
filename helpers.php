<?php
declare(strict_types=1);

function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function showCode(string $code): void
{
    echo '<pre><code>' . e($code) . '</code></pre>';
}


// Read POST fields into an associative array and trim surrounding whitespace.
function cleanContact(array $input): array
{
    $data = [];
    foreach (['name', 'email', 'subject', 'message'] as $key) {
        $data[$key] = isset($input[$key]) && is_string($input[$key]) ? trim($input[$key]) : '';
    }
    return $data;
}

function validateContact(array $data): array
{
    $errors = [];
    foreach (['name' => [2, 100, 'Name'], 'subject' => [3, 150, 'Subject'], 'message' => [10, 5000, 'Message']] as $key => [$min, $max, $label]) {
        $length = mb_strlen($data[$key], 'UTF-8');
        if ($length < $min || $length > $max) {
            $errors[$key] = "$label must be between $min and $max characters.";
        }
    }
    if (strlen($data['email']) > 254 || !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Enter a valid email address, such as student@example.com.';
    }
    return $errors;
}
