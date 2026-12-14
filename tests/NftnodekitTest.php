<?php
/**
 * Tests for NFTNodeKit
 */

use PHPUnit\Framework\TestCase;
use Nftnodekit\Nftnodekit;

class NftnodekitTest extends TestCase {
    private Nftnodekit $instance;

    protected function setUp(): void {
        $this->instance = new Nftnodekit(['verbose' => false]);
    }

    public function testCanCreateInstance(): void {
        $this->assertInstanceOf(Nftnodekit::class, $this->instance);
    }

    public function testExecuteReturnsSuccess(): void {
        $result = $this->instance->execute();
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('message', $result);
    }
}
