<?php
declare(strict_types=1);

namespace HtmlAgilityPack;

/**
 * Stub generated from .NET type HtmlAgilityPack.HtmlWeb.PreRequestHandler
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents the method that will handle the PreRequest event.
 */
class PreRequestHandler extends \System\MulticastDelegate
{
    /**
     * @param \System\Net\HttpWebRequest $request
     * @return bool
     */
    public function Invoke($request) {}

    /**
     * @param \System\Net\HttpWebRequest $request
     * @param \System\AsyncCallback $callback
     * @param \System\Object $object
     * @return \System\IAsyncResult
     */
    public function BeginInvoke($request, $callback, $object) {}

    /**
     * @param \System\IAsyncResult $result
     * @return bool
     */
    public function EndInvoke($result) {}

}
