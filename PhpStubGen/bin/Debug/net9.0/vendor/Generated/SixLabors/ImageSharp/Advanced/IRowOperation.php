<?php
declare(strict_types=1);

namespace SixLabors\ImageSharp\Advanced;

/**
 * Stub generated from .NET type SixLabors.ImageSharp.Advanced.IRowOperation
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Defines the contract for an action that operates on a row.
 */
interface IRowOperation
{
    /**
     * Invokes the method passing the row y coordinate.
     * @param int $y The row y coordinate.
     * @return void
     */
    public function Invoke($y);

}
