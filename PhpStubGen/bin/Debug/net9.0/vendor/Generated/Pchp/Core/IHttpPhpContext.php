<?php
declare(strict_types=1);

namespace Pchp\Core;

/**
 * Stub generated from .NET type Pchp.Core.IHttpPhpContext
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Interface providing web features.
 */
interface IHttpPhpContext
{
    /**
     * @property bool $HeadersSent Gets value indicating HTTP headers were already sent.
     * @property string $CacheControl Gets or sets current cache-control header.
     * @property int $StatusCode Gets or sets HTTP response status code.
     * @property \System\IO\Stream $InputStream Stream with contents of the incoming HTTP entity body.
     * @property int $MaxRequestSize Gets max request size (upload size, post size) in bytes. Gets -1 if limit is not set.
     * @property bool $IsClientConnected Whether the underlaying connection is alive.
     * @property \Pchp\Core\PhpSessionHandler $SessionHandler Gets or sets session handler for current context.
     * @property \Pchp\Core\PhpSessionState $SessionState Gets or sets session state.
     * @property \Pchp\Core\ClrEvent $HeadersSending Event fired before headers are sent.
     */
    /**
     * @param string $name
     * @param string $value
     * @param bool $append
     * @return void
     */
    public function SetHeader($name, $value, $append = null);

    /**
     * @param string $name
     * @return void
     */
    public function RemoveHeader($name);

    /**
     * @return void
     */
    public function RemoveHeaders();

    /**
     * Flushes the response stream of the HTTP server.
     * @param bool $endRequest If set, flushes all response data to the client and finishes the request.
     * @return void
     */
    public function Flush($endRequest = null);

}
