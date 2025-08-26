<?php
declare(strict_types=1);

namespace Avalonia\DesignerSupport\Remote\HtmlTransport;

/**
 * Stub generated from .NET type Avalonia.DesignerSupport.Remote.HtmlTransport.SimpleWebSocket
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class SimpleWebSocket implements \System\IDisposable
{
    /**
     * @method \System\Threading\Tasks\Task SendMessage(bool $isText, array $data)
     * @method \System\Threading\Tasks\Task SendMessage(bool $isText, array $data, int $offset, int $length)
     */
    /**
     * @return void
     */
    public function Dispose() {}

    /**
     * @param string $text
     * @return \System\Threading\Tasks\Task
     */
    public function SendMessage($text) {}

}
