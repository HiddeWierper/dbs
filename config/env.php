<?php
function env_load($path)
{
  if (!is_file($path)) return;
  $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
  if (!$lines) return;

  foreach ($lines as $line) {
    $line = trim($line);
    if ($line === '' || str_starts_with($line, '#')) continue;

    $pos = strpos($line, '=');
    if ($pos === false) continue;

    $key = trim(substr($line, 0, $pos));
    $val = trim(substr($line, $pos + 1));

    if ((str_starts_with($val, '"') && str_ends_with($val, '"')) ||
        (str_starts_with($val, "'") && str_ends_with($val, "'"))) {
      $val = substr($val, 1, -1);
    }

    // Handle comma-separated values as arrays (e.g., EMAIL_TO)
    if (strpos($val, ',') !== false) {
      $val = array_map('trim', explode(',', $val));
    }

    $_ENV[$key] = $val;
  }
}

function env_get($key, $default = null)
{
  return $_ENV[$key] ?? $default;
}

env_load(__DIR__ . '/../.env');