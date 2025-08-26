<?php
declare(strict_types=1);

namespace HtmlAgilityPack;

/**
 * Stub generated from .NET type HtmlAgilityPack.HtmlWeb.PostResponseHandler
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents the method that will handle the PostResponse event.
 */
class PostResponseHandler extends \System\MulticastDelegate
{
    /**
     * @param \System\Net\HttpWebRequest $request
     * @param \System\Net\HttpWebResponse $response
     * @return void
     */
    public function Invoke($request, $response) {}

    /**
     * @param \System\Net\HttpWebRequest $request
     * @param \System\Net\HttpWebResponse $response
     * @param \System\AsyncCallback $callback
     * @param \System\Object $object
     * @return \System\IAsyncResult
     */
    public function BeginInvoke($request, $response, $callback, $object) {}

    /**
     * @param \System\IAsyncResult $result
     * @return void
     */
    public function EndInvoke($result) {}

}
