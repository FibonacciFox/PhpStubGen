<?php
declare(strict_types=1);

namespace Pchp\Core;

/**
 * Stub generated from .NET type Pchp.Core.DefaultValueAttribute
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Attribute specifying the parameter default if cannot be stored in standard metadata.
 */
class DefaultValueAttribute extends \System\Attribute
{
    /**
     * @var \System\Type
     * The type containing the backing field. Null indicates the containing type.
     */
    public $ExplicitType;

    /**
     * @var string
     * Name of the backing field.
     */
    public $FieldName;

}
