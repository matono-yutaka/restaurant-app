<?php

namespace App\Helpers;

class GeoHelper
{
    /**
     * 緯度経度から距離（メートル）を計算する
     */
    public static function haversineDistance(float $lat1, float $lng1, float $lat2, float $lng2): float
    {
        $earthRadius = 6371000; // 地球半径[m]

        // 緯度・経度の差をラジアンに変換
        $dLat = deg2rad($lat2 - $lat1);
        $dLng = deg2rad($lng2 - $lng1);

        $lat1 = deg2rad($lat1);
        $lat2 = deg2rad($lat2);

        // ハーサイン公式
        $a = sin($dLat / 2) ** 2 +
             cos($lat1) * cos($lat2) *
             sin($dLng / 2) ** 2;

        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return $earthRadius * $c;
    }
}
