<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.Location
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * A program location in source code.
 */
abstract class Location
{
    /**
     * @var \Microsoft\CodeAnalysis\LocationKind
     * Location kind (None/SourceFile/MetadataFile).
     */
    public $Kind;

    /**
     * @var bool
     * Returns true if the location represents a specific location in a source code file.
     */
    public $IsInSource;

    /**
     * @var bool
     * Returns true if the location is in metadata.
     */
    public $IsInMetadata;

    /**
     * @var \Microsoft\CodeAnalysis\SyntaxTree
     * The syntax tree this location is located in or null if not in a syntax tree.
     */
    public $SourceTree;

    /**
     * @var \Microsoft\CodeAnalysis\IModuleSymbol
     * Returns the metadata module the location is associated with or null if the module is not available.
     */
    public $MetadataModule;

    /**
     * @var \Microsoft\CodeAnalysis\Text\TextSpan
     * The location within the syntax tree that this location is associated with.
     */
    public $SourceSpan;

    /**
     * @var \Microsoft\CodeAnalysis\Location
     * A location of kind LocationKind.None.
     */
    public static $None;

    /**
     * @method \Microsoft\CodeAnalysis\Location Create(string $filePath, \Microsoft\CodeAnalysis\Text\TextSpan $textSpan, \Microsoft\CodeAnalysis\Text\LinePositionSpan $lineSpan)
     */
    /**
     * Gets the location in terms of path, line and column.
     * @return \Microsoft\CodeAnalysis\FileLinePositionSpan that contains path, line and column information.  Returns an invalid span (see ) if the information is not available.  The values are not affected by line mapping directives (#line in C# or #ExternalSource in VB).
     */
    public function GetLineSpan() {}

    /**
     * Gets the location in terms of path, line and column after applying source line mapping directives (#line in C# or #ExternalSource in VB).
     * @return \Microsoft\CodeAnalysis\FileLinePositionSpan that contains file, line and column information, or an invalid span (see ) if not available.
     */
    public function GetMappedLineSpan() {}

    /**
     * @param \System\Object $obj
     * @return bool
     */
    public function Equals($obj) {}

    /**
     * @return int
     */
    public function GetHashCode() {}

    /**
     * @return string
     */
    public function ToString() {}

    /**
     * Creates an instance of a  for a span in a .
     * @param \Microsoft\CodeAnalysis\SyntaxTree $syntaxTree
     * @param \Microsoft\CodeAnalysis\Text\TextSpan $textSpan
     * @return \Microsoft\CodeAnalysis\Location
     */
    public static function Create($syntaxTree, $textSpan) {}

}
