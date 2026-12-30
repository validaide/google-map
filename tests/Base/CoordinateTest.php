<?php

/*
 * This file is part of the Ivory Google Map package.
 *
 * (c) Eric GELOEN <geloen.eric@gmail.com>
 *
 * For the full copyright and license information, please read the LICENSE
 * file that was distributed with this source code.
 */

namespace Ivory\Tests\GoogleMap\Base;

use Ivory\GoogleMap\Base\Coordinate;
use Ivory\GoogleMap\Utility\VariableAwareInterface;
use PHPUnit\Framework\TestCase;

/**
 * @author GeLo <geloen.eric@gmail.com>
 */
class CoordinateTest extends TestCase
{
    private ?Coordinate $coordinate = null;

    protected function setUp(): void
    {
        parent::setUp();

        $this->coordinate = new Coordinate();
    }

    protected function tearDown(): void
    {
        $this->coordinate = null;

        parent::tearDown();
    }

    /*****************************************************************************/
    /* Tests
    /*****************************************************************************/

    public function testInheritance()
    {
        $this->assertInstanceOf(VariableAwareInterface::class, $this->coordinate);
    }

    public function testDefaultState()
    {
        $this->assertStringStartsWith('coordinate', $this->coordinate->getVariable());
        $this->assertSame(0.0, $this->coordinate->getLatitude());
        $this->assertSame(0.0, $this->coordinate->getLongitude());
        $this->assertTrue($this->coordinate->isNoWrap());
    }

    public function testInitialState()
    {
        $this->coordinate = new Coordinate($latitude = 1.2, $longitude = 2.3, false);

        $this->assertStringStartsWith('coordinate', $this->coordinate->getVariable());
        $this->assertSame($latitude, $this->coordinate->getLatitude());
        $this->assertSame($longitude, $this->coordinate->getLongitude());
        $this->assertFalse($this->coordinate->isNoWrap());
    }

    public function testLatitude()
    {
        $this->coordinate->setLatitude($latitude = 1.2);

        $this->assertSame($latitude, $this->coordinate->getLatitude());
    }

    public function testLongitude()
    {
        $this->coordinate->setLongitude($longitude = 1.2);

        $this->assertSame($longitude, $this->coordinate->getLongitude());
    }

    public function testNoWrap()
    {
        $this->coordinate->setNoWrap(false);

        $this->assertFalse($this->coordinate->isNoWrap());
    }

    /**
     * @dataProvider formatDegreesProvider
     */
    public function testFormatDegrees(float $degrees, int $decimals, string $expected)
    {
        // Act
        $formatted = Coordinate::formatDegrees($degrees, $decimals);

        // Assert
        $this->assertSame($expected, $formatted);
    }

    public static function formatDegreesProvider(): array
    {
        return [
            'below 0.0001 has no E-notation'  => [-0.00005, 7, '-0.00005'],
            'positive below 0.0001'           => [0.00005, 7, '0.00005'],
            'trailing zeros are trimmed'      => [1.2, 7, '1.2'],
            'whole number has no decimals'    => [10.0, 7, '10'],
            'zero'                            => [0.0, 7, '0'],
            'negative zero after rounding'    => [-0.00000001, 7, '0'],
            'rounded to the given decimals'   => [1.23456781, 6, '1.234568'],
            'no decimals keeps trailing zero' => [100.0, 0, '100'],
        ];
    }
}
