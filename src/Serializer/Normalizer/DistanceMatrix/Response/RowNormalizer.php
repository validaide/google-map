<?php

namespace Ivory\GoogleMap\Serializer\Normalizer\DistanceMatrix\Response;

use Ivory\GoogleMap\Serializer\Normalizer\Normalizer;
use Ivory\GoogleMap\Service\DistanceMatrix\Response\DistanceMatrixElement;
use Ivory\GoogleMap\Service\DistanceMatrix\Response\DistanceMatrixResponse;
use Ivory\GoogleMap\Service\DistanceMatrix\Response\DistanceMatrixRow;
use Ivory\GoogleMap\Service\Elevation\Response\ElevationResponse;
use Ivory\GoogleMap\Service\Elevation\Response\ElevationResult;

class RowNormalizer extends Normalizer
{
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): DistanceMatrixRow
    {
        $row = new DistanceMatrixRow();

        foreach ($data['elements'] as $elementDatum) {
            $row->addElement($this->denormalizer->denormalize($elementDatum, DistanceMatrixElement::class, $format, $context));
        }

        return $row;
    }

    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return DistanceMatrixRow::class === $type;
    }

    public function getSupportedTypes(?string $format): array
    {
        return [
            DistanceMatrixRow::class => true,
        ];
    }
}
