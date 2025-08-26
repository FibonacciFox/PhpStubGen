<?php
declare(strict_types=1);

namespace NGettext\Plural\Ast;

/**
 * Stub generated from .NET type NGettext.Plural.Ast.TokenDefinition.LeftDenotationGetterDelegate
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class LeftDenotationGetterDelegate extends \System\MulticastDelegate
{
    /**
     * @param \NGettext\Plural\Ast\Token $self
     * @param \NGettext\Plural\Ast\Token $left
     * @return \NGettext\Plural\Ast\Token
     */
    public function Invoke($self, $left) {}

    /**
     * @param \NGettext\Plural\Ast\Token $self
     * @param \NGettext\Plural\Ast\Token $left
     * @param \System\AsyncCallback $callback
     * @param \System\Object $object
     * @return \System\IAsyncResult
     */
    public function BeginInvoke($self, $left, $callback, $object) {}

    /**
     * @param \System\IAsyncResult $result
     * @return \NGettext\Plural\Ast\Token
     */
    public function EndInvoke($result) {}

}
