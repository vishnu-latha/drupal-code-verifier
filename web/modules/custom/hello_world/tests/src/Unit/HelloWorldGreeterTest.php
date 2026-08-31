<?php

namespace Drupal\Tests\hello_world\Unit;

use Drupal\Tests\UnitTestCase;
use Drupal\hello_world\HelloWorldGreeter;

/**
 * Tests HelloWorldGreeter.
 *
 * @group hello_world
 */
class HelloWorldGreeterTest extends UnitTestCase {

  /**
   * Tests greet() with a regular name.
   */
  public function testGreetWithName(): void {
    $greeter = new HelloWorldGreeter();
    $this->assertSame('Hello, Vishnu!', $greeter->greet('Vishnu'));
    $this->assertSame('Hello, Drupal!', $greeter->greet('Drupal'));
  }

  /**
   * Tests greet() fallback for empty or whitespace names.
   */
  public function testGreetWithEmptyNameFallsBackToWorld(): void {
    $greeter = new HelloWorldGreeter();
    $this->assertSame('Hello, World!', $greeter->greet(''));
    $this->assertSame('Hello, World!', $greeter->greet('   '));
  }

}
