<?php
declare(strict_types=1);

namespace System\Drawing\Printing;

/**
 * Stub generated from .NET type System.Drawing.Printing.PrinterSettings.PaperSizeCollection
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class PaperSizeCollection implements \System\Collections\ICollection
{
    /**
     * @var int
     */
    public $Count;

    /**
     * @param \System\Drawing\Printing\PaperSize $paperSize
     * @return int
     */
    public function Add($paperSize) {}

    /**
     * @param array $paperSizes
     * @param int $index
     * @return void
     */
    public function CopyTo($paperSizes, $index) {}

    /**
     * @return \System\Collections\IEnumerator
     */
    public function GetEnumerator() {}

    /**
     * @return int
     */
    public function get_Count() {}

    /**
     * @return \System\Object
     */
    public function get_SyncRoot() {}

    /**
     * @return bool
     */
    public function get_IsSynchronized() {}

}
