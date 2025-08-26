<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis\Operations;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.Operations.IInterpolationOperation
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a constituent interpolation part of an interpolated string operation.  Current usage: (1) C# interpolation part. (2) VB interpolation part.
 */
interface IInterpolationOperation extends \Microsoft\CodeAnalysis\Operations\IInterpolatedStringContentOperation
{
    /**
     * @property \Microsoft\CodeAnalysis\IOperation $Expression Expression of the interpolation.
     * @property \Microsoft\CodeAnalysis\IOperation $Alignment Optional alignment of the interpolation.
     * @property \Microsoft\CodeAnalysis\IOperation $FormatString Optional format string of the interpolation.
     */
}
