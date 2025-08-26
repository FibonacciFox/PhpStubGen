<?php
declare(strict_types=1);

namespace Isopoh\Cryptography\SecureArray;

/**
 * Stub generated from .NET type Isopoh.Cryptography.SecureArray.SecureArray
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Base class of all  classes.
 */
class SecureArray
{
    /**
     * @var bool
     * Gets or sets a value indicating whether the maximum lockable memory will be reported in the exception message upon lock failure.
     */
    public static $ReportMaxLockableOnLockFail;

    /**
     * @var \Isopoh\Cryptography\SecureArray\SecureArrayCall
     * Gets the default methods that get called to secure the array.
     */
    public static $DefaultCall;

    /**
     * @var \Isopoh\Cryptography\SecureArray\SecureArrayType
     * Gets the  of protection this  has.
     */
    public $ProtectionType;

    /**
     * @var \Isopoh\Cryptography\SecureArray\SecureArrayCall
     * Gets or sets the methods that get called to secure the array.
     */
    public $Call;

}
