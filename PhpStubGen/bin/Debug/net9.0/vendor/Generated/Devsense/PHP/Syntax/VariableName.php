<?php
declare(strict_types=1);

namespace Devsense\PHP\Syntax;

/**
 * Stub generated from .NET type Devsense.PHP.Syntax.VariableName
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Case-sensitive simple name in Unicode C normal form. Used for names of variables and constants.
 */
class VariableName extends \System\ValueType
{
    /**
     * @var string
     */
    public $Value;

    /**
     * @var \System\StringComparison
     */
    public static $Comparison;

    /**
     * @var bool
     * Gets value indicating this object represents the special variable name $this.
     */
    public $IsThisVariableName;

    /**
     * @var bool
     * Gets value indicting whether the name represents an auto-global variable.
     */
    public $IsAutoGlobal;

    /**
     * @method bool IsAutoGlobalVariableName(string $name)
     * @method bool Equals(\Devsense\PHP\Syntax\VariableName $other)
     * @method bool Equals(string $other)
     */
    /**
     * Checks whether a specified name is the name of an auto-global variable.
     * @param \Devsense\PHP\Syntax\VariableName $name The name.
     * @return bool Whether  is auto-global.
     */
    public static function IsAutoGlobalVariableName($name) {}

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
