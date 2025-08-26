<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.InitializationContext
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Context passed to a source generator when  is called
 */
class InitializationContext extends \System\ValueType
{
    /**
     * @var \System\Threading\CancellationToken
     * A  that can be checked to see if the initialization should be cancelled.
     */
    public $CancellationToken;

    /**
     * Register a  for this generator, which can be used to create an instance of an .
     * @param \Microsoft\CodeAnalysis\SyntaxReceiverCreator $receiverCreator A  that can be invoked to create an instance of
     * @return void
     */
    public function RegisterForSyntaxNotifications($receiverCreator) {}

}
