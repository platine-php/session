<?php

declare(strict_types=1);

namespace Platine\Test\Session;

use Platine\Dev\PlatineTestCase;
use Platine\Session\Configuration;
use Platine\Session\Storage\NullStorage;

/**
 * NullStorage class tests
 *
 * @group core
 * @group session
 */
class NullStorageTest extends PlatineTestCase
{
    public function testRead(): void
    {
        $cfg = $this->getMockInstance(Configuration::class);

        $ac = new NullStorage($cfg);

        $content = $ac->read('foo');
        $this->assertEmpty($content);
    }

    public function testWrite(): void
    {
        $cfg = $this->getMockInstance(Configuration::class);

        $ac = new NullStorage($cfg);
        $result = $ac->write('foo', 'data');
        $this->assertTrue($result);
    }


    public function testDestroy(): void
    {
        $cfg = $this->getMockInstance(Configuration::class);

        $ac = new NullStorage($cfg);

        $this->assertTrue($ac->destroy('ffoo'));
    }

    public function testClose(): void
    {
        $cfg = $this->getMockInstance(Configuration::class);

        $ac = new NullStorage($cfg);

        $this->assertTrue($ac->close());
    }

    public function testCreateSid(): void
    {
        $cfg = $this->getMockInstance(Configuration::class);

        $ac = new NullStorage($cfg);

        $this->assertEquals(16, strlen($ac->create_sid()));
    }

    public function testGc(): void
    {
        $cfg = $this->getMockInstance(Configuration::class);

        $ac = new NullStorage($cfg);

        $this->assertEquals(0, $ac->gc(1200));
    }

    public function testUpdateTimestamp(): void
    {
        $cfg = $this->getMockInstance(Configuration::class);

        $ac = new NullStorage($cfg);

        $this->assertTrue($ac->updateTimestamp('sid', 'data'));
    }

    public function testValidateId(): void
    {
        $cfg = $this->getMockInstance(Configuration::class);

        $ac = new NullStorage($cfg);

        $this->assertTrue($ac->validateId('sid'));
    }
}
