<?php
declare(strict_types=1);

namespace Devsense\PHP\Syntax;

/**
 * Stub generated from .NET type Devsense.PHP.Syntax.Name
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Case-insensitive culture-sensitive (TODO ???) simple name in Unicode C normal form. Used for names of methods and namespace components.
 */
class Name extends \System\ValueType
{
    /**
     * @var string
     */
    public $Value;

    /**
     * @var \System\StringComparer
     */
    public static $Comparer;

    /**
     * @var bool
     */
    public $IsCloneName;

    /**
     * @var bool
     */
    public $IsConstructName;

    /**
     * @var bool
     */
    public $IsDestructName;

    /**
     * @var bool
     */
    public $IsCallName;

    /**
     * @var bool
     */
    public $IsCallStaticName;

    /**
     * @var bool
     */
    public $IsToStringName;

    /**
     * @var bool
     */
    public $IsParentClassName;

    /**
     * @var bool
     */
    public $IsSelfClassName;

    /**
     * @var bool
     */
    public $IsStaticClassName;

    /**
     * @var bool
     */
    public $IsReservedClassName;

    /**
     * @var bool
     * true if the name was generated for the , false otherwise.
     */
    public $IsGenerated;

    /**
     * @method bool Equals(\Devsense\PHP\Syntax\Name $other)
     * @method bool Equals(string $other)
     */
    /**
     * Determines if given  is in a form of CLASS::MEMBER.
     * @param string $value Full name.
     * @return bool True iff the  is in a form of CLASS::MEMBER.
     */
    public static function IsClassMemberSyntax($value) {}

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
