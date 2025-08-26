<?php
declare(strict_types=1);

namespace DialogHostAvalonia;

/**
 * Stub generated from .NET type DialogHostAvalonia.DialogHost
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class DialogHost extends \Avalonia\Controls\ContentControl
{
    /**
     * @var \Avalonia\Controls\Templates\IControlTemplate
     */
    public $PopupTemplate;

    /**
     * @var \DialogHostAvalonia\DialogOpenedEventHandler
     */
    public $DialogOpenedCallback;

    /**
     * @var \System\Windows\Input\ICommand
     */
    public $OpenDialogCommand;

    /**
     * @var \System\Windows\Input\ICommand
     */
    public $CloseDialogCommand;

    /**
     * @var string
     */
    public $Identifier;

    /**
     * @var \System\Object
     */
    public $DialogContent;

    /**
     * @var \Avalonia\Controls\Templates\IDataTemplate
     */
    public $DialogContentTemplate;

    /**
     * @var \Avalonia\Media\IBrush
     */
    public $OverlayBackground;

    /**
     * @var \Avalonia\Thickness
     */
    public $DialogMargin;

    /**
     * @var bool
     */
    public $IsOpen;

    /**
     * @var bool
     */
    public $CloseOnClickAway;

    /**
     * @var \System\Object
     */
    public $CloseOnClickAwayParameter;

    /**
     * @var bool
     */
    public $DisableOpeningAnimation;

    /**
     * @var \DialogHostAvalonia\Positioners\IDialogPopupPositioner
     * Allows to override popup positioner
     */
    public $PopupPositioner;

    /**
     * @var \DialogHostAvalonia\DialogSession
     * Returns a DialogSession for the currently open dialog for managing it programmatically. If no dialog is open, CurrentSession will return null
     */
    public $CurrentSession;

    /**
     * @var \DialogHostAvalonia\DialogClosingEventHandler
     */
    public $DialogClosingCallback;

    /**
     * @var \Pchp\Core\ClrEvent
     * Raised when a dialog is opened.
     * Use: $hook = $this->DialogOpened->add(callable $callback);
     */
    public $DialogOpened;

    /**
     * @var \Pchp\Core\ClrEvent
     * Raised just before a dialog is closed.
     * Use: $hook = $this->DialogClosing->add(callable $callback);
     */
    public $DialogClosing;

    /**
     * @method void Close(string $dialogIdentifier, \System\Object $parameter)
     */
    /**
     * Close a modal dialog.
     * @param string $dialogIdentifier of the instance where the dialog should be closed. Typically this will match an identifier set in XAML.
     * @return void
     */
    public static function Close($dialogIdentifier) {}

    /**
     * Retrieve the current dialog session for a DialogHost
     * @param string $dialogIdentifier The identifier to use to retrieve the DialogHost
     * @return \DialogHostAvalonia\DialogSession The DialogSession if one is in process, or null
     */
    public static function GetDialogSession($dialogIdentifier) {}

    /**
     * dialog instance exists
     * @param string $dialogIdentifier of the instance where the dialog should be closed. Typically this will match an identifier set in XAML.
     * @return bool
     */
    public static function IsDialogOpen($dialogIdentifier) {}

}
