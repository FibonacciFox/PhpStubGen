<?php
declare(strict_types=1);

namespace Pchp\CodeAnalysis;

/**
 * Stub generated from .NET type Pchp.CodeAnalysis.AstUtils
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class AstUtils
{
    /**
     * Creates new struct with updated .
     * @param \Devsense\PHP\Syntax\CompleteToken $t
     * @param string $text
     * @return \Devsense\PHP\Syntax\CompleteToken
     */
    public static function WithTokenText($t, $text) {}

    /**
     * Creates new struct with updated .
     * @param \Devsense\PHP\Syntax\CompleteToken $t
     * @param \Devsense\PHP\Syntax\Tokens $token
     * @return \Devsense\PHP\Syntax\CompleteToken
     */
    public static function WithToken($t, $token) {}

    /**
     * Gets value indicating the token is an ignored token - whitespace or comment.
     * @param \Devsense\PHP\Syntax\CompleteToken $t
     * @return bool
     */
    public static function IsWhitespace($t) {}

    /**
     * Determines whether method has $this variable.
     * @param \Devsense\PHP\Syntax\Ast\MethodDecl $method
     * @return bool
     */
    public static function HasThisVariable($method) {}

    /**
     * @param \Devsense\PHP\Syntax\Ast\AstNode $routine
     * @return \Devsense\PHP\Text\Span
     */
    public static function BodySpanOrInvalid($routine) {}

    /**
     * Gets  from source position.
     * @param \Devsense\PHP\Text\ILineBreaks $lines
     * @param int $pos
     * @return \Microsoft\CodeAnalysis\Text\LinePosition
     */
    public static function LinePosition($lines, $pos) {}

    /**
     * Gets value indicating this entry will be skipped.
     * @param \Devsense\PHP\Phar\Entry $entry
     * @return bool
     */
    public static function IsIgnoredEntry($entry) {}

    /**
     * Determines whether to treat given PHAR entry as a PHP source file (whether to compile it).
     * @param \Devsense\PHP\Phar\Entry $entry
     * @return bool
     */
    public static function IsCompileEntry($entry) {}

    /**
     * Returns the offset of the location specified by (zero-based) line and character from the start of the file. In the case of invalid line, -1 is returned.
     * @param \Pchp\CodeAnalysis\PhpSyntaxTree $tree
     * @param \Microsoft\CodeAnalysis\Text\LinePosition $linePosition
     * @return int
     */
    public static function GetOffset($tree, $linePosition) {}

    /**
     * Lookups notation determining given field as app-static instead of context-static.
     * @param \Devsense\PHP\Syntax\Ast\FieldDeclList $field
     * @return bool
     */
    public static function IsAppStatic($field) {}

    /**
     * Wraps given  into  representing the same value.
     * @param \Devsense\PHP\Text\Span $span
     * @return \Microsoft\CodeAnalysis\Text\TextSpan
     */
    public static function ToTextSpan($span) {}

    /**
     * Gets text span of given expression.
     * @param \Pchp\CodeAnalysis\Semantics\BoundExpression $expression
     * @return \Microsoft\CodeAnalysis\Text\TextSpan
     */
    public static function GetTextSpan($expression) {}

    /**
     * CLR compliant anonymous class name.
     * @param \Devsense\PHP\Syntax\Ast\AnonymousTypeDecl $tdecl
     * @return string
     */
    public static function GetAnonymousTypeName($tdecl) {}

    /**
     * Builds qualified name for an anonymous PHP class. Instead of name provided by parser, we do create our own which is more readable and shorter.
     * @param \Devsense\PHP\Syntax\Ast\AnonymousTypeDecl $tdecl
     * @return \Devsense\PHP\Syntax\QualifiedName
     */
    public static function GetAnonymousTypeQualifiedName($tdecl) {}

    /**
     * Gets containing routine element (function, method or lambda).
     * @param \Devsense\PHP\Syntax\Ast\ILangElement $element
     * @return \Devsense\PHP\Syntax\Ast\ILangElement
     */
    public static function GetContainingRoutine($element) {}

    /**
     * @param \Devsense\PHP\Syntax\Ast\DeclareStmt $declStmt
     * @return \Microsoft\CodeAnalysis\Text\TextSpan
     */
    public static function GetDeclareClauseSpan($declStmt) {}

    /**
     * Gets the span of "as" keyword in between enumeree and variables.
     * @param \Devsense\PHP\Syntax\Ast\ForeachStmt $stmt
     * @return \Microsoft\CodeAnalysis\Text\TextSpan
     */
    public static function GetMoveNextSpan($stmt) {}

    /**
     * @param \Devsense\PHP\Ast\DocBlock\IDocBlock $doc
     * @param string $default
     * @return string
     */
    public static function SummaryOrDefault($doc, $default = null) {}

}
