<?php

namespace RavenDB\Extensions;

use RavenDB\Type\ExtendedArrayObject;
use RavenDB\Type\TypedArray;
use RavenDB\Type\TypedMap;
use Symfony\Component\Serializer\Exception\CircularReferenceException;
use Symfony\Component\Serializer\Exception\ExceptionInterface;
use Symfony\Component\Serializer\Exception\InvalidArgumentException;
use Symfony\Component\Serializer\Exception\LogicException;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\DenormalizerInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerInterface;

class TypedArrayNormalizer implements
    NormalizerInterface,
    NormalizerAwareInterface,
    DenormalizerInterface,
    DenormalizerAwareInterface
{
    private ?NormalizerInterface $normalizer = null;
    private ?DenormalizerInterface $denormalizer = null;

    public function setDenormalizer(DenormalizerInterface $denormalizer): void
    {
        $this->denormalizer = $denormalizer;
    }

    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new $type();

        if ($data) {
            foreach ($data as $key => $item) {
                $itemObject = null;

                if (method_exists($type, 'createNewItemObjectFromValue')) {
                    $itemObject = $type::createNewItemObjectFromValue($item);
                } else {
                    if ($item != null) {
                        $itemObject = $this->denormalizer->denormalize($item, $object->getType(), $format, $context);
                    }
                }

                $object->offsetSet($key, $itemObject);
            }
        }

        return $object;
    }

    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return is_subclass_of($type, TypedArray::class) || is_subclass_of($type, TypedMap::class);
    }

    public function setNormalizer(NormalizerInterface $normalizer): void
    {
        $this->normalizer = $normalizer;
    }

    public function normalize(mixed $object, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        if ($object instanceof NormalizedJsonObject) {
            return $object;
        }

        if (count($object) == 0) {
            return null;
        }

        $result = [];
        foreach ($object as $key => $item) {
            $result[$key] = $this->normalizer->normalize($item, $format, $context);
        }

        // int keys 0..n-1 would encode as a JSON list, but a map must stay a JSON object
        if ($object instanceof TypedMap && array_is_list($result)) {
            return new NormalizedJsonObject($result);
        }

        return $result;
    }

    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return
            is_a($data, TypedArray::class) ||
            is_a($data, TypedMap::class) ||
            $data instanceof NormalizedJsonObject
            ;
    }

    public function getSupportedTypes(?string $format): array
    {
        return ['*' => false];
    }
}
