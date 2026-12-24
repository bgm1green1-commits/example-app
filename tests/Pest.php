<?php

use Pest\Exceptions\InvalidPestCommand;
use Pest\TestSuite;
use Tests\TestCase;

try {
    TestSuite::getInstance();
} catch (InvalidPestCommand) {
    return;
}

pest()->extend(TestCase::class)
    ->in('Browser');
