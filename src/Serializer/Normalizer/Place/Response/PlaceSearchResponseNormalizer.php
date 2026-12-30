<?php

namespace Ivory\GoogleMap\Serializer\Normalizer\Place\Response;

use Ivory\GoogleMap\Service\Place\Base\Place;
use Ivory\GoogleMap\Service\Place\Search\Response\PlaceSearchResponse;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerInterface;

class PlaceSearchResponseNormalizer implements DenormalizerAwareInterface, DenormalizerInterface
{
    use DenormalizerAwareTrait;

    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): PlaceSearchResponse
    {
        $term = new PlaceSearchResponse();

        $term->setStatus($data['status']);
        $term->setHtmlAttributions($data['html_attributions']);
        foreach ($data['results'] as $resultData) {
            $term->addResult($this->denormalizer->denormalize($resultData, Place::class, $format, $context));
        }

        return $term;
    }

    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return PlaceSearchResponse::class === $type;
    }

    public function getSupportedTypes(?string $format): array
    {
        return [
            PlaceSearchResponse::class => true,
        ];
    }
}
