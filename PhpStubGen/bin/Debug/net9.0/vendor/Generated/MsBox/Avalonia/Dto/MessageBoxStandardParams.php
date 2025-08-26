<?php
declare(strict_types=1);

namespace MsBox\Avalonia\Dto;

/**
 * Stub generated from .NET type MsBox.Avalonia.Dto.MessageBoxStandardParams
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class MessageBoxStandardParams extends \MsBox\Avalonia\Dto\AbstractMessageBoxParams
{
    /**
     * @var \MsBox\Avalonia\Enums\Icon
     */
    public $Icon;

    /**
     * @var \MsBox\Avalonia\Enums\ButtonEnum
     */
    public $ButtonDefinitions;

    /**
     * @var \MsBox\Avalonia\Enums\ClickEnum
     */
    public $EnterDefaultButton;

    /**
     * @var \MsBox\Avalonia\Enums\ClickEnum
     */
    public $EscDefaultButton;

}
