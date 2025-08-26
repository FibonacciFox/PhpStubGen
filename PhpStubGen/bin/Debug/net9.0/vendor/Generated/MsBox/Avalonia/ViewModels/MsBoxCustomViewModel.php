<?php
declare(strict_types=1);

namespace MsBox\Avalonia\ViewModels;

/**
 * Stub generated from .NET type MsBox.Avalonia.ViewModels.MsBoxCustomViewModel
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class MsBoxCustomViewModel extends \MsBox\Avalonia\ViewModels\AbstractMsBoxViewModel
{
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
     * @var \MsBox\Avalonia\ViewModels\Commands\RelayCommand
     */
    public $ButtonClickCommand;

    /**
     * @param string $parameter
     * @return void
     */
    public function ButtonClick($parameter) {}

}
