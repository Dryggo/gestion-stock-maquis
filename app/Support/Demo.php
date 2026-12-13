<?php

namespace App\Support;

class Demo
{
    public static function actif(): bool
    {
        return (bool) config('demo.actif');
    }

    public static function estCompteDemo(?string $email): bool
    {
        if (! self::actif() || $email === null) {
            return false;
        }

        $emails = array_values(array_map(
            fn($compte) => strtolower($compte['email']),
            config('demo.comptes')
        ));

        return in_array(strtolower(trim($email)), $emails, true);
    }
}
