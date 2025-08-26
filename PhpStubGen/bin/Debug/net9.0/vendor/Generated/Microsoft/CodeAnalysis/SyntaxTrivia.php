<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.SyntaxTrivia
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a trivia in the syntax tree. This is the language agnostic equivalent of  and .
 */
class SyntaxTrivia extends \System\ValueType
{
    /**
     * @var int
     * An integer representing the language specific kind of this trivia.
     */
    public $RawKind;

    /**
     * @var string
     * The language name that this trivia is syntax of.
     */
    public $Language;

    /**
     * @var \Microsoft\CodeAnalysis\SyntaxToken
     * The parent token that contains this token in its LeadingTrivia or TrailingTrivia collection.
     */
    public $Token;

    /**
     * @var \Microsoft\CodeAnalysis\Text\TextSpan
     * The absolute span of this trivia in characters. If this trivia is a structured trivia then the returned span will not include spans of any leading or trailing trivia present on the child non-terminal node of this trivia.
     */
    public $Span;

    /**
     * @var int
     * Same as accessing  on .
     */
    public $SpanStart;

    /**
     * @var \Microsoft\CodeAnalysis\Text\TextSpan
     * The absolute span of this trivia in characters. If this trivia is a structured trivia then the returned span will include spans of any leading or trailing trivia present on the child non-terminal node of this trivia.
     */
    public $FullSpan;

    /**
     * @var bool
     * Determines whether this trivia has any diagnostics on it. If this trivia is a structured trivia then the returned value will indicate whether this trivia or any of its descendant nodes, tokens or trivia have any diagnostics on them.
     */
    public $ContainsDiagnostics;

    /**
     * @var bool
     * Determines whether this trivia is a structured trivia.
     */
    public $HasStructure;

    /**
     * @var bool
     * Determines whether this trivia represents a preprocessor directive.
     */
    public $IsDirective;

    /**
     * @var \Microsoft\CodeAnalysis\SyntaxTree
     * SyntaxTree which contains current SyntaxTrivia.
     */
    public $SyntaxTree;

    /**
     * @method bool HasAnnotations(array $annotationKinds)
     * @method bool Equals(\System\Object $obj)
     * @method \Microsoft\CodeAnalysis\SyntaxTrivia WithoutAnnotations(string $annotationKind)
     */
    /**
     * Determines whether this trivia is a descendant of a structured trivia.
     * @return bool
     */
    public function IsPartOfStructuredTrivia() {}

    /**
     * Determines where this trivia has annotations of the specified annotation kind.
     * @param string $annotationKind
     * @return bool
     */
    public function HasAnnotations($annotationKind) {}

    /**
     * Determines whether this trivia has the specific annotation.
     * @param \Microsoft\CodeAnalysis\SyntaxAnnotation $annotation
     * @return bool
     */
    public function HasAnnotation($annotation) {}

    /**
     * Returns the child non-terminal node representing the syntax tree structure under this structured trivia.
     * @return \Microsoft\CodeAnalysis\SyntaxNode The child non-terminal node representing the syntax tree structure under this structured trivia.
     */
    public function GetStructure() {}

    /**
     * Returns the string representation of this trivia. If this trivia is structured trivia then the returned string will not include any leading or trailing trivia present on the StructuredTriviaSyntax node of this trivia.
     * @return string The string representation of this trivia.
     */
    public function ToString() {}

    /**
     * Returns the full string representation of this trivia. If this trivia is structured trivia then the returned string will include any leading or trailing trivia present on the StructuredTriviaSyntax node of this trivia.
     * @return string The full string representation of this trivia.
     */
    public function ToFullString() {}

    /**
     * Writes the full text of this trivia to the specified TextWriter.
     * @param \System\IO\TextWriter $writer
     * @return void
     */
    public function WriteTo($writer) {}

    /**
     * Determines whether the supplied  is equal to this .
     * @param \Microsoft\CodeAnalysis\SyntaxTrivia $other
     * @return bool
     */
    public function Equals($other) {}

    /**
     * Serves as hash function for .
     * @return int
     */
    public function GetHashCode() {}

    /**
     * Creates a new SyntaxTrivia with the specified annotations.
     * @param array $annotations
     * @return \Microsoft\CodeAnalysis\SyntaxTrivia
     */
    public function WithAdditionalAnnotations($annotations) {}

    /**
     * Creates a new SyntaxTrivia without the specified annotations.
     * @param array $annotations
     * @return \Microsoft\CodeAnalysis\SyntaxTrivia
     */
    public function WithoutAnnotations($annotations) {}

    /**
     * Copies all SyntaxAnnotations, if any, from this SyntaxTrivia instance and attaches them to a new instance based on .
     * @param \Microsoft\CodeAnalysis\SyntaxTrivia $trivia
     * @return \Microsoft\CodeAnalysis\SyntaxTrivia
     */
    public function CopyAnnotationsTo($trivia) {}

    /**
     * Get the location of this trivia.
     * @return \Microsoft\CodeAnalysis\Location
     */
    public function GetLocation() {}

    /**
     * Determines if this trivia is equivalent to the specified trivia.
     * @param \Microsoft\CodeAnalysis\SyntaxTrivia $trivia
     * @return bool
     */
    public function IsEquivalentTo($trivia) {}

}
