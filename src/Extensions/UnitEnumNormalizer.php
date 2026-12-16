<?php

namespace RavenDB\Extensions;

use BackedEnum;
use Symfony\Component\Serializer\Exception\UnexpectedValueException;
use Symfony\Component\Serializer\Normalizer\DenormalizerInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerInterface;
use UnitEnum;

class UnitEnumNormalizer implements NormalizerInterface, DenormalizerInterface
{
    public const SAVE_ENUMS_AS_INTEGERS = 'save_enums_as_integers';

    public function normalize(mixed $object, ?string $format = null, array $context = []): int|string
    {
        $saveEnumsAsIntegers = $context[self::SAVE_ENUMS_AS_INTEGERS] ?? false;
        if ($saveEnumsAsIntegers && $object instanceof BackedEnum && is_int($object->value)) {
            return $object->value;
        }

        return $object->name;
    }

    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return $data instanceof UnitEnum;
    }

    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): UnitEnum
    {
        if (is_string($data) && defined($type . '::' . $data)) {
            $case = constant($type . '::' . $data);
            if ($case instanceof $type) {
                return $case;
            }
        }

        if (is_subclass_of($type, BackedEnum::class) && (is_int($data) || is_string($data))) {
            $case = $type::tryFrom($data);
            if ($case !== null) {
                return $case;
            }
        }

        throw new UnexpectedValueException(sprintf('Cannot convert %s to enum %s', json_encode($data), $type));
    }

    public function supportsDenormalization(
        mixed $data,
        string $type,
        ?string $format = null,
        array $context = []
    ): bool {
        return is_subclass_of($type, UnitEnum::class);
    }

    public function getSupportedTypes(?string $format): array
    {
        return ['*' => false];
    }
}
