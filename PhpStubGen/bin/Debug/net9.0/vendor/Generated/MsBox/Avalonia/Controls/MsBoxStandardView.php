<?php
declare(strict_types=1);

namespace MsBox\Avalonia\Controls;

/**
 * Stub generated from .NET type MsBox.Avalonia.Controls.MsBoxStandardView
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class MsBoxStandardView extends \Avalonia\Controls\UserControl implements \MsBox\Avalonia\Base\ISetCloseAction
{
    /**
     * @param \MsBox\Avalonia\Enums\ButtonResult $bdName
     * @return void
     */
    public function SetButtonResult($bdName) {}

    /**
     * @return \MsBox\Avalonia\Enums\ButtonResult
     */
    public function GetButtonResult() {}

    /**
     * @return \System\Threading\Tasks\Task
     */
    public function Copy() {}

    /**
     * @return void
     */
    public function Close() {}

    /**
     * @param \System\Object $sender
     * @param \System\EventArgs $eventArgs
     * @return void
     */
    public function CloseWindow($sender, $eventArgs) {}

    /**
     * @param \System\Action $closeAction
     * @return void
     */
    public function SetCloseAction($closeAction) {}

    /**
     * @param bool $loadXaml
     * @return void
     */
    public function InitializeComponent($loadXaml = null) {}

}
