<?php

namespace RavenDB\Extensions;

use RavenDB\Documents\RavenVector;
use Symfony\Component\Serializer\Normalizer\DenormalizerInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerInterface;

class RavenVectorNormalizer implements NormalizerInterface, DenormalizerInterface
{
    public function normalize(mixed $object, ?string $format = null, array $context = []): array
    {
        return [RavenVector::VECTOR_PROPERTY_NAME => $object->getEmbedding()];
    }

    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return $data instanceof RavenVector;
    }

    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): RavenVector
    {
        return new RavenVector($data[RavenVector::VECTOR_PROPERTY_NAME] ?? $data);
    }

    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return is_a($type, RavenVector::class, true) && is_array($data);
    }

    public function getSupportedTypes(?string $format): array
    {
        return [RavenVector::class => true];
    }
}
