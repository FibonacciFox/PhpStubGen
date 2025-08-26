<?php
declare(strict_types=1);

namespace Microsoft\Build\Framework;

/**
 * Stub generated from .NET type Microsoft.Build.Framework.ItemData
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Structure defining single MSBuild item instance.
 */
class ItemData extends \System\ValueType
{
    /**
     * @var string
     * The type of property - e.g. 'PackageReference'.
     */
    public $Type;

    /**
     * @var string
     * Gets the item evaluated include data. It is in fact a 'specification' of the item (e.g. path on disk to a specific ProjectReference)
     */
    public $EvaluatedInclude;

}
