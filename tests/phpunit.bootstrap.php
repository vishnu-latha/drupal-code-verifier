<?php

declare(strict_types=1);

$root = dirname(__DIR__);
$drupalBootstraps = [
  $root . '/web/core/tests/bootstrap.php',
  $root . '/vendor/drupal/core/tests/bootstrap.php',
];

foreach ($drupalBootstraps as $bootstrap) {
  if (file_exists($bootstrap)) {
    require_once $bootstrap;
    return;
  }
}

$vendorAutoload = $root . '/vendor/autoload.php';
if (file_exists($vendorAutoload)) {
  require_once $vendorAutoload;
}

spl_autoload_register(static function (string $class): void {
  $prefix = 'Drupal\\hello_world\\';
  if (strpos($class, $prefix) !== 0) {
    return;
  }

  $relative = substr($class, strlen($prefix));
  $path = dirname(__DIR__) . '/web/modules/custom/hello_world/src/' . str_replace('\\', '/', $relative) . '.php';
  if (file_exists($path)) {
    require_once $path;
  }
});
