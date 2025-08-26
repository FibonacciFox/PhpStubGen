<?php
declare(strict_types=1);

namespace Isopoh\Cryptography\Argon2;

/**
 * Stub generated from .NET type Isopoh.Cryptography.Argon2.Argon2Version
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * There are two versions, 16 and 19. 19 is 5%-15% slower but fixes a vulnerability where an attacker could take advantage of short time spans where memory blocks were not used to reduce the overall memory cost by up to a factor of about 3.5.
 */
class Argon2Version
{
    public const int Sixteen = 16;
    public const int Nineteen = 19;
}
