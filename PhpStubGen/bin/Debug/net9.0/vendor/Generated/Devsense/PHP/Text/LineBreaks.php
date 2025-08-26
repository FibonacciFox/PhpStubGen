<?php
declare(strict_types=1);

namespace Devsense\PHP\Text;

/**
 * Stub generated from .NET type Devsense.PHP.Text.LineBreaks
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class LineBreaks implements \Devsense\PHP\Text\ILineBreaks
{
    /**
     * @var int
     */
    public $Count;

    /**
     * @var int
     */
    public $TextLength;

    /**
     * @var int
     * Amount of lines in the document.
     */
    public $LinesCount;

    /**
     * @param int $index
     * @return int
     */
    public function EndOfLineBreak($index) {}

    /**
     * @param string $text
     * @return \Devsense\PHP\Text\LineBreaks
     */
    public static function Create($text) {}

    /**
     * @return int
     */
    public function get_Count() {}

    /**
     * @return int
     */
    public function get_TextLength() {}

}
