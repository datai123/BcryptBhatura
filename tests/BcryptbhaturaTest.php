<?php
/**
 * Tests for BcryptBhatura
 */

use PHPUnit\Framework\TestCase;
use Bcryptbhatura\Bcryptbhatura;

class BcryptbhaturaTest extends TestCase {
    private Bcryptbhatura $instance;

    protected function setUp(): void {
        $this->instance = new Bcryptbhatura(['verbose' => false]);
    }

    public function testCanCreateInstance(): void {
        $this->assertInstanceOf(Bcryptbhatura::class, $this->instance);
    }

    public function testExecuteReturnsSuccess(): void {
        $result = $this->instance->execute();
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('message', $result);
    }
}
