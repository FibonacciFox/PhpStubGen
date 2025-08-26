<?php
declare(strict_types=1);

namespace Devsense\PHP\Syntax;

/**
 * Stub generated from .NET type Devsense.PHP.Syntax.GenericQualifiedName
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Case-insensitive culture-sensitive (TODO ???) qualified name in Unicode C normal form with associated list of generic qualified names.
 */
class GenericQualifiedName extends \System\ValueType
{
    /**
     * @var array
     * Empty GenericQualifiedName array.
     */
    public static $EmptyGenericQualifiedNames;

    /**
     * @var \Devsense\PHP\Syntax\QualifiedName
     * Qualified name without generics.
     */
    public $QualifiedName;

    /**
     * @var array
     * Array of generic type arguments.
     */
    public $GenericParams;

    /**
     * @var bool
     * Gets value indicating whether the name has generic type parameters.
     */
    public $IsGeneric;

}
