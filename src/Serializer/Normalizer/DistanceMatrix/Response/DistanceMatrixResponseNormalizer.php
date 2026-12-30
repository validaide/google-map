<?php

namespace Ivory\GoogleMap\Serializer\Normalizer\DistanceMatrix\Response;

use Ivory\GoogleMap\Serializer\Normalizer\Normalizer;
use Ivory\GoogleMap\Service\DistanceMatrix\Response\DistanceMatrixResponse;
use Ivory\GoogleMap\Service\DistanceMatrix\Response\DistanceMatrixRow;

class DistanceMatrixResponseNormalizer extends Normalizer
{
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): DistanceMatrixResponse
    {
        $distanceMatrixResponse = new DistanceMatrixResponse();

        $this->setIfPresent('status', $data, $distanceMatrixResponse->setStatus(...));
        $this->setIfPresent('origin_addresses', $data, $distanceMatrixResponse->setOrigins(...));
        $this->setIfPresent('destination_addresses', $data, $distanceMatrixResponse->setDestinations(...));
        foreach ($data['rows'] as $elevationResultData) {
            $distanceMatrixResponse->addRow($this->denormalizer->denormalize($elevationResultData, DistanceMatrixRow::class, $format, $context));
        }

        return $distanceMatrixResponse;
    }

    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return DistanceMatrixResponse::class === $type;
    }

    public function getSupportedTypes(?string $format): array
    {
        return [
            DistanceMatrixResponse::class => true,
        ];
    }
}
