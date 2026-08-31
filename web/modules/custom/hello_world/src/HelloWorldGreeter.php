<?php

namespace Drupal\hello_world;

/**
 * Provides greeting messages for the Hello World module.
 */
class HelloWorldGreeter {

  /**
   * Builds a greeting for a name.
   */
  public function greet(string $name): string {
    $name = trim($name);
    if ($name === '') {
      $name = 'World';
    }

    return "Hello, {$name}!";
  }

}
