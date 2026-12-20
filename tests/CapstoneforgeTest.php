<?php
/**
 * Tests for capstoneforge
 */

use PHPUnit\Framework\TestCase;
use Capstoneforge\Capstoneforge;

class CapstoneforgeTest extends TestCase {
    private Capstoneforge $instance;

    protected function setUp(): void {
        $this->instance = new Capstoneforge(['verbose' => false]);
    }

    public function testCanCreateInstance(): void {
        $this->assertInstanceOf(Capstoneforge::class, $this->instance);
    }

    public function testExecuteReturnsSuccess(): void {
        $result = $this->instance->execute();
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('message', $result);
    }
}
