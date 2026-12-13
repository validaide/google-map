<?php

namespace Ivory\Tests\GoogleMap\Serializer\Normalizer;

use Ivory\GoogleMap\Serializer\Normalizer\AddressComponentNormalizer;
use Ivory\GoogleMap\Service\Base\AddressComponent;
use PHPUnit\Framework\TestCase;

class AddressComponentNormalizerTest extends TestCase
{
    private ?AddressComponentNormalizer $normalizer = null;

    protected function setUp(): void
    {
        $this->normalizer = new AddressComponentNormalizer();
    }

    protected function tearDown(): void
    {
        $this->normalizer = null;
    }

    /*****************************************************************************/
    /* Tests
    /*****************************************************************************/

    public function testDenormalizeAddressComponent(): void
    {
        // Act
        $addressComponent = $this->normalizer->denormalize(
            ['long_name' => 'Italy', 'short_name' => 'IT', 'types' => ['country']],
            AddressComponent::class
        );

        // Assert
        $this->assertSame('Italy', $addressComponent->getLongName());
        $this->assertSame('IT', $addressComponent->getShortName());
        $this->assertSame(['country'], $addressComponent->getTypes());
    }

    public function testDenormalizeAddressComponentWithMissingFields(): void
    {
        // Act
        $addressComponent = $this->normalizer->denormalize(['long_name' => 'Italy'], AddressComponent::class);

        // Assert
        $this->assertSame('Italy', $addressComponent->getLongName());
        $this->assertNull($addressComponent->getShortName());
        $this->assertSame([], $addressComponent->getTypes());
    }
}
