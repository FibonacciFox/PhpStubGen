<?php
declare(strict_types=1);

namespace Pchp\CodeAnalysis;

/**
 * Stub generated from .NET type Pchp.CodeAnalysis.PhpParseOptions
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * This class stores several source parsing related options and offers access to their values.
 */
class PhpParseOptions extends \Microsoft\CodeAnalysis\ParseOptions
{
    /**
     * @var \Pchp\CodeAnalysis\PhpParseOptions
     * The default parse options.
     */
    public static $Default;

    /**
     * @var \System\Version
     * Gets required language version. null value respects the parser's default which is always the latest version.
     */
    public $LanguageVersion;

    /**
     * @var bool
     * Whether to allow the deprecated short open tag syntax.
     */
    public $AllowShortOpenTags;

    /**
     * @var string
     */
    public $Language;

    /**
     * @method bool Equals(\Pchp\CodeAnalysis\PhpParseOptions $other)
     */
    /**
     * @param \Microsoft\CodeAnalysis\SourceCodeKind $kind
     * @return \Pchp\CodeAnalysis\PhpParseOptions
     */
    public function WithKind($kind) {}

    /**
     * @param \Microsoft\CodeAnalysis\DocumentationMode $documentationMode
     * @return \Pchp\CodeAnalysis\PhpParseOptions
     */
    public function WithDocumentationMode($documentationMode) {}

    /**
     * @param \Microsoft\CodeAnalysis\SourceCodeKind $kind
     * @return \Microsoft\CodeAnalysis\ParseOptions
     */
    public function CommonWithKind($kind) {}

    /**
     * Language version.
     * @param \System\Version $version
     * @return \Pchp\CodeAnalysis\PhpParseOptions
     */
    public function WithLanguageVersion($version) {}

    /**
     * @param \System\Object $obj
     * @return bool
     */
    public function Equals($obj) {}

    /**
     * @return int
     */
    public function GetHashCode() {}

}
