<?php
declare(strict_types=1);

namespace Avalonia\Utilities;

/**
 * Stub generated from .NET type Avalonia.Utilities.CharacterReader
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class CharacterReader extends \System\ValueType
{
    /**
     * @var bool
     */
    public $End;

    /**
     * @var \System\Char
     */
    public $Peek;

    /**
     * @var int
     */
    public $Position;

    /**
     * @return \System\Char
     */
    public function Take() {}

    /**
     * @return void
     */
    public function SkipWhitespace() {}

    /**
     * @param \System\Char $c
     * @return bool
     */
    public function TakeIf($c) {}

    /**
     * @param int $count
     * @return void
     */
    public function Skip($count) {}

}
