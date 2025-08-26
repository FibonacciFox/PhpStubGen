<?php
declare(strict_types=1);

namespace Avalonia\Media;

/**
 * Stub generated from .NET type Avalonia.Media.Transform
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a transform on an .
 */
abstract class Transform extends \Avalonia\Animation\Animatable implements \Avalonia\Media\IMutableTransform, \Avalonia\Rendering\Composition\ICompositorSerializable
{
    /**
     * @var \Avalonia\Matrix
     * Gets the transform's .
     */
    public $Value;

    /**
     * @var \Pchp\Core\ClrEvent
     * Raised when the transform changes.
     * Use: $hook = $this->Changed->add(callable $callback);
     */
    public $Changed;

    /**
     * Parses a  string.
     * @param string $s Six comma-delimited double values that describe the new . For details check
     * @return \Avalonia\Media\Transform The .
     */
    public static function Parse($s) {}

    /**
     * Converts a transform to an immutable transform.
     * @return \Avalonia\Media\Immutable\ImmutableTransform The immutable transform
     */
    public function ToImmutable() {}

    /**
     * Returns a String representing this transform matrix instance.
     * @return string The string representation.
     */
    public function ToString() {}

    /**
     * @param \System\EventHandler $value
     * @return void
     */
    public function add_Changed($value) {}

    /**
     * @param \System\EventHandler $value
     * @return void
     */
    public function remove_Changed($value) {}

    /**
     * @param \Avalonia\Rendering\Composition\Compositor $c
     * @return \Avalonia\Rendering\Composition\Server\SimpleServerObject
     */
    public function TryGetServer($c) {}

    /**
     * @param \Avalonia\Rendering\Composition\Compositor $c
     * @param \Avalonia\Rendering\Composition\Transport\BatchStreamWriter $writer
     * @return void
     */
    public function SerializeChanges($c, $writer) {}

}
