<?php
declare(strict_types=1);

function json_response(int $status, array $payload): void
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

function json_input(): array
{
    $raw = file_get_contents('php://input');
    if ($raw === '' || $raw === false) {
        return [];
    }
    $data = json_decode($raw, true);
    if (!is_array($data)) {
        json_response(400, ['success' => false, 'message' => 'JSON tidak valid.']);
    }
    return $data;
}

function text_value(array $data, string $key, int $max = 255): string
{
    $value = trim((string)($data[$key] ?? ''));
    if ($value === '' || mb_strlen($value) > $max) {
        json_response(422, ['success' => false, 'message' => "Data {$key} tidak valid."]);
    }
    return $value;
}

function positive_int(array $data, string $key): int
{
    $value = filter_var($data[$key] ?? null, FILTER_VALIDATE_INT, [
        'options' => ['min_range' => 1],
    ]);
    if ($value === false) {
        json_response(422, ['success' => false, 'message' => "Data {$key} tidak valid."]);
    }
    return (int)$value;
}

function decimal_value(array $data, string $key): float
{
    $value = filter_var($data[$key] ?? null, FILTER_VALIDATE_FLOAT);
    if ($value === false || $value < 0) {
        json_response(422, ['success' => false, 'message' => "Data {$key} tidak valid."]);
    }
    return (float)$value;
}

function valid_date(string $value): bool
{
    $date = DateTimeImmutable::createFromFormat('Y-m-d', $value);
    return $date && $date->format('Y-m-d') === $value;
}

function normalize_allergens(mixed $value): array
{
    if (is_string($value)) {
        $value = array_filter(array_map('trim', explode(',', $value)));
    }
    if (!is_array($value)) {
        json_response(422, ['success' => false, 'message' => 'Daftar alergen tidak valid.']);
    }
    $allowed = ['kacang', 'udang', 'telur', 'susu'];
    $normalized = [];
    foreach ($value as $item) {
        $item = strtolower(trim((string)$item));
        if ($item !== '' && in_array($item, $allowed, true)) {
            $normalized[] = $item;
        }
    }
    return array_values(array_unique($normalized));
}
