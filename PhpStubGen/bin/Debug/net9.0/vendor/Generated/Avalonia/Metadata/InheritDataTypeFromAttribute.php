<?php
declare(strict_types=1);

namespace Avalonia\Metadata;

/**
 * Stub generated from .NET type Avalonia.Metadata.InheritDataTypeFromAttribute
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Attribute that instructs the compiler to resolve the data type using specific scope hints, such as Style or ControlTemplate.
 */
class InheritDataTypeFromAttribute extends \System\Attribute
{
    /**
     * @var \Avalonia\Metadata\InheritDataTypeFromScopeKind
     * Gets the kind of scope from which the data type should be inherited.
     */
    public $ScopeKind;

}
