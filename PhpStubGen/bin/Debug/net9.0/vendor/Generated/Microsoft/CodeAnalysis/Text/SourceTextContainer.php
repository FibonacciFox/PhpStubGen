<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis\Text;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.Text.SourceTextContainer
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * An object that contains an instance of a SourceText and raises events when its current instance changes.
 */
abstract class SourceTextContainer
{
    /**
     * @var \Microsoft\CodeAnalysis\Text\SourceText
     * The current text instance.
     */
    public $CurrentText;

    /**
     * @var \Pchp\Core\ClrEvent
     * Raised when the current text instance changes.
     * Use: $hook = $this->TextChanged->add(callable $callback);
     */
    public $TextChanged;

}
