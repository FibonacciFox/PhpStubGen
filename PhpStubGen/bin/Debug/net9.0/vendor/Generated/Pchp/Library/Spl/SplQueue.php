<?php
declare(strict_types=1);

namespace Pchp\Library\Spl;

/**
 * Stub generated from .NET type Pchp.Library.Spl.SplQueue
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * The SplQueue class provides the main functionalities of a queue implemented using a doubly linked list.
 */
class SplQueue extends \Pchp\Library\Spl\SplDoublyLinkedList
{
    /**
     * @return void
     */
    public function __construct() {}

    /**
     * @return \Pchp\Core\PhpValue
     */
    public function dequeue() {}

    /**
     * @param \Pchp\Core\PhpValue $value
     * @return void
     */
    public function enqueue($value) {}

    /**
     * @param int $mode
     * @return void
     */
    public function setIteratorMode($mode) {}

}
