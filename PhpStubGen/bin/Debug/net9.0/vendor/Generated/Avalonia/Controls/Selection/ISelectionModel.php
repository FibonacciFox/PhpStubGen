<?php
declare(strict_types=1);

namespace Avalonia\Controls\Selection;

/**
 * Stub generated from .NET type Avalonia.Controls.Selection.ISelectionModel
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
interface ISelectionModel extends \System\ComponentModel\INotifyPropertyChanged
{
    /**
     * @property \System\Collections\IEnumerable $Source
     * @property bool $SingleSelect
     * @property int $SelectedIndex
     * @property \System\Object $SelectedItem
     * @property int $AnchorIndex
     * @property int $Count
     * @property \Pchp\Core\ClrEvent $IndexesChanged
     * @property \Pchp\Core\ClrEvent $SelectionChanged
     * @property \Pchp\Core\ClrEvent $LostSelection
     * @property \Pchp\Core\ClrEvent $SourceReset
     */
    /**
     * @return void
     */
    public function BeginBatchUpdate();

    /**
     * @return void
     */
    public function EndBatchUpdate();

    /**
     * @param int $index
     * @return bool
     */
    public function IsSelected($index);

    /**
     * @param int $index
     * @return void
     */
    public function Select($index);

    /**
     * @param int $index
     * @return void
     */
    public function Deselect($index);

    /**
     * @param int $start
     * @param int $end
     * @return void
     */
    public function SelectRange($start, $end);

    /**
     * @param int $start
     * @param int $end
     * @return void
     */
    public function DeselectRange($start, $end);

    /**
     * @return void
     */
    public function SelectAll();

    /**
     * @return void
     */
    public function Clear();

}
