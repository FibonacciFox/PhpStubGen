<?php
declare(strict_types=1);

namespace Devsense\PHP\Syntax;

/**
 * Stub generated from .NET type Devsense.PHP.Syntax.Lexer
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * PHP lexer generated according to the PhpLexer.l grammar.
 */
class Lexer implements \System\IDisposable
{
    /**
     * @var \Devsense\PHP\Syntax\Lexer\LexicalStates
     */
    public $CurrentLexicalState;

    /**
     * @var int
     */
    public $TokenLength;

    /**
     * @var int
     */
    public $TokenChunkLength;

    /**
     * @var \Devsense\PHP\Ast\DocBlock\IDocBlock
     * Gets current doc comment.
     */
    public $DocComment;

    /**
     * @var \Devsense\PHP\Syntax\Lexer\LexicalStates
     */
    public $PreviousLexicalState;

    /**
     * @var \Devsense\PHP\Syntax\SemanticValueType
     */
    public $TokenValue;

    /**
     * @var \Devsense\PHP\Text\Span
     * Gets span of the current token.
     */
    public $TokenSpan;

    /**
     * @var \Devsense\PHP\Text\Span
     * Alias to .
     */
    public $TokenPosition;

    /**
     * @var string
     * Gets source text of the current token.
     */
    public $TokenText;

    /**
     * @method void Initialize(\System\IO\TextReader $reader, \Devsense\PHP\Syntax\Lexer\LexicalStates $lexicalState, bool $atBol)
     * @method void Initialize(\System\IO\TextReader $reader, \Devsense\PHP\Syntax\Lexer\LexicalStates $lexicalState, bool $atBol, int $positionShift)
     */
    /**
     * @param \System\IO\TextReader $reader
     * @param \Devsense\PHP\Syntax\Lexer\LexicalStates $lexicalState
     * @return void
     */
    public function Initialize($reader, $lexicalState) {}

    /**
     * @return void
     */
    public function Dispose() {}

    /**
     * Updates  and .
     * @return void
     */
    public function UpdateTokenPosition() {}

    /**
     * Gets next token and updates position within the source.
     * @return \Devsense\PHP\Syntax\Tokens
     */
    public function GetNextToken() {}

    /**
     * @param \System\Text\Encoding $encoding
     * @return int
     */
    public function GetTokenByteLength($encoding) {}

    /**
     * @param array $array
     * @param int $start
     * @param int $length
     * @return string
     */
    public function Intern($array, $start, $length) {}

    /**
     * @return \Devsense\PHP\Text\CharSpan
     */
    public function GetTokenSpan() {}

    /**
     * @param int $offset
     * @param int $length
     * @param bool $intern
     * @return string
     */
    public function GetText($offset, $length, $intern) {}

    /**
     * @return \Devsense\PHP\Syntax\Lexer\CompressedState
     */
    public function GetCompressedState() {}

    /**
     * @param \Devsense\PHP\Syntax\Lexer\CompressedState $state
     * @return void
     */
    public function RestoreCompressedState($state) {}

}
