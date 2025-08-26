<?php
declare(strict_types=1);

namespace Avalonia;

/**
 * Stub generated from .NET type Avalonia.AvaloniaPropertyRegistry
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Tracks registered  instances.
 */
class AvaloniaPropertyRegistry
{
    /**
     * @var \Avalonia\AvaloniaPropertyRegistry
     * Gets the  instance
     */
    public static $Instance;

    /**
     * @method \Avalonia\AvaloniaProperty FindRegistered(\Avalonia\AvaloniaObject $o, string $name)
     * @method bool IsRegistered(\System\Object $o, \Avalonia\AvaloniaProperty $property)
     */
    /**
     * Finds a registered property on a type by name.
     * @param \System\Type $type The type.
     * @param string $name The property name.
     * @return \Avalonia\AvaloniaProperty The registered property or null if no matching property found.
     */
    public function FindRegistered($type, $name) {}

    /**
     * Checks whether a  is registered on a type.
     * @param \System\Type $type The type.
     * @param \Avalonia\AvaloniaProperty $property The property.
     * @return bool True if the property is registered, otherwise false.
     */
    public function IsRegistered($type, $property) {}

    /**
     * Registers a  on a type.
     * @param \System\Type $type The type.
     * @param \Avalonia\AvaloniaProperty $property The property.
     * @return void
     */
    public function Register($type, $property) {}

    /**
     * Registers an attached  on a type.
     * @param \System\Type $type The type.
     * @param \Avalonia\AvaloniaProperty $property The property.
     * @return void
     */
    public function RegisterAttached($type, $property) {}

}
