<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis\Text;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.Text.TextChangeEventArgs
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents state for a TextChanged event.
 */
class TextChangeEventArgs extends \System\EventArgs
{
    /**
     * @var \Microsoft\CodeAnalysis\Text\SourceText
     * Gets the text before the change.
     */
    public $OldText;

    /**
     * @var \Microsoft\CodeAnalysis\Text\SourceText
     * Gets the text after the change.
     */
    public $NewText;

}
