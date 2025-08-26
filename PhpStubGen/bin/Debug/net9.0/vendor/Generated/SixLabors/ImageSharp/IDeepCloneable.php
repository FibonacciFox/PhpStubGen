<?php
declare(strict_types=1);

namespace SixLabors\ImageSharp;

/**
 * Stub generated from .NET type SixLabors.ImageSharp.IDeepCloneable
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * An interface for objects that can be cloned. This creates a deep copy of the object.
 */
interface IDeepCloneable
{
    /**
     * Creates a new object that is a deep copy of the current instance.
     * @return \SixLabors\ImageSharp\IDeepCloneable The .
     */
    public function DeepClone();

}
