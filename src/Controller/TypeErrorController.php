<?php

declare(strict_types=1);

namespace Drupal\test_typeerror\Controller;

use Drupal\Core\Controller\ControllerBase;

/**
 * Controller for triggering TypeError exceptions.
 */
final class TypeErrorController extends ControllerBase {

  /**
   * Triggers a TypeError by passing wrong type to typed parameter.
   */
  public function trigger(): never {
    $value = $this->getUserInput();
    $this->causeTypeError($value);
    throw new \LogicException('Should not reach here');
  }

  /**
   * Gets user input which PHPStan cannot analyze statically.
   *
   * @return mixed
   *   A value that will cause a TypeError.
   */
  private function getUserInput(): mixed {
    return 'string value';
  }

  /**
   * Helper method with strict type hint.
   *
   * @param int $requiredInt
   *   An integer value.
   */
  private function causeTypeError(int $requiredInt): void {
    error_log('Value: ' . $requiredInt);
  }

}
