<?php
declare(strict_types=1);

namespace Avalonia\Animation;

/**
 * Stub generated from .NET type Avalonia.Animation.CompositePageTransition
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Defines a composite page transition that can be used to combine multiple transitions.
 */
class CompositePageTransition implements \Avalonia\Animation\IPageTransition
{
    /**
     * @param \Avalonia\Visual $from
     * @param \Avalonia\Visual $to
     * @param bool $forward
     * @param \System\Threading\CancellationToken $cancellationToken
     * @return \System\Threading\Tasks\Task
     */
    public function Start($from, $to, $forward, $cancellationToken) {}

}
