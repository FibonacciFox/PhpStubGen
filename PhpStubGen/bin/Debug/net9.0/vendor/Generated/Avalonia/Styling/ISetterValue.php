<?php
declare(strict_types=1);

namespace Avalonia\Styling;

/**
 * Stub generated from .NET type Avalonia.Styling.ISetterValue
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Customizes the behavior of a class when added as a value to a .
 */
interface ISetterValue
{
    /**
     * Notifies that the object has been added as a setter value.
     * @param \Avalonia\Styling\SetterBase $setter
     * @return void
     */
    public function Initialize($setter);

}
