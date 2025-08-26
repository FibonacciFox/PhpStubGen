<?php
declare(strict_types=1);

namespace Pchp\Library\Spl;

/**
 * Stub generated from .NET type Pchp.Library.Spl.SplObserver
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * The SplObserver interface is used alongside  to implement the Observer Design Pattern.
 */
interface SplObserver
{
    /**
     * This method is called when any  to which the observer is attached calls .
     * @param \Pchp\Library\Spl\SplSubject $subject
     * @return void
     */
    public function update($subject);

}
