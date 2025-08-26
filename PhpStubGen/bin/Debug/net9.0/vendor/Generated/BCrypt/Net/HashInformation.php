<?php
declare(strict_types=1);

namespace BCrypt\Net;

/**
 * Stub generated from .NET type BCrypt.Net.HashInformation
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * HashInformation : A value object that contains the results of interrogating a hash Namely its settings (2a$10 for example); version (2a); workfactor (log rounds), and the raw hash returned
 */
class HashInformation
{
    /**
     * @var string
     * Settings string
     */
    public $Settings;

    /**
     * @var string
     * Hash Version
     */
    public $Version;

    /**
     * @var string
     * log rounds used / workfactor
     */
    public $WorkFactor;

    /**
     * @var string
     * Raw Hash
     */
    public $RawHash;

}
