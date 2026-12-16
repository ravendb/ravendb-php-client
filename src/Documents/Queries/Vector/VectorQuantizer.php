<?php

namespace RavenDB\Documents\Queries\Vector;

class VectorQuantizer
{
    /**
     * @param float[] $rawEmbedding
     * @return int[] signed bytes, the last four hold the float32 magnitude
     */
    public static function toInt8(array $rawEmbedding): array
    {
        $maxComponent = 0.0;
        foreach ($rawEmbedding as $value) {
            $maxComponent = max($maxComponent, abs($value));
        }

        $scaleFactor = $maxComponent == 0.0 ? 1.0 : 127 / $maxComponent;

        $result = [];
        foreach ($rawEmbedding as $value) {
            $result[] = (int) round($value * $scaleFactor, 0, PHP_ROUND_HALF_EVEN);
        }

        return array_merge($result, array_values(unpack('c4', pack('g', $maxComponent))));
    }

    /**
     * @param float[] $rawEmbedding
     * @return int[] unsigned bytes, one bit per dimension
     */
    public static function toInt1(array $rawEmbedding): array
    {
        $result = array_fill(0, intdiv(count($rawEmbedding) + 7, 8), 0);

        foreach (array_values($rawEmbedding) as $i => $value) {
            if ($value >= 0) {
                $result[intdiv($i, 8)] |= 0x80 >> ($i % 8);
            }
        }

        return $result;
    }
}
