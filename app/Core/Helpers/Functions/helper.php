<?php

declare(strict_types=1);


use App\Models\User;




function generateRandomNumberString(?int $length = 6): string
{
    $random = config('app.random_otp');

    if (! $random) {
        return mb_str_pad('', $length, '9', STR_PAD_LEFT);
    }

    $numberString = '';
    for ($i = 0; $i < $length; $i++) {
        $numberString .= random_int(0, 9);
    }

    return $numberString;
}

function distanceCalculate($lat1, $lng1, $lat2, $lng2, $precision = 1){

    $earthRadius = 6371;

    $dLat = deg2rad($lat2 - $lat1);
    $dLng = deg2rad($lng2 - $lng1);

    $a = sin($dLat / 2) ** 2 +
        cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
        sin($dLng / 2) ** 2;

    $distance = $earthRadius * (2 * atan2(sqrt($a), sqrt(1 - $a)));

    return round($distance, $precision);
}

function sendOtpCode($phone, $otp): ?bool
{

    if ($otp === '9999' || $otp === '999999') {
        return true;
    }

    $message = "Your OTP code is: {$otp}";

    Log::info("Sending OTP code to {$phone}: {$message}");

    Log::info("OTP code sent successfully to {$phone}");

    // TODO: Implement the actual sending logic here, e.g., using an SMS gateway.
    return true;
}

use Illuminate\Support\Str;

function convertArabicToEnglish($input): array|string
{
    $input = Str::remove([' ', '.', ','], $input);
    $arabicDigits = ['٠', '١', '٢', '٣', '٤', '٥', '٦', '٧', '٨', '٩'];
    $englishDigits = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'];

    return str_replace($arabicDigits, $englishDigits, $input);
}

function iraqPhone($phone): string
{
    $phone = convertArabicToEnglish($phone);

    $phone = Str::remove([' ', '.', '-', '_', '(', ')'], $phone);

    $phone = preg_replace('/^(\+?00964|\+?964)/', '', $phone);

    $phone = ltrim($phone, '0');

    if (! preg_match('/^7\d{9}$/', $phone)) {
        if (preg_match('/^([1-9]\d{8,9})$/', $phone)) {
            $phone = '7'.$phone;
        } else {
            return '+964'.$phone;
        }
    }

    return '+964'.$phone;
}


