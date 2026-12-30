<?php

/*
 * This file is part of the Ivory Google Map package.
 *
 * (c) Eric GELOEN <geloen.eric@gmail.com>
 *
 * For the full copyright and license information, please read the LICENSE
 * file that was distributed with this source code.
 */

namespace Ivory\Tests\GoogleMap\Helper\Renderer\Image\Base;

use Ivory\GoogleMap\Base\Coordinate;
use Ivory\GoogleMap\Helper\Renderer\Image\Base\CoordinateRenderer;
use PHPUnit\Framework\TestCase;

/**
 * @author GeLo <geloen.eric@gmail.com>
 */
class CoordinateRendererTest extends TestCase
{
    private ?CoordinateRenderer $coordinateRenderer = null;

    protected function setUp(): void
    {
        parent::setUp();

        $this->coordinateRenderer = new CoordinateRenderer();
    }

    protected function tearDown(): void
    {
        $this->coordinateRenderer = null;

        parent::tearDown();
    }

    /*****************************************************************************/
    /* Tests
    /*****************************************************************************/

    public function testRender()
    {
        $this->assertSame(
            '1.234568,2.345679',
            $this->coordinateRenderer->render(new Coordinate(1.23456781, 2.34567891))
        );
    }

    public function testRenderWithDegreesBelowOneTenThousandth()
    {
        // Arrange
        $coordinate = new Coordinate(51.4779, -0.00005);

        // Act
        $rendered = $this->coordinateRenderer->render($coordinate);

        // Assert
        $this->assertSame('51.4779,-0.00005', $rendered);
    }
}
