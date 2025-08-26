<?php
declare(strict_types=1);

namespace Avalonia\Collections;

/**
 * Stub generated from .NET type Avalonia.Collections.NotifyCollectionChangedExtensions
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class NotifyCollectionChangedExtensions
{
    /**
     * Subscribes to the CollectionChanged event using a weak subscription.
     * @param \System\Collections\Specialized\INotifyCollectionChanged $collection The collection.
     * @param \System\Collections\Specialized\NotifyCollectionChangedEventHandler $handler An action called when the collection event is raised.
     * @return \System\IDisposable A disposable used to terminate the subscription.
     */
    public static function WeakSubscribe($collection, $handler) {}

}
