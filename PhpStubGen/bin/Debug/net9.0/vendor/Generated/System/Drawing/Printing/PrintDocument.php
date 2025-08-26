<?php
declare(strict_types=1);

namespace System\Drawing\Printing;

/**
 * Stub generated from .NET type System.Drawing.Printing.PrintDocument
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class PrintDocument extends \System\ComponentModel\Component
{
    /**
     * @var \System\Drawing\Printing\PageSettings
     */
    public $DefaultPageSettings;

    /**
     * @var string
     */
    public $DocumentName;

    /**
     * @var bool
     */
    public $OriginAtMargins;

    /**
     * @var \System\Drawing\Printing\PrintController
     */
    public $PrintController;

    /**
     * @var \System\Drawing\Printing\PrinterSettings
     */
    public $PrinterSettings;

    /**
     * @var \Pchp\Core\ClrEvent
     * Use: $hook = $this->BeginPrint->add(callable $callback);
     */
    public $BeginPrint;

    /**
     * @var \Pchp\Core\ClrEvent
     * Use: $hook = $this->EndPrint->add(callable $callback);
     */
    public $EndPrint;

    /**
     * @var \Pchp\Core\ClrEvent
     * Use: $hook = $this->PrintPage->add(callable $callback);
     */
    public $PrintPage;

    /**
     * @var \Pchp\Core\ClrEvent
     * Use: $hook = $this->QueryPageSettings->add(callable $callback);
     */
    public $QueryPageSettings;

    /**
     * @return void
     */
    public function Print() {}

    /**
     * @return string
     */
    public function ToString() {}

}
