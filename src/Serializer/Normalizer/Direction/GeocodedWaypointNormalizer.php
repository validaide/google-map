<?php

namespace Ivory\GoogleMap\Serializer\Normalizer\Direction;

use Ivory\GoogleMap\Service\Direction\Response\DirectionGeocoded;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerInterface;

class GeocodedWaypointNormalizer implements DenormalizerAwareInterface, DenormalizerInterface
{
    use DenormalizerAwareTrait;

    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): DirectionGeocoded
    {
        $geocodedWaypoint = new DirectionGeocoded();

        if (!empty($data)) {
            $geocodedWaypoint->setStatus($data['geocoder_status'] ?? null);
            $geocodedWaypoint->setPlaceId($data['place_id'] ?? null);
            $geocodedWaypoint->setTypes($data['types'] ?? []);
        }

        return $geocodedWaypoint;
    }

    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return DirectionGeocoded::class === $type;
    }

    public function getSupportedTypes(?string $format): array
    {
        return [
            DirectionGeocoded::class => true,
        ];
    }
}
