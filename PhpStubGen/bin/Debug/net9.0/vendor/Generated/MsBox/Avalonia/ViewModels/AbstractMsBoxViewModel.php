<?php
declare(strict_types=1);

namespace MsBox\Avalonia\ViewModels;

/**
 * Stub generated from .NET type MsBox.Avalonia.ViewModels.AbstractMsBoxViewModel
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class AbstractMsBoxViewModel implements \System\ComponentModel\INotifyPropertyChanged, \MsBox\Avalonia\Base\IInput
{
    /**
     * @var bool
     */
    public $CanResize;

    /**
     * @var bool
     */
    public $HasHeader;

    /**
     * @var bool
     */
    public $HasIcon;

    /**
     * @var \Avalonia\Media\FontFamily
     */
    public $FontFamily;

    /**
     * @var string
     */
    public $ContentTitle;

    /**
     * @var string
     */
    public $ContentHeader;

    /**
     * @var string
     */
    public $ContentMessage;

    /**
     * @var bool
     */
    public $Markdown;

    /**
     * @var \Avalonia\Controls\WindowIcon
     */
    public $WindowIconPath;

    /**
     * @var \Avalonia\Media\Imaging\Bitmap
     */
    public $ImagePath;

    /**
     * @var float
     */
    public $MinWidth;

    /**
     * @var float
     */
    public $MaxWidth;

    /**
     * @var float
     */
    public $Width;

    /**
     * @var float
     */
    public $MinHeight;

    /**
     * @var float
     */
    public $MaxHeight;

    /**
     * @var float
     */
    public $Height;

    /**
     * @var \Avalonia\Controls\SystemDecorations
     */
    public $SystemDecorations;

    /**
     * @var bool
     */
    public $Topmost;

    /**
     * @var \Avalonia\Controls\SizeToContent
     */
    public $SizeToContent;

    /**
     * @var \Avalonia\Controls\WindowStartupLocation
     */
    public $LocationOfMyWindow;

    /**
     * @var bool
     */
    public $CloseOnClickAway;

    /**
     * @var \MsBox\Avalonia\ViewModels\Commands\RelayCommand
     */
    public $HyperLinkCommand;

    /**
     * @var string
     */
    public $HyperLinkText;

    /**
     * @var bool
     */
    public $IsHyperLinkVisible;

    /**
     * @var string
     */
    public $InputLabel;

    /**
     * @var string
     */
    public $InputValue;

    /**
     * @var bool
     */
    public $IsInputMultiline;

    /**
     * @var bool
     */
    public $IsInputVisible;

    /**
     * @var \Pchp\Core\ClrEvent
     * Use: $hook = $this->PropertyChanged->add(callable $callback);
     */
    public $PropertyChanged;

    /**
     * @return \System\Threading\Tasks\Task
     */
    public function Copy() {}

    /**
     * @param \System\ComponentModel\PropertyChangedEventHandler $value
     * @return void
     */
    public function add_PropertyChanged($value) {}

    /**
     * @param \System\ComponentModel\PropertyChangedEventHandler $value
     * @return void
     */
    public function remove_PropertyChanged($value) {}

    /**
     * @return string
     */
    public function get_InputValue() {}

}
