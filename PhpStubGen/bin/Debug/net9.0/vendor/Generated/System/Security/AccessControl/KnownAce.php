<?php
declare(strict_types=1);

namespace System\Security\AccessControl;

/**
 * Stub generated from .NET type System.Security.AccessControl.KnownAce
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Encapsulates all Access Control Entry (ACE) types currently defined by Microsoft Corporation. All  objects contain a 32-bit access mask and a  object.
 */
abstract class KnownAce extends \System\Security\AccessControl\GenericAce
{
    /**
     * @var int
     * Gets or sets the access mask for this  object.
     */
    public $AccessMask;

    /**
     * @var \System\Security\Principal\SecurityIdentifier
     * Gets or sets the  object associated with this  object.
     */
    public $SecurityIdentifier;

}
