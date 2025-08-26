<?php
declare(strict_types=1);

namespace Avalonia\Input\TextInput;

/**
 * Stub generated from .NET type Avalonia.Input.TextInput.ITextInputMethodImpl
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
interface ITextInputMethodImpl
{
    /**
     * @param \Avalonia\Input\TextInput\TextInputMethodClient $client
     * @return void
     */
    public function SetClient($client);

    /**
     * @param \Avalonia\Rect $rect
     * @return void
     */
    public function SetCursorRect($rect);

    /**
     * @param \Avalonia\Input\TextInput\TextInputOptions $options
     * @return void
     */
    public function SetOptions($options);

    /**
     * @return void
     */
    public function Reset();

}
