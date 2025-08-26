<?php
declare(strict_types=1);

namespace HarfBuzzSharp;

/**
 * Stub generated from .NET type HarfBuzzSharp.GeneralCategoryDelegate
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class GeneralCategoryDelegate extends \System\MulticastDelegate
{
    /**
     * @param \HarfBuzzSharp\UnicodeFunctions $ufuncs
     * @param int $unicode
     * @return \HarfBuzzSharp\UnicodeGeneralCategory
     */
    public function Invoke($ufuncs, $unicode) {}

    /**
     * @param \HarfBuzzSharp\UnicodeFunctions $ufuncs
     * @param int $unicode
     * @param \System\AsyncCallback $callback
     * @param \System\Object $object
     * @return \System\IAsyncResult
     */
    public function BeginInvoke($ufuncs, $unicode, $callback, $object) {}

    /**
     * @param \System\IAsyncResult $result
     * @return \HarfBuzzSharp\UnicodeGeneralCategory
     */
    public function EndInvoke($result) {}

}
