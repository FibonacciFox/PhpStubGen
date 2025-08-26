<?php
declare(strict_types=1);

namespace Devsense\PHP\Phar;

/**
 * Stub generated from .NET type Devsense.PHP.Phar.Entry.EntryFlags
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class EntryFlags
{
    public const int PHAR_ENT_COMPRESSED_NONE = 0;
    public const int PHAR_ENT_PERM_SHIFT_GRP = 3;
    public const int PHAR_ENT_PERM_SHIFT_USR = 6;
    public const int PHAR_ENT_PERM_MASK_OTH = 7;
    public const int PHAR_ENT_PERM_MASK_GRP = 56;
    public const int PHAR_ENT_PERM_DEF_FILE = 438;
    public const int PHAR_ENT_PERM_MASK_USR = 448;
    public const int PHAR_ENT_PERM_MASK = 511;
    public const int PHAR_ENT_PERM_DEF_DIR = 511;
    public const int PHAR_ENT_COMPRESSED_GZ = 4096;
    public const int PHAR_ENT_COMPRESSED_BZ2 = 8192;
    public const int PHAR_ENT_COMPRESSION_MASK = 61440;
}
