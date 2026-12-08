<?php

namespace Ivory\GoogleMap\Serializer\Normalizer\Overlay;

use Ivory\GoogleMap\Base\Bound;
use Ivory\GoogleMap\Overlay\EncodedPolyline;
use Ivory\GoogleMap\Serializer\Normalizer\Normalizer;
use Ivory\GoogleMap\Service\Direction\Response\DirectionRoute;

class EncodedPolylineNormalizer extends Normalizer
{
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): EncodedPolyline
    {
        return new EncodedPolyline($data['points']);
    }

    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return EncodedPolyline::class === $type;
    }

    public function getSupportedTypes(?string $format): array
    {
        return [
            EncodedPolyline::class => true,
        ];
    }
}
