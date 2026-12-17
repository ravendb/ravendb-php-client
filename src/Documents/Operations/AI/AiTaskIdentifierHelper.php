<?php

namespace RavenDB\Documents\Operations\AI;

use Normalizer;
use RavenDB\Exceptions\IllegalStateException;

class AiTaskIdentifierHelper
{
    public static function validateIdentifier(?string $identifier, ?array &$errors = null): bool
    {
        $errors = [];

        if ($identifier === null || trim($identifier) === '') {
            $errors[] = "Identifier cannot be empty or contain only whitespace;";
            return false;
        }

        if ($identifier !== Normalizer::normalize($identifier, Normalizer::FORM_D)) {
            $errors[] = "Identifier contains diacritical marks or non-ASCII characters;";
        }

        if (preg_match('/\p{Lu}/u', $identifier)) {
            $errors[] = "Identifier contains uppercase letters;";
        }

        $invalidChars = array_values(array_unique(array_filter(
            mb_str_split($identifier),
            fn(string $c) => !preg_match('/^[a-z0-9-]$/', $c)
        )));

        if (count($invalidChars) != 0) {
            $errors[] = "Identifier contains invalid characters: " . implode(", ", array_map(fn($c) => "'" . $c . "'", $invalidChars)) . ". " .
                "Only lowercase letters (a-z), numbers (0-9) and hyphens (-) are allowed.";
        }

        if (str_contains($identifier, "--")) {
            $errors[] = "Identifier contains consecutive hyphens;";
        }

        if (str_ends_with($identifier, "-")) {
            $errors[] = "Identifier ends with a hyphen;";
        }

        return count($errors) == 0;
    }

    public static function generateIdentifier(?string $input): ?string
    {
        if ($input === null || trim($input) === '') {
            return null;
        }

        $identifier = self::tryGenerateIdentifier($input);
        if ($identifier === null) {
            throw new IllegalStateException("Can't generate an identifier from name '" . $input . "' because it contains no ASCII letters or digits. Set the identifier explicitly.");
        }

        return $identifier;
    }

    public static function tryGenerateIdentifier(?string $input): ?string
    {
        if ($input === null || trim($input) === '') {
            return null;
        }

        $result = '';
        $lastWasHyphen = false;

        foreach (mb_str_split(Normalizer::normalize($input, Normalizer::FORM_D)) as $c) {
            if (preg_match('/^[a-z0-9]$/', $c)) {
                $result .= $c;
                $lastWasHyphen = false;
            } elseif (preg_match('/^[A-Z]$/', $c)) {
                $result .= strtolower($c);
                $lastWasHyphen = false;
            } elseif (!$lastWasHyphen && $result !== '') {
                $result .= '-';
                $lastWasHyphen = true;
            }
        }

        $result = rtrim($result, '-');

        return $result === '' ? null : $result;
    }
}
