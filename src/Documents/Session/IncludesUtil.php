<?php

namespace RavenDB\Documents\Session;

class IncludesUtil
{
    private const PREFIX_REGEX = '/(\([^()]+\))$/';
    private const SUFFIX_REGEX = '/(\[[{0}\/][^\[\]]+\])$/';
    private const COLLECTION_SEPARATOR = '[].';

    public static function include(?array $document, ?string $include, callable $loadId, string $identityPartsSeparator = '/'): void
    {
        if (empty($include) || empty($document)) {
            return;
        }

        $includePath = self::getIncludePath($include, $identityPartsSeparator);
        if ($includePath === null) {
            return;
        }

        [$path, $addition, $isPrefix] = $includePath;

        foreach (self::selectTokens($document, $path) as $token) {
            foreach (is_array($token) && array_is_list($token) ? $token : [$token] as $value) {
                if (is_int($value)) {
                    $value = strval($value);
                } elseif (!is_string($value) || $value === '') {
                    continue;
                }

                if ($addition === null) {
                    $loadId($value);
                    continue;
                }

                $loadId($isPrefix ? $addition . $value : str_replace('{0}', $value, $addition));
                $loadId($value);
            }
        }
    }

    private static function getIncludePath(string $include, string $identityPartsSeparator): ?array
    {
        $isPrefix = preg_match(self::PREFIX_REGEX, $include, $match, PREG_OFFSET_CAPTURE) === 1;
        if (!$isPrefix && preg_match(self::SUFFIX_REGEX, $include, $match, PREG_OFFSET_CAPTURE) !== 1) {
            return [$include, null, false];
        }

        $path = substr($include, 0, $match[1][1]);
        $addition = substr($match[1][0], 1, -1);

        if ($isPrefix) {
            return [$path, str_ends_with($addition, $identityPartsSeparator) ? $addition : null, true];
        }

        if (!str_starts_with($addition, '{0}' . $identityPartsSeparator)) {
            return null;
        }

        return [$path, $addition, false];
    }

    private static function selectTokens(array $document, string $path): array
    {
        $paths = explode(self::COLLECTION_SEPARATOR, $path, 2);
        $result = self::readPath($document, $paths[0]);

        if (count($paths) === 1) {
            return [$result];
        }

        if (!is_array($result)) {
            return [];
        }

        if (array_is_list($result)) {
            $tokens = [];
            foreach ($result as $item) {
                array_push($tokens, ...(is_array($item) && !array_is_list($item) ? self::selectTokens($item, $paths[1]) : [$item]));
            }
            return $tokens;
        }

        if (str_contains($paths[1], self::COLLECTION_SEPARATOR)) {
            return [];
        }

        $tokens = [];
        foreach ($result as $value) {
            if (is_array($value) && !array_is_list($value)) {
                $token = self::readPath($value, $paths[1]);
                if (!is_array($token) || !array_is_list($token)) {
                    $tokens[] = $token;
                }
            }
        }
        return $tokens;
    }

    private static function readPath(array $document, string $path): mixed
    {
        $current = $document;
        foreach (explode('.', $path) as $property) {
            if (!is_array($current) || !array_key_exists($property, $current)) {
                return null;
            }
            $current = $current[$property];
        }

        return $current;
    }

    public static function requiresQuotes(string $include, ?string &$escapedInclude): bool
    {
        $length = strlen($include);
        for ($i = 0; $i < $length; $i++) {
            $char = $include[$i];
            if (!ctype_alnum($char) && ($char != '_') && ($char != '.')) {
                $escapedInclude = str_replace("'", "\'", $include);
                return true;
            }
        }

        $escapedInclude = null;
        return false;
    }
}
