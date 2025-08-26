<?php
declare(strict_types=1);

namespace Pchp\CodeAnalysis;

/**
 * Stub generated from .NET type Pchp.CodeAnalysis.PhpSyntaxTree
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Adapter providing  from  and storing parse diagnostics.
 */
class PhpSyntaxTree extends \Microsoft\CodeAnalysis\SyntaxTree
{
    /**
     * @var \Devsense\PHP\Syntax\Ast\GlobalCode
     * Gets constructed global code (ast root).
     */
    public $Root;

    /**
     * @var \Pchp\CodeAnalysis\PhpSyntaxTree
     * In case of Phar entry, gets or set the PHAR stub.
     */
    public $PharStubFile;

    /**
     * @var bool
     * Gets value indicating the file is a PHAR entry.
     */
    public $IsPharEntry;

    /**
     * @var bool
     * Whether the code is a phar stub.
     */
    public $IsPharStub;

    /**
     * @var \System\Version
     */
    public static $LatestLanguageVersion;

    /**
     * @var \System\Version
     */
    public static $DefaultLanguageVersion;

    /**
     * @var \System\Text\Encoding
     */
    public $Encoding;

    /**
     * @var string
     */
    public $FilePath;

    /**
     * @var bool
     */
    public $HasCompilationUnitRoot;

    /**
     * @var int
     */
    public $Length;

    /**
     * Gets file path for the debug document and embedded text feature. In most cases it is equivalent to , in synthesized stubs (phar stub) it may be a generated file name.
     * @return string
     */
    public function GetDebugSourceDocumentPath() {}

    /**
     * @param \Microsoft\CodeAnalysis\Text\SourceText $sourceText
     * @param \Pchp\CodeAnalysis\PhpParseOptions $parseOptions
     * @param \Pchp\CodeAnalysis\PhpParseOptions $scriptParseOptions
     * @param string $fname
     * @return \Pchp\CodeAnalysis\PhpSyntaxTree
     */
    public static function ParseCode($sourceText, $parseOptions, $scriptParseOptions, $fname) {}

    /**
     * @param \Microsoft\CodeAnalysis\Text\TextSpan $span
     * @param \System\Threading\CancellationToken $cancellationToken
     * @return \Microsoft\CodeAnalysis\FileLinePositionSpan
     */
    public function GetLineSpan($span, $cancellationToken = null) {}

    /**
     * @param \Microsoft\CodeAnalysis\Text\TextSpan $span
     * @return \Microsoft\CodeAnalysis\Location
     */
    public function GetLocation($span) {}

    /**
     * @param \Microsoft\CodeAnalysis\Text\TextSpan $span
     * @param \System\Threading\CancellationToken $cancellationToken
     * @return \Microsoft\CodeAnalysis\FileLinePositionSpan
     */
    public function GetMappedLineSpan($span, $cancellationToken = null) {}

    /**
     * @param \Microsoft\CodeAnalysis\SyntaxNode $node
     * @return \Microsoft\CodeAnalysis\SyntaxReference
     */
    public function GetReference($node) {}

    /**
     * @param \System\Threading\CancellationToken $cancellationToken
     * @return \Microsoft\CodeAnalysis\Text\SourceText
     */
    public function GetText($cancellationToken = null) {}

    /**
     * @return bool
     */
    public function HasHiddenRegions() {}

    /**
     * @param \Microsoft\CodeAnalysis\SyntaxTree $tree
     * @param bool $topLevel
     * @return bool
     */
    public function IsEquivalentTo($tree, $topLevel = null) {}

    /**
     * @param \Microsoft\CodeAnalysis\Text\SourceText $newText
     * @return \Microsoft\CodeAnalysis\SyntaxTree
     */
    public function WithChangedText($newText) {}

    /**
     * @param string $path
     * @return \Microsoft\CodeAnalysis\SyntaxTree
     */
    public function WithFilePath($path) {}

    /**
     * @param \Microsoft\CodeAnalysis\SyntaxNode $root
     * @param \Microsoft\CodeAnalysis\ParseOptions $options
     * @return \Microsoft\CodeAnalysis\SyntaxTree
     */
    public function WithRootAndOptions($root, $options) {}

}
