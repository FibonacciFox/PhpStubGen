<?php
declare(strict_types=1);

namespace Avalonia\Controls;

/**
 * Stub generated from .NET type Avalonia.Controls.INameScope
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Defines a name scope.
 */
interface INameScope
{
    /**
     * @property bool $IsCompleted Returns whether further registrations are allowed on the scope
     */
    /**
     * Registers an element in the name scope.
     * @param string $name The element name.
     * @param \System\Object $element The element.
     * @return void
     */
    public function Register($name, $element);

    /**
     * Finds a named element in the name scope, returns immediately, doesn't traverse the name scope stack
     * @param string $name The name.
     * @return \System\Object The element, or null if the name was not found.
     */
    public function Find($name);

    /**
     * Marks the name scope as completed, no further registrations will be allowed
     * @return void
     */
    public function Complete();

}
