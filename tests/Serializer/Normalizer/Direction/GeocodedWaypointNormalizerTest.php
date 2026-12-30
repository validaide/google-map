<?php

namespace Ivory\Tests\GoogleMap\Serializer\Normalizer\Direction;

use Ivory\GoogleMap\Serializer\Normalizer\Direction\GeocodedWaypointNormalizer;
use Ivory\GoogleMap\Service\Direction\Response\DirectionGeocoded;
use Ivory\GoogleMap\Service\Direction\Response\DirectionGeocodedStatus;
use Ivory\GoogleMap\Service\Direction\Response\DirectionGeocodedType;
use PHPUnit\Framework\TestCase;

class GeocodedWaypointNormalizerTest extends TestCase
{
    private ?GeocodedWaypointNormalizer $normalizer = null;

    protected function setUp(): void
    {
        $this->normalizer = new GeocodedWaypointNormalizer();
    }

    protected function tearDown(): void
    {
        $this->normalizer = null;
    }

    /*****************************************************************************/
    /* Tests
    /*****************************************************************************/

    public function testDenormalizeGeocodedWaypoint(): void
    {
        // Act
        $geocodedWaypoint = $this->normalizer->denormalize(
            ['geocoder_status' => DirectionGeocodedStatus::OK, 'place_id' => 'place-id', 'types' => [DirectionGeocodedType::ROUTE]],
            DirectionGeocoded::class
        );

        // Assert
        $this->assertSame(DirectionGeocodedStatus::OK, $geocodedWaypoint->getStatus());
        $this->assertSame('place-id', $geocodedWaypoint->getPlaceId());
        $this->assertSame([DirectionGeocodedType::ROUTE], $geocodedWaypoint->getTypes());
    }

    public function testDenormalizeWaypointThatCouldNotBeGeocoded(): void
    {
        // Act
        $geocodedWaypoint = $this->normalizer->denormalize(['geocoder_status' => DirectionGeocodedStatus::ZERO_RESULTS], DirectionGeocoded::class);

        // Assert
        $this->assertSame(DirectionGeocodedStatus::ZERO_RESULTS, $geocodedWaypoint->getStatus());
        $this->assertNull($geocodedWaypoint->getPlaceId());
        $this->assertSame([], $geocodedWaypoint->getTypes());
    }
}
