<?php
declare(strict_types=1);

namespace Devsense\PHP\Syntax;

/**
 * Stub generated from .NET type Devsense.PHP.Syntax.TokensExtension
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Extension methods for .
 */
abstract class TokensExtension
{
    /**
     * Gets interface|trait or class token.
     * @param \Devsense\PHP\Syntax\Ast\TypeDecl $tdecl
     * @return \Devsense\PHP\Syntax\Tokens
     */
    public static function AsTypeKeywordToken($tdecl) {}

    /**
     * @param \Devsense\PHP\Syntax\PhpMemberAttributes $attributes
     * @return \Devsense\PHP\Syntax\Tokens
     */
    public static function AsToken($attributes) {}

    /**
     * @param \Devsense\PHP\Syntax\Tokens $token
     * @return \Devsense\PHP\Syntax\PhpMemberAttributes
     */
    public static function ToModifier($token) {}

    /**
     * Gets value indicatng the token is "&".
     * @param \Devsense\PHP\Syntax\Tokens $token
     * @return bool
     */
    public static function IsAmpersand($token) {}

    /**
     * Gets category of a token in given lexical context.
     * @param \Devsense\PHP\Syntax\Tokens $token Token.
     * @param \Devsense\PHP\Syntax\Lexer $lexer Current lexer.
     * @return \Devsense\PHP\Syntax\TokenCategory A token category.
     */
    public static function GetTokenCategory($token, $lexer) {}

    /**
     * Indicates if token is a cast operator
     * @param \Devsense\PHP\Syntax\Tokens $token
     * @return bool
     */
    public static function IsCast($token) {}

}
