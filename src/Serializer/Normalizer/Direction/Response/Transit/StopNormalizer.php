<?php

namespace Ivory\GoogleMap\Serializer\Normalizer\Direction\Response\Transit;

use Ivory\GoogleMap\Base\Coordinate;
use Ivory\GoogleMap\Serializer\Normalizer\Normalizer;
use Ivory\GoogleMap\Service\Direction\Response\Transit\DirectionTransitStop;

class StopNormalizer extends Normalizer
{
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): DirectionTransitStop
    {
        $details = new DirectionTransitStop();

        $this->setIfPresent('name', $data, $details->setName(...));
        $this->setIfPresentDenormalize('location', $data, $details->setLocation(...), Coordinate::class, $format, $context);

        return $details;
    }

    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return DirectionTransitStop::class === $type;
    }

    public function getSupportedTypes(?string $format): array
    {
        return [
            DirectionTransitStop::class => true,
        ];
    }
}
