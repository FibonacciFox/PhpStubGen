<?php
declare(strict_types=1);

namespace Avalonia\Media;

/**
 * Stub generated from .NET type Avalonia.Media.Effect
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class Effect extends \Avalonia\Animation\Animatable implements \Avalonia\Media\IAffectsRender
{
    /**
     * @var \Pchp\Core\ClrEvent
     * Use: $hook = $this->Invalidated->add(callable $callback);
     */
    public $Invalidated;

    /**
     * @param string $s
     * @return \Avalonia\Media\IEffect
     */
    public static function Parse($s) {}

    /**
     * @param \System\EventHandler $value
     * @return void
     */
    public function add_Invalidated($value) {}

    /**
     * @param \System\EventHandler $value
     * @return void
     */
    public function remove_Invalidated($value) {}

}
