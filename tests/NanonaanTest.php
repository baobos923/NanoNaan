<?php
/**
 * Tests for NanoNaan
 */

use PHPUnit\Framework\TestCase;
use Nanonaan\Nanonaan;

class NanonaanTest extends TestCase {
    private Nanonaan $instance;

    protected function setUp(): void {
        $this->instance = new Nanonaan(['verbose' => false]);
    }

    public function testCanCreateInstance(): void {
        $this->assertInstanceOf(Nanonaan::class, $this->instance);
    }

    public function testExecuteReturnsSuccess(): void {
        $result = $this->instance->execute();
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('message', $result);
    }
}
