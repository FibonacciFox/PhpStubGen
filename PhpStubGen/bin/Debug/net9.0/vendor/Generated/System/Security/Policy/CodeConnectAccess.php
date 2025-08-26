<?php
declare(strict_types=1);

namespace System\Security\Policy;

/**
 * Stub generated from .NET type System.Security.Policy.CodeConnectAccess
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Specifies the network resource access that is granted to code.
 */
class CodeConnectAccess
{
    /**
     * @var int
     * Gets the port represented by the current instance.
     */
    public $Port;

    /**
     * @var string
     * Gets the URI scheme represented by the current instance.
     */
    public $Scheme;

    /**
     * Returns a  instance that represents access to the specified port using any scheme.
     * @param int $allowPort The port represented by the returned instance.
     * @return \System\Security\Policy\CodeConnectAccess A  instance for the specified port.
     */
    public static function CreateAnySchemeAccess($allowPort) {}

    /**
     * Returns a  instance that represents access to the specified port using the code's scheme of origin.
     * @param int $allowPort The port represented by the returned instance.
     * @return \System\Security\Policy\CodeConnectAccess A  instance for the specified port.
     */
    public static function CreateOriginSchemeAccess($allowPort) {}

    /**
     * Returns a value indicating whether two  objects represent the same scheme and port.
     * @param \System\Object $o The object to compare to the current  object.
     * @return bool if the two objects represent the same scheme and port; otherwise, .
     */
    public function Equals($o) {}

    /**
     * Serves as a hash function for a particular type.
     * @return int A hash code for the current .
     */
    public function GetHashCode() {}

}
