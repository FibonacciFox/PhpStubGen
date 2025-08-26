<?php
declare(strict_types=1);

namespace Avalonia\DesignerSupport\Remote\HtmlTransport;

/**
 * Stub generated from .NET type Avalonia.DesignerSupport.Remote.HtmlTransport.SimpleWebSocketHttpRequest
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class SimpleWebSocketHttpRequest implements \System\IDisposable
{
    /**
     * @var string
     */
    public $Path;

    /**
     * @var bool
     */
    public $IsWebsocketRequest;

    /**
     * @param int $code
     * @param array $data
     * @param string $contentType
     * @return \System\Threading\Tasks\Task
     */
    public function RespondAsync($code, $data, $contentType) {}

    /**
     * @return void
     */
    public function Dispose() {}

}
