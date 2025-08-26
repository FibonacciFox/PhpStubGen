<?php
declare(strict_types=1);

namespace System\Security\AccessControl;

/**
 * Stub generated from .NET type System.Security.AccessControl.QualifiedAce
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents an Access Control Entry (ACE) that contains a qualifier. The qualifier, represented by an  object, specifies whether the ACE allows access, denies access, causes system audits, or causes system alarms. The  class is the abstract base class for the  and  classes.
 */
abstract class QualifiedAce extends \System\Security\AccessControl\KnownAce
{
    /**
     * @var \System\Security\AccessControl\AceQualifier
     * Gets a value that specifies whether the ACE allows access, denies access, causes system audits, or causes system alarms.
     */
    public $AceQualifier;

    /**
     * @var bool
     * Specifies whether this  object contains callback data.
     */
    public $IsCallback;

    /**
     * @var int
     * Gets the length of the opaque callback data associated with this  object. This property is valid only for callback Access Control Entries (ACEs).
     */
    public $OpaqueLength;

    /**
     * Returns the opaque callback data associated with this  object.
     * @return array An array of byte values that represents the opaque callback data associated with this  object.
     */
    public function GetOpaque() {}

    /**
     * Sets the opaque callback data associated with this  object.
     * @param array $opaque An array of byte values that represents the opaque callback data for this  object.
     * @return void
     */
    public function SetOpaque($opaque) {}

}
