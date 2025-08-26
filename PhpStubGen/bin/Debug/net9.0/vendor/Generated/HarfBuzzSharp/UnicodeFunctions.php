<?php
declare(strict_types=1);

namespace HarfBuzzSharp;

/**
 * Stub generated from .NET type HarfBuzzSharp.UnicodeFunctions
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class UnicodeFunctions extends \HarfBuzzSharp\NativeObject
{
    /**
     * @var \HarfBuzzSharp\UnicodeFunctions
     */
    public static $Default;

    /**
     * @var \HarfBuzzSharp\UnicodeFunctions
     */
    public static $Empty;

    /**
     * @var \HarfBuzzSharp\UnicodeFunctions
     */
    public $Parent;

    /**
     * @var bool
     */
    public $IsImmutable;

    /**
     * @method \HarfBuzzSharp\UnicodeCombiningClass GetCombiningClass(int $unicode)
     * @method \HarfBuzzSharp\UnicodeGeneralCategory GetGeneralCategory(int $unicode)
     * @method int GetMirroring(int $unicode)
     * @method \HarfBuzzSharp\Script GetScript(int $unicode)
     */
    /**
     * @return void
     */
    public function MakeImmutable() {}

    /**
     * @param int $unicode
     * @return \HarfBuzzSharp\UnicodeCombiningClass
     */
    public function GetCombiningClass($unicode) {}

    /**
     * @param int $unicode
     * @return \HarfBuzzSharp\UnicodeGeneralCategory
     */
    public function GetGeneralCategory($unicode) {}

    /**
     * @param int $unicode
     * @return int
     */
    public function GetMirroring($unicode) {}

    /**
     * @param int $unicode
     * @return \HarfBuzzSharp\Script
     */
    public function GetScript($unicode) {}

    /**
     * @param \HarfBuzzSharp\CombiningClassDelegate $del
     * @param \HarfBuzzSharp\ReleaseDelegate $destroy
     * @return void
     */
    public function SetCombiningClassDelegate($del, $destroy = null) {}

    /**
     * @param \HarfBuzzSharp\GeneralCategoryDelegate $del
     * @param \HarfBuzzSharp\ReleaseDelegate $destroy
     * @return void
     */
    public function SetGeneralCategoryDelegate($del, $destroy = null) {}

    /**
     * @param \HarfBuzzSharp\MirroringDelegate $del
     * @param \HarfBuzzSharp\ReleaseDelegate $destroy
     * @return void
     */
    public function SetMirroringDelegate($del, $destroy = null) {}

    /**
     * @param \HarfBuzzSharp\ScriptDelegate $del
     * @param \HarfBuzzSharp\ReleaseDelegate $destroy
     * @return void
     */
    public function SetScriptDelegate($del, $destroy = null) {}

    /**
     * @param \HarfBuzzSharp\ComposeDelegate $del
     * @param \HarfBuzzSharp\ReleaseDelegate $destroy
     * @return void
     */
    public function SetComposeDelegate($del, $destroy = null) {}

    /**
     * @param \HarfBuzzSharp\DecomposeDelegate $del
     * @param \HarfBuzzSharp\ReleaseDelegate $destroy
     * @return void
     */
    public function SetDecomposeDelegate($del, $destroy = null) {}

}
