<?php
declare(strict_types=1);

namespace Pchp\CodeAnalysis\Semantics;

/**
 * Stub generated from .NET type Pchp.CodeAnalysis.Semantics.BoundAccess
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Expression access information. Describes the context in which an expression is used.
 */
class BoundAccess extends \System\ValueType
{
    /**
     * @var bool
     * In case the expression's value will be read.
     */
    public $IsRead;

    /**
     * @var bool
     * In case a value will be written to the variable.
     */
    public $IsWrite;

    /**
     * @var bool
     * In case a variable will be unset.
     */
    public $IsUnset;

    /**
     * @var bool
     * In case the expression is read within isset operation.
     */
    public $IsIsSet;

    /**
     * @var bool
     * A flag denotating a value that is not aliased. In case of read access, it denotates the source value. In case of write access, it denotates the assignment target.
     */
    public $IsNotRef;

    /**
     * @var \Pchp\CodeAnalysis\FlowAnalysis\TypeRefMask
     * Gets type of value to be written.
     */
    public $WriteMask;

    /**
     * @var \Pchp\CodeAnalysis\Semantics\AccessMask
     * Gets inyternal access flags.
     */
    public $Flags;

    /**
     * @var bool
     * The variable will be aliased and read.
     */
    public $IsReadRef;

    /**
     * @var bool
     * A reference will be written.
     */
    public $IsWriteRef;

    /**
     * @var bool
     * The expression won't be read or written to.
     */
    public $IsNone;

    /**
     * @var bool
     * The read is for check purposes only and won't result in a warning in case the variable does not exist.
     */
    public $IsQuiet;

    /**
     * @var bool
     * In case we might change the variable content to array, object or an alias (we may need write access).
     */
    public $IsEnsure;

    /**
     * @var bool
     * Gets value indicating the variable might be changed in context of the access.
     */
    public $MightChange;

    /**
     * @var bool
     * In case an alias will be written to the variable.
     */
    public $WriteRef;

    /**
     * @var bool
     * In case the expression has to read as an object to allow writing its fields. In case of a variable, created object has to be written back.
     */
    public $EnsureObject;

    /**
     * @var bool
     * In case variable will be accessed as array in manner of setting its entries. VARIABLE[] = ...
     */
    public $EnsureArray;

    /**
     * @var \Pchp\CodeAnalysis\Semantics\BoundAccess
     * Simple read access.
     */
    public static $Read;

    /**
     * @var \Pchp\CodeAnalysis\Semantics\BoundAccess
     * Read as a reference access.
     */
    public static $ReadRef;

    /**
     * @var \Pchp\CodeAnalysis\Semantics\BoundAccess
     * Simple write access without bound write type mask.
     */
    public static $Write;

    /**
     * @var \Pchp\CodeAnalysis\Semantics\BoundAccess
     * Unset variable.
     */
    public static $Unset;

    /**
     * @var \Pchp\CodeAnalysis\Semantics\BoundAccess
     * Check for isset.
     */
    public static $Isset;

    /**
     * @var \Pchp\CodeAnalysis\Semantics\BoundAccess
     * Expression won't be read or written to.
     */
    public static $None;

    /**
     * @var \Pchp\CodeAnalysis\Semantics\BoundAccess
     * Read and write without bound write type mask
     */
    public static $ReadAndWrite;

    /**
     * Gets human readable access flags.
     * @return string
     */
    public function ToString() {}

    /**
     * @return \Pchp\CodeAnalysis\Semantics\BoundAccess
     */
    public function WithRead() {}

    /**
     * @param \Pchp\CodeAnalysis\FlowAnalysis\TypeRefMask $writeTypeMask
     * @return \Pchp\CodeAnalysis\Semantics\BoundAccess
     */
    public function WithWrite($writeTypeMask) {}

    /**
     * @param \Pchp\CodeAnalysis\FlowAnalysis\TypeRefMask $writeTypeMask
     * @return \Pchp\CodeAnalysis\Semantics\BoundAccess
     */
    public function WithWriteRef($writeTypeMask) {}

    /**
     * @return \Pchp\CodeAnalysis\Semantics\BoundAccess
     */
    public function WithReadRef() {}

    /**
     * @return \Pchp\CodeAnalysis\Semantics\BoundAccess
     */
    public function WithQuiet() {}

    /**
     * @return \Pchp\CodeAnalysis\Semantics\BoundAccess
     */
    public function WithEnsureObject() {}

    /**
     * @return \Pchp\CodeAnalysis\Semantics\BoundAccess
     */
    public function WithEnsureArray() {}

    /**
     * Creates  value with specified  flag.
     * @param bool $mightBeRef Whether the value might be a reference (aliased) value.
     * @return \Pchp\CodeAnalysis\Semantics\BoundAccess New access.
     */
    public function WithRefFlag($mightBeRef) {}

}
