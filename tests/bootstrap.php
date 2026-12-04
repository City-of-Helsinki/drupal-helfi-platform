<?php

/**
 * @file
 * PHPUnit bootstrap.
 *
 * Creates the SQLite database before ParaTest starts its processes. Otherwise
 * they race to create it, and tests randomly fail with "database is locked".
 */

declare(strict_types=1);

$url = getenv('SIMPLETEST_DB') ?: '';

if (str_starts_with($url, 'sqlite://')) {
  $path = substr((string) parse_url($url, PHP_URL_PATH), 1);

  if ($path !== '' && $path !== ':memory:') {
    if (!str_starts_with($path, '/')) {
      $path = dirname(__DIR__) . '/public/' . $path;
    }
    (new PDO('sqlite:' . $path))->exec('PRAGMA journal_mode=WAL');
  }
}

require_once dirname(__DIR__) . '/public/core/tests/bootstrap.php';
