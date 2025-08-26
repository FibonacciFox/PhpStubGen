<?php
declare(strict_types=1);

namespace Avalonia\Animation\Easings;

/**
 * Stub generated from .NET type Avalonia.Animation.Easings.Easing
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Base class for all Easing classes.
 */
abstract class Easing implements \Avalonia\Animation\Easings\IEasing
{
    /**
     * @param float $progress
     * @return float
     */
    public function Ease($progress) {}

    /**
     * Parses a Easing type string.
     * @param string $e The Easing type string.
     * @return \Avalonia\Animation\Easings\Easing Returns the instance of the parsed type.
     */
    public static function Parse($e) {}

}
