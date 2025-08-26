<?php
declare(strict_types=1);

namespace Pchp\Library\Spl;

/**
 * Stub generated from .NET type Pchp.Library.Spl.SplSubject
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * The SplSubject interface is used alongside  to implement the Observer Design Pattern.
 */
interface SplSubject
{
    /**
     * Attaches an  so that it can be notified of updates.
     * @param \Pchp\Library\Spl\SplObserver $observer
     * @return void
     */
    public function attach($observer);

    /**
     * Detaches an observer from the subject to no longer notify it of updates.
     * @param \Pchp\Library\Spl\SplObserver $observer
     * @return void
     */
    public function detach($observer);

    /**
     * Notifies all attached observers.
     * @return void
     */
    public function notify();

}
