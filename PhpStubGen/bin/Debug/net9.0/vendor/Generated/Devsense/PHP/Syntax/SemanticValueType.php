<?php
declare(strict_types=1);

namespace Devsense\PHP\Syntax;

/**
 * Stub generated from .NET type Devsense.PHP.Syntax.SemanticValueType
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Compressed parser value.
 */
class SemanticValueType extends \System\ValueType
{
    /**
     * @var bool
     */
    public $Bool;

    /**
     * @var int
     */
    public $Long;

    /**
     * @var float
     */
    public $Double;

    /**
     * @var int
     */
    public $Integer;

    /**
     * @var \System\Object
     */
    public $Object;

    /**
     * @var string
     */
    public $String;

    /**
     * @var \Devsense\PHP\Syntax\AliasKind
     */
    public $Kind;

    /**
     * @var \Devsense\PHP\Syntax\Tokens
     * The original token.
     */
    public $Token;

    /**
     * @var \Devsense\PHP\Syntax\Tokens
     * Token that encapsulates the string literal.
     */
    public $QuoteToken;

    /**
     * @var \Devsense\PHP\Syntax\QualifiedName
     */
    public $QualifiedName;

    /**
     * @var \Devsense\PHP\Syntax\QualifiedNameRef
     */
    public $QualifiedNameReference;

    /**
     * @var \Devsense\PHP\Syntax\Ast\TypeRef
     */
    public $TypeReference;

    /**
     * @var \Devsense\PHP\Syntax\Ast\LangElement
     */
    public $Node;

    /**
     * @var \Devsense\PHP\Syntax\Ast\ActualParam
     */
    public $Param;

    /**
     * @var \Devsense\PHP\Syntax\Ast\FormalParam
     */
    public $FormalParam;

    /**
     * @var \Devsense\PHP\Syntax\Ast\ArrayItem
     */
    public $Item;

    /**
     * @var \Devsense\PHP\Syntax\Ast\ForeachVar
     */
    public $ForeachVar;

    /**
     * @var \Devsense\PHP\Syntax\Ast\UseBase
     */
    public $Use;

    /**
     * @var \Devsense\PHP\Syntax\Lexer\HereDocTokenValue
     */
    public $HereDocValue;

    /**
     * @var \Devsense\PHP\Syntax\PhpMemberAttributes
     */
    public $PhpMemberAttributes;

}
