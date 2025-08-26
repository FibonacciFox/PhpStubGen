<?php
declare(strict_types=1);

namespace Devsense\PHP\Syntax;

/**
 * Stub generated from .NET type Devsense.PHP.Syntax.QualifiedName
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Case-insensitive culture-sensitive (TODO ???) qualified name in Unicode C normal form.
 */
class QualifiedName extends \System\ValueType
{
    /**
     * @var bool
     * Gets value indicating the  does not specify the  part.
     */
    public $IsSimpleName;

    /**
     * @var bool
     * Gets value indicating whether this name represents a primitive type.
     */
    public $IsPrimitiveTypeName;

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
     */
    public $IsAutoloadName;

    /**
     * @var bool
     */
    public $IsAppStaticAttributeName;

    /**
     * @var bool
     */
    public $IsExportAttributeName;

    /**
     * @var bool
     */
    public $IsDllImportAttributeName;

    /**
     * @var bool
     */
    public $IsOutAttributeName;

    /**
     * @var array
     * The outer most namespace is the first in the array.
     */
    public $Namespaces;

    /**
     * @var \Devsense\PHP\Syntax\Name
     * Base name. Contains the empty string for namespaces.
     */
    public $Name;

    /**
     * @var bool
     * True if this represents fully qualified name (absolute namespace).
     */
    public $IsFullyQualifiedName;

    /**
     * @var string
     * Return the namespace PHP name in form "A\B\C", not ending with .
     */
    public $NamespacePhpName;

    /**
     * @method bool Equals(\Devsense\PHP\Syntax\QualifiedName $other)
     */
    /**
     * Make QualifiedName from the string like AAA\BBB\XXX
     * @param string $name
     * @param bool $fullyQualified
     * @return \Devsense\PHP\Syntax\QualifiedName Qualified name.
     */
    public static function Parse($name, $fullyQualified) {}

    /**
     * Gets instance of  with  set.
     * @param bool $fullyQualified
     * @return \Devsense\PHP\Syntax\QualifiedName
     */
    public function WithFullyQualified($fullyQualified) {}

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
