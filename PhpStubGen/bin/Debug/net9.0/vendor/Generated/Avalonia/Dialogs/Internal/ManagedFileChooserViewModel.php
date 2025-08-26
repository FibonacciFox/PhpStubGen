<?php
declare(strict_types=1);

namespace Avalonia\Dialogs\Internal;

/**
 * Stub generated from .NET type Avalonia.Dialogs.Internal.ManagedFileChooserViewModel
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class ManagedFileChooserViewModel extends \Avalonia\Dialogs\Internal\AvaloniaDialogsInternalViewModelBase
{
    /**
     * @var string
     */
    public $Location;

    /**
     * @var string
     */
    public $FileName;

    /**
     * @var bool
     */
    public $SelectingFolder;

    /**
     * @var bool
     */
    public $ShowFilters;

    /**
     * @var \Avalonia\Controls\SelectionMode
     */
    public $SelectionMode;

    /**
     * @var string
     */
    public $Title;

    /**
     * @var int
     */
    public $QuickLinksSelectedIndex;

    /**
     * @var \Avalonia\Dialogs\Internal\ManagedFileChooserFilterViewModel
     */
    public $SelectedFilter;

    /**
     * @var bool
     */
    public $ShowHiddenFiles;

    /**
     * @var \Pchp\Core\ClrEvent
     * Use: $hook = $this->CancelRequested->add(callable $callback);
     */
    public $CancelRequested;

    /**
     * @var \Pchp\Core\ClrEvent
     * Use: $hook = $this->CompleteRequested->add(callable $callback);
     */
    public $CompleteRequested;

    /**
     * @var \Pchp\Core\ClrEvent
     * Use: $hook = $this->OverwritePrompt->add(callable $callback);
     */
    public $OverwritePrompt;

    /**
     * @method void Navigate(string $path, string $initialSelectionName)
     */
    /**
     * @return void
     */
    public function EnterPressed() {}

    /**
     * @return void
     */
    public function Refresh() {}

    /**
     * @param \Avalonia\Platform\Storage\IStorageFolder $path
     * @param string $initialSelectionName
     * @return void
     */
    public function Navigate($path, $initialSelectionName = null) {}

    /**
     * @return void
     */
    public function GoUp() {}

    /**
     * @return void
     */
    public function Cancel() {}

    /**
     * @param \System\Object $_
     * @return bool
     */
    public function CanOk($_) {}

    /**
     * @return void
     */
    public function Ok() {}

    /**
     * @param \Avalonia\Dialogs\Internal\ManagedFileChooserItemViewModel $item
     * @return void
     */
    public function SelectSingleFile($item) {}

}
