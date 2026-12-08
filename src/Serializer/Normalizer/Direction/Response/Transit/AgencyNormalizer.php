<?php

namespace Ivory\GoogleMap\Serializer\Normalizer\Direction\Response\Transit;

use Ivory\GoogleMap\Serializer\Normalizer\Normalizer;
use Ivory\GoogleMap\Service\Direction\Response\Transit\DirectionTransitAgency;

class AgencyNormalizer extends Normalizer
{
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): DirectionTransitAgency
    {
        $details = new DirectionTransitAgency();

        $this->setIfPresent('name', $data, $details->setName(...));
        $this->setIfPresent('phone', $data, $details->setPhone(...));
        $this->setIfPresent('url', $data, $details->setUrl(...));

        return $details;
    }

    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return DirectionTransitAgency::class === $type;
    }

    public function getSupportedTypes(?string $format): array
    {
        return [
            DirectionTransitAgency::class => true,
        ];
    }
}
