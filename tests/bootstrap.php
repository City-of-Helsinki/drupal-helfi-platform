<?php

/**
 * @file
 * PHPUnit bootstrap.
 *
 * Tests run against the SQLite database in SIMPLETEST_DB. Every connection
 * switches the database file to WAL mode, which fails with "database is
 * locked" when parallel test processes create the file at the same time, and
 * Drupal then silently boots the test without modules. ParaTest includes this
 * file once before it starts its processes, so creating the database here
 * avoids that.
 */

declare(strict_types=1);

$url = getenv('SIMPLETEST_DB') ?: '';

if (str_starts_with($url, 'sqlite://')) {
  // Like Drupal, strip the leading slash of the path: absolute paths start
  // with two slashes, and relative paths are relative to the Drupal root.
  $path = substr((string) parse_url($url, PHP_URL_PATH), 1);

  if ($path !== '' && $path !== ':memory:') {
    if (!str_starts_with($path, '/')) {
      $path = dirname(__DIR__) . '/public/' . $path;
    }
    (new PDO('sqlite:' . $path))->exec('PRAGMA journal_mode=WAL');
  }
}

require dirname(__DIR__) . '/public/core/tests/bootstrap.php';
