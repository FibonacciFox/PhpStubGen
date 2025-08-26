<?php
declare(strict_types=1);

namespace DialogHostAvalonia;

/**
 * Stub generated from .NET type DialogHostAvalonia.DialogOverlayPopupHost
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class DialogOverlayPopupHost extends \Avalonia\Controls\ContentControl implements \Avalonia\Input\ICustomKeyboardNavigation
{
    /**
     * @var bool
     */
    public $IsOpen;

    /**
     * @var bool
     * Controls  and  calls. Used for closing animations
     */
    public $IsActuallyOpen;

    /**
     * @var bool
     */
    public $DisableOpeningAnimation;

    /**
     * @var \DialogHostAvalonia\Positioners\IDialogPopupPositioner
     */
    public $PopupPositioner;

    /**
     * @return void
     */
    public function Show() {}

    /**
     * @return void
     */
    public function Hide() {}

}
