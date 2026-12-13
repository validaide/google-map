<?php

namespace Ivory\GoogleMap\Serializer\Normalizer;

use Ivory\GoogleMap\Service\Base\AddressComponent;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerInterface;

class AddressComponentNormalizer implements DenormalizerAwareInterface, DenormalizerInterface
{
    use DenormalizerAwareTrait;

    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): AddressComponent
    {
        $addressComponent = new AddressComponent();

        $addressComponent->setLongName($data['long_name'] ?? null);
        $addressComponent->setShortName($data['short_name'] ?? null);
        $addressComponent->setTypes($data['types'] ?? []);

        return $addressComponent;
    }

    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return AddressComponent::class === $type;
    }

    public function getSupportedTypes(?string $format): array
    {
        return [
            AddressComponent::class => true,
        ];
    }
}
