<?php
declare(strict_types=1);

namespace Avalonia\Controls\Utils;

/**
 * Stub generated from .NET type Avalonia.Controls.Utils.ICollectionChangedListener
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
interface ICollectionChangedListener
{
    /**
     * @param \System\Collections\Specialized\INotifyCollectionChanged $sender
     * @param \System\Collections\Specialized\NotifyCollectionChangedEventArgs $e
     * @return void
     */
    public function PreChanged($sender, $e);

    /**
     * @param \System\Collections\Specialized\INotifyCollectionChanged $sender
     * @param \System\Collections\Specialized\NotifyCollectionChangedEventArgs $e
     * @return void
     */
    public function Changed($sender, $e);

    /**
     * @param \System\Collections\Specialized\INotifyCollectionChanged $sender
     * @param \System\Collections\Specialized\NotifyCollectionChangedEventArgs $e
     * @return void
     */
    public function PostChanged($sender, $e);

}
