<?php
declare(strict_types=1);

namespace Devsense\PHP\Syntax;

/**
 * Stub generated from .NET type Devsense.PHP.Syntax.Lexer.LexicalStates
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class LexicalStates
{
    public const int INITIAL = 0;
    public const int ST_IN_SCRIPTING = 1;
    public const int ST_DOUBLE_QUOTES = 2;
    public const int ST_SINGLE_QUOTES = 3;
    public const int ST_BACKQUOTE = 4;
    public const int ST_HEREDOC = 5;
    public const int ST_NEWDOC = 6;
    public const int ST_LOOKING_FOR_PROPERTY = 7;
    public const int ST_LOOKING_FOR_VARNAME = 8;
    public const int ST_DOC_COMMENT = 9;
    public const int ST_COMMENT = 10;
    public const int ST_ONE_LINE_COMMENT = 11;
    public const int ST_VAR_OFFSET = 12;
    public const int ST_END_HEREDOC = 13;
    public const int ST_NOWDOC = 14;
    public const int ST_HALT_COMPILER1 = 15;
    public const int ST_HALT_COMPILER2 = 16;
    public const int ST_HALT_COMPILER3 = 17;
    public const int ST_IN_STRING = 18;
    public const int ST_IN_SHELL = 19;
    public const int ST_IN_HEREDOC = 20;
}
