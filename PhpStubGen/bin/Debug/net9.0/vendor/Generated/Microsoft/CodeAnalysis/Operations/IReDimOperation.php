<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis\Operations;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.Operations.IReDimOperation
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents the ReDim operation to re-allocate storage space for array variables.  Current usage: (1) VB ReDim statement.
 */
interface IReDimOperation extends \Microsoft\CodeAnalysis\IOperation
{
    /**
     * @property bool $Preserve Modifier used to preserve the data in the existing array when you change the size of only the last dimension.
     */
}
