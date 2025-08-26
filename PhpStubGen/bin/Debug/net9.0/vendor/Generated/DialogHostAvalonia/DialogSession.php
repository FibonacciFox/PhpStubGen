<?php
declare(strict_types=1);

namespace DialogHostAvalonia;

/**
 * Stub generated from .NET type DialogHostAvalonia.DialogSession
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Allows an open dialog to be managed. Use is only permitted during a single display operation.
 */
class DialogSession
{
    /**
     * @var bool
     * Indicates if the dialog session has ended.  Once ended no further method calls will be permitted.
     */
    public $IsEnded;

    /**
     * @var \System\Object
     * Gets the  which is currently displayed, so this could be a view model or a UI element.
     */
    public $Content;

    /**
     * @method void Close(\System\Object $parameter)
     */
    /**
     * Update the current content in the dialog.
     * @param \System\Object $content
     * @return void
     */
    public function UpdateContent($content) {}

    /**
     * Closes the dialog.
     * @return void
     */
    public function Close() {}

}
