<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.SubsystemVersion
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents subsystem version, see /subsystemversion command line option for details and valid values.  The following table lists common subsystem versions of Windows.  Windows version             Subsystem version - Windows 2000                5.00 - Windows XP                  5.01 - Windows Vista               6.00 - Windows 7                   6.01 - Windows 8 Release Preview   6.02
 */
class SubsystemVersion extends \System\ValueType
{
    /**
     * @var int
     * Major subsystem version
     */
    public $Major;

    /**
     * @var int
     * Minor subsystem version
     */
    public $Minor;

    /**
     * @var \Microsoft\CodeAnalysis\SubsystemVersion
     * Subsystem version not specified
     */
    public static $None;

    /**
     * @var \Microsoft\CodeAnalysis\SubsystemVersion
     * Subsystem version: Windows 2000
     */
    public static $Windows2000;

    /**
     * @var \Microsoft\CodeAnalysis\SubsystemVersion
     * Subsystem version: Windows XP
     */
    public static $WindowsXP;

    /**
     * @var \Microsoft\CodeAnalysis\SubsystemVersion
     * Subsystem version: Windows Vista
     */
    public static $WindowsVista;

    /**
     * @var \Microsoft\CodeAnalysis\SubsystemVersion
     * Subsystem version: Windows 7
     */
    public static $Windows7;

    /**
     * @var \Microsoft\CodeAnalysis\SubsystemVersion
     * Subsystem version: Windows 8
     */
    public static $Windows8;

    /**
     * @var bool
     * True if the subsystem version has a valid value
     */
    public $IsValid;

    /**
     * @method bool Equals(\Microsoft\CodeAnalysis\SubsystemVersion $other)
     */
    /**
     * Create a new instance of subsystem version with specified major and minor values.
     * @param int $major major subsystem version
     * @param int $minor minor subsystem version
     * @return \Microsoft\CodeAnalysis\SubsystemVersion subsystem version with provided major and minor
     */
    public static function Create($major, $minor) {}

    /**
     * @param \System\Object $obj
     * @return bool
     */
    public function Equals($obj) {}

    /**
     * @return int
     */
    public function GetHashCode() {}

    /**
     * @return string
     */
    public function ToString() {}

}
