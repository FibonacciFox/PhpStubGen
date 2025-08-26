<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.ParseOptions
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents parse options common to C# and VB.
 */
abstract class ParseOptions
{
    /**
     * @var \Microsoft\CodeAnalysis\SourceCodeKind
     * Specifies whether to parse as regular code files, script files or interactive code.
     */
    public $Kind;

    /**
     * @var \Microsoft\CodeAnalysis\SourceCodeKind
     * Gets the specified source code kind, which is the value that was specified in the call to the constructor, or modified using the  method.
     */
    public $SpecifiedKind;

    /**
     * @var \Microsoft\CodeAnalysis\DocumentationMode
     * Gets a value indicating whether the documentation comments are parsed.
     */
    public $DocumentationMode;

    /**
     * @var string
     * Gets the source language ("C#" or "Visual Basic").
     */
    public $Language;

    /**
     * Creates a new options instance with the specified source code kind.
     * @param \Microsoft\CodeAnalysis\SourceCodeKind $kind
     * @return \Microsoft\CodeAnalysis\ParseOptions
     */
    public function WithKind($kind) {}

    /**
     * @param \Microsoft\CodeAnalysis\SourceCodeKind $kind
     * @return \Microsoft\CodeAnalysis\ParseOptions
     */
    public function CommonWithKind($kind) {}

    /**
     * Creates a new options instance with the specified documentation mode.
     * @param \Microsoft\CodeAnalysis\DocumentationMode $documentationMode
     * @return \Microsoft\CodeAnalysis\ParseOptions
     */
    public function WithDocumentationMode($documentationMode) {}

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
