<?php

namespace RavenDB\Extensions;

use RavenDB\Type\ExtendedArrayObject;
use RavenDB\Type\TypedArray;
use RavenDB\Type\TypedMap;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\DenormalizerInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerInterface;

class ExtendedObjectArrayNormalizer implements
    NormalizerInterface,
    NormalizerAwareInterface,
    DenormalizerInterface
//    DenormalizerAwareInterface
{
    private ?NormalizerInterface $normalizer = null;
//    private ?DenormalizerInterface $denormalizer = null;

//    public function setDenormalizer(DenormalizerInterface $denormalizer)
//    {
//        $this->denormalizer = $denormalizer;
//    }

    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new $type();

        if ($data) {
            foreach ($data as $key => $item) {
//                $itemObject = $this->denormalizer->denormalize($item, $object->getType(), $format, $context);
                $object->offsetSet($key, $item);
            }
        }

        return $object;
    }

    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return is_a($type, ExtendedArrayObject::class, true);
    }

    public function setNormalizer(NormalizerInterface $normalizer): void
    {
        $this->normalizer = $normalizer;
    }

    public function normalize(mixed $object, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        if (count($object) == 0) {
            return null;
        }

        $result = [];
        foreach ($object as $key => $item) {
            $result[$key] = $this->normalizer->normalize($item, $format, $context);
        }
        return $result;
    }

    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_a($data, ExtendedArrayObject::class);
    }

    public function getSupportedTypes(?string $format): array
    {
        return ['*' => false];
    }
}
