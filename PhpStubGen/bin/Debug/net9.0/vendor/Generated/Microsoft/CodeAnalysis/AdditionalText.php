<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.AdditionalText
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a non source code file.
 */
abstract class AdditionalText
{
    /**
     * @var string
     * Path to the text.
     */
    public $Path;

    /**
     * Returns a  with the contents of this file, or null if there were errors reading the file.
     * @param \System\Threading\CancellationToken $cancellationToken
     * @return \Microsoft\CodeAnalysis\Text\SourceText
     */
    public function GetText($cancellationToken = null) {}

}
