<?php
declare(strict_types=1);

namespace Pchp\CodeAnalysis\FlowAnalysis;

/**
 * Stub generated from .NET type Pchp.CodeAnalysis.FlowAnalysis.TypeRefContext.TypeRefEnumerable
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Fast enumerable of types within  denotated by a bit mask. No allocations.
 */
class TypeRefEnumerable extends \System\ValueType
{
    /**
     * @var bool
     * Gets value indicating the enumation is empty;
     */
    public $IsEmpty;

    /**
     * @var bool
     * Gets value indicating there is just one item.
     */
    public $IsSingle;

    /**
     * @var int
     * Gets items count.
     */
    public $Count;

    /**
     * @return \Pchp\CodeAnalysis\FlowAnalysis\TypeRefContext\TypeRefEnumerator
     */
    public function GetEnumerator() {}

    /**
     * Gets the first element in the enumeration or null if the enumeration is empty.
     * @return \Pchp\CodeAnalysis\Semantics\IBoundTypeRef
     */
    public function FirstOrDefault() {}

    /**
     * Gets value indicating the collection is not empty.
     * @return bool
     */
    public function Any() {}

    /**
     * Enumeration is empty or all items are .
     * @return bool
     */
    public function AllIsArray() {}

    /**
     * Enumeration is empty or all items are a number.
     * @return bool
     */
    public function AllIsNumber() {}

    /**
     * Enumeration is empty or all items are .
     * @return bool
     */
    public function AllIsObject() {}

}
