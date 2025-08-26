<?php
declare(strict_types=1);

namespace Avalonia\Rendering\Composition;

/**
 * Stub generated from .NET type Avalonia.Rendering.Composition.CompositionPropertySet
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * s are s that allow storage of key values pairs that can be shared across the application and are not tied to the lifetime of another composition object. s are most commonly used with animations, where they maintain key-value pairs that are referenced to drive portions of composition animations. s provide the ability to insert key-value pairs or retrieve a value for a given key. does not support a delete function – ensure you use to store values that will be shared across the application.
 */
class CompositionPropertySet extends \Avalonia\Rendering\Composition\CompositionObject
{
    /**
     * @param string $propertyName
     * @param \Avalonia\Media\Color $value
     * @return void
     */
    public function InsertColor($propertyName, $value) {}

    /**
     * @param string $propertyName
     * @param \System\Numerics\Matrix3x2 $value
     * @return void
     */
    public function InsertMatrix3x2($propertyName, $value) {}

    /**
     * @param string $propertyName
     * @param \System\Numerics\Matrix4x4 $value
     * @return void
     */
    public function InsertMatrix4x4($propertyName, $value) {}

    /**
     * @param string $propertyName
     * @param \System\Numerics\Quaternion $value
     * @return void
     */
    public function InsertQuaternion($propertyName, $value) {}

    /**
     * @param string $propertyName
     * @param float $value
     * @return void
     */
    public function InsertScalar($propertyName, $value) {}

    /**
     * @param string $propertyName
     * @param \System\Numerics\Vector2 $value
     * @return void
     */
    public function InsertVector2($propertyName, $value) {}

    /**
     * @param string $propertyName
     * @param \System\Numerics\Vector3 $value
     * @return void
     */
    public function InsertVector3($propertyName, $value) {}

    /**
     * @param string $propertyName
     * @param \System\Numerics\Vector4 $value
     * @return void
     */
    public function InsertVector4($propertyName, $value) {}

    /**
     * @param string $propertyName
     * @param bool $value
     * @return void
     */
    public function InsertBoolean($propertyName, $value) {}

}
