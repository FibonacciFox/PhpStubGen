<?php
declare(strict_types=1);

namespace System\Drawing\Printing;

/**
 * Stub generated from .NET type System.Drawing.Printing.PrintPageEventArgs
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class PrintPageEventArgs extends \System\EventArgs
{
    /**
     * @var bool
     */
    public $Cancel;

    /**
     * @var \System\Drawing\Graphics
     */
    public $Graphics;

    /**
     * @var bool
     */
    public $HasMorePages;

    /**
     * @var \System\Drawing\Rectangle
     */
    public $MarginBounds;

    /**
     * @var \System\Drawing\Rectangle
     */
    public $PageBounds;

    /**
     * @var \System\Drawing\Printing\PageSettings
     */
    public $PageSettings;

}
