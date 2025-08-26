<?php
declare(strict_types=1);

namespace Devsense\PHP\Syntax;

/**
 * Stub generated from .NET type Devsense.PHP.Syntax.CompliantLexer
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * PHP lexer generated according to the PhpLexer.l grammar. Special implementation of the PHP lexer that skips empty nodes (open tag, comment, etc.), which is required by the PHP grammar.
 */
class CompliantLexer
{
    /**
     * @var \Devsense\PHP\Ast\DocBlock\IDocBlock
     */
    public $DocComment;

    /**
     * @var \Devsense\PHP\Text\Span
     */
    public $TokenPosition;

    /**
     * @var string
     */
    public $TokenText;

    /**
     * @var \Devsense\PHP\Syntax\SemanticValueType
     */
    public $TokenValue;

    /**
     * @var \Devsense\PHP\Syntax\CompleteToken
     */
    public $PreviousToken;

    /**
     * Get next token and store its actual position in the source unit. This implementation supports the functionality of zendlex, which skips empty nodes (open tag, comment, etc.).
     * @return int Next token.
     */
    public function GetNextToken() {}

    /**
     * @param array $expectedTokens
     * @return void
     */
    public function ReportError($expectedTokens) {}

}
