<?php
declare(strict_types=1);

namespace HarfBuzzSharp;

/**
 * Stub generated from .NET type HarfBuzzSharp.GetTableDelegate
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class GetTableDelegate extends \System\MulticastDelegate
{
    /**
     * @param \HarfBuzzSharp\Face $face
     * @param \HarfBuzzSharp\Tag $tag
     * @return \HarfBuzzSharp\Blob
     */
    public function Invoke($face, $tag) {}

    /**
     * @param \HarfBuzzSharp\Face $face
     * @param \HarfBuzzSharp\Tag $tag
     * @param \System\AsyncCallback $callback
     * @param \System\Object $object
     * @return \System\IAsyncResult
     */
    public function BeginInvoke($face, $tag, $callback, $object) {}

    /**
     * @param \System\IAsyncResult $result
     * @return \HarfBuzzSharp\Blob
     */
    public function EndInvoke($result) {}

}
