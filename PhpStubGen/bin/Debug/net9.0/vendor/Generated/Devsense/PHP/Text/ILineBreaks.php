<?php
declare(strict_types=1);

namespace Devsense\PHP\Text;

/**
 * Stub generated from .NET type Devsense.PHP.Text.ILineBreaks
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Manages information about line breaks in the document.
 */
interface ILineBreaks
{
    /**
     * @property int $Count Gets amount of line breaks.
     * @property int $TextLength Gets length of document.
     */
    /**
     * Gets position of -th line end, including its break characters.
     * @param int $index Index of te line.
     * @return int Position of the line end.
     */
    public function EndOfLineBreak($index);

}
