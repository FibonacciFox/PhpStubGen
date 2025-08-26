<?php
declare(strict_types=1);

namespace HtmlAgilityPack;

/**
 * Stub generated from .NET type HtmlAgilityPack.HtmlWeb.PreHandleDocumentHandler
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents the method that will handle the PreHandleDocument event.
 */
class PreHandleDocumentHandler extends \System\MulticastDelegate
{
    /**
     * @param \HtmlAgilityPack\HtmlDocument $document
     * @return void
     */
    public function Invoke($document) {}

    /**
     * @param \HtmlAgilityPack\HtmlDocument $document
     * @param \System\AsyncCallback $callback
     * @param \System\Object $object
     * @return \System\IAsyncResult
     */
    public function BeginInvoke($document, $callback, $object) {}

    /**
     * @param \System\IAsyncResult $result
     * @return void
     */
    public function EndInvoke($result) {}

}
