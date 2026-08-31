<?php

namespace Drupal\hello_world\Controller;

use Drupal\Core\Controller\ControllerBase;

/**
 * Returns responses for Hello World routes.
 */
class HelloController extends ControllerBase {

  /**
   * Builds the hello response.
   *
   * @return array
   *   A render array containing the greeting.
   */
  public function hello(): array {
    return [
      '#markup' => $this->t('Hello, @name!', ['@name' => 'World']),
    ];
  }

}
