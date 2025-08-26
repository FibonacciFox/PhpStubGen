<?php
declare(strict_types=1);

namespace System\Drawing\Printing;

/**
 * Stub generated from .NET type System.Drawing.Printing.PreviewPrintController
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class PreviewPrintController extends \System\Drawing\Printing\PrintController
{
    /**
     * @var bool
     */
    public $IsPreview;

    /**
     * @var bool
     */
    public $UseAntiAlias;

    /**
     * @return array
     */
    public function GetPreviewPageInfo() {}

    /**
     * @param \System\Drawing\Printing\PrintDocument $document
     * @param \System\Drawing\Printing\PrintPageEventArgs $e
     * @return void
     */
    public function OnEndPage($document, $e) {}

    /**
     * @param \System\Drawing\Printing\PrintDocument $document
     * @param \System\Drawing\Printing\PrintEventArgs $e
     * @return void
     */
    public function OnEndPrint($document, $e) {}

    /**
     * @param \System\Drawing\Printing\PrintDocument $document
     * @param \System\Drawing\Printing\PrintPageEventArgs $e
     * @return \System\Drawing\Graphics
     */
    public function OnStartPage($document, $e) {}

    /**
     * @param \System\Drawing\Printing\PrintDocument $document
     * @param \System\Drawing\Printing\PrintEventArgs $e
     * @return void
     */
    public function OnStartPrint($document, $e) {}

}
