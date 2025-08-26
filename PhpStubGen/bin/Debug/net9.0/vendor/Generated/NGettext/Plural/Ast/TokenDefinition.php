<?php
declare(strict_types=1);

namespace NGettext\Plural\Ast;

/**
 * Stub generated from .NET type NGettext.Plural.Ast.TokenDefinition
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * A token definition that describes behavior of token with specified type.
 */
class TokenDefinition
{
    /**
     * @var \NGettext\Plural\Ast\TokenType
     * Gets type of the token this definition associated with.
     */
    public $TokenType;

    /**
     * @var int
     * Gets or sets a left binding power.
     */
    public $LeftBindingPower;

    /**
     * Sets a null denotation getter.
     * @param \NGettext\Plural\Ast\TokenDefinition\NullDenotationGetterDelegate $nullDenotationGetter
     * @return \NGettext\Plural\Ast\TokenDefinition
     */
    public function SetNullDenotationGetter($nullDenotationGetter) {}

    /**
     * Sets a left denotation getter.
     * @param \NGettext\Plural\Ast\TokenDefinition\LeftDenotationGetterDelegate $leftDenotationGetter
     * @return \NGettext\Plural\Ast\TokenDefinition
     */
    public function SetLeftDenotationGetter($leftDenotationGetter) {}

    /**
     * Gets a null denotation token for given token using the null denotation getter.
     * @param \NGettext\Plural\Ast\Token $self
     * @return \NGettext\Plural\Ast\Token
     */
    public function GetNullDenotation($self) {}

    /**
     * Gets a left denotation token for given token using the left denotation getter.
     * @param \NGettext\Plural\Ast\Token $self
     * @param \NGettext\Plural\Ast\Token $left
     * @return \NGettext\Plural\Ast\Token
     */
    public function GetLeftDenotation($self, $left) {}

}
