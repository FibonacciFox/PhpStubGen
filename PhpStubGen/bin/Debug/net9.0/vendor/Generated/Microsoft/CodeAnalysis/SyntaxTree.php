<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.SyntaxTree
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * The parsed representation of a source document.
 */
abstract class SyntaxTree
{
    /**
     * @var string
     * The path of the source document file.
     */
    public $FilePath;

    /**
     * @var bool
     * Returns true if this syntax tree has a root with SyntaxKind "CompilationUnit".
     */
    public $HasCompilationUnitRoot;

    /**
     * @var \Microsoft\CodeAnalysis\ParseOptions
     * The options used by the parser to produce the syntax tree.
     */
    public $Options;

    /**
     * @var int
     * The length of the text of the syntax tree.
     */
    public $Length;

    /**
     * @var \System\Text\Encoding
     * The text encoding of the source document.
     */
    public $Encoding;

    /**
     * Gets the text of the source document.
     * @param \System\Threading\CancellationToken $cancellationToken
     * @return \Microsoft\CodeAnalysis\Text\SourceText
     */
    public function GetText($cancellationToken = null) {}

    /**
     * Gets the root node of the syntax tree, causing computation if necessary.
     * @param \System\Threading\CancellationToken $cancellationToken
     * @return \Microsoft\CodeAnalysis\SyntaxNode
     */
    public function GetRoot($cancellationToken = null) {}

    /**
     * Create a new syntax tree based off this tree using a new source text.  If the new source text is a minor change from the current source text an incremental parse will occur reusing most of the current syntax tree internal data.  Otherwise, a full parse will occur using the new source text.
     * @param \Microsoft\CodeAnalysis\Text\SourceText $newText
     * @return \Microsoft\CodeAnalysis\SyntaxTree
     */
    public function WithChangedText($newText) {}

    /**
     * Gets the location in terms of path, line and column for a given span.
     * @param \Microsoft\CodeAnalysis\Text\TextSpan $span Span within the tree.
     * @param \System\Threading\CancellationToken $cancellationToken Cancellation token.
     * @return \Microsoft\CodeAnalysis\FileLinePositionSpan A valid  that contains path, line and column information. The values are not affected by line mapping directives (#line).
     */
    public function GetLineSpan($span, $cancellationToken = null) {}

    /**
     * Gets the location in terms of path, line and column after applying source line mapping directives (#line in C# or #ExternalSource in VB).
     * @param \Microsoft\CodeAnalysis\Text\TextSpan $span Span within the tree.
     * @param \System\Threading\CancellationToken $cancellationToken Cancellation token.
     * @return \Microsoft\CodeAnalysis\FileLinePositionSpan A valid  that contains path, line and column information.  If the location path is mapped the resulting path is the path specified in the corresponding #line, otherwise it's .  A location path is considered mapped if the first #line directive that precedes it and that either specifies an explicit file path or is #line default exists and specifies an explicit path.
     */
    public function GetMappedLineSpan($span, $cancellationToken = null) {}

    /**
     * Returns the visibility for the line at the given position.
     * @param int $position The position to check.
     * @param \System\Threading\CancellationToken $cancellationToken The cancellation token.
     * @return \Microsoft\CodeAnalysis\LineVisibility
     */
    public function GetLineVisibility($position, $cancellationToken = null) {}

    /**
     * Are there any hidden regions in the tree?
     * @return bool True if there is at least one hidden region.
     */
    public function HasHiddenRegions() {}

    /**
     * Gets a location for the specified text span.
     * @param \Microsoft\CodeAnalysis\Text\TextSpan $span
     * @return \Microsoft\CodeAnalysis\Location
     */
    public function GetLocation($span) {}

    /**
     * Determines if two trees are the same, disregarding trivia differences.
     * @param \Microsoft\CodeAnalysis\SyntaxTree $tree The tree to compare against.
     * @param bool $topLevel If true then the trees are equivalent if the contained nodes and tokens declaring metadata visible symbolic information are equivalent, ignoring any differences of nodes inside method bodies or initializer expressions, otherwise all nodes and tokens must be equivalent.
     * @return bool
     */
    public function IsEquivalentTo($tree, $topLevel = null) {}

    /**
     * Gets a SyntaxReference for a specified syntax node. SyntaxReferences can be used to regain access to a syntax node without keeping the entire tree and source text in memory.
     * @param \Microsoft\CodeAnalysis\SyntaxNode $node
     * @return \Microsoft\CodeAnalysis\SyntaxReference
     */
    public function GetReference($node) {}

    /**
     * Returns a new tree whose root and options are as specified and other properties are copied from the current tree.
     * @param \Microsoft\CodeAnalysis\SyntaxNode $root
     * @param \Microsoft\CodeAnalysis\ParseOptions $options
     * @return \Microsoft\CodeAnalysis\SyntaxTree
     */
    public function WithRootAndOptions($root, $options) {}

    /**
     * Returns a new tree whose  is the specified node and other properties are copied from the current tree.
     * @param string $path
     * @return \Microsoft\CodeAnalysis\SyntaxTree
     */
    public function WithFilePath($path) {}

    /**
     * Returns a  that represents the entire source text of this .
     * @return string
     */
    public function ToString() {}

}
