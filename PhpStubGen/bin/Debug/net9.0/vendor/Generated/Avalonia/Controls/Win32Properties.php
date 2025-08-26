<?php
declare(strict_types=1);

namespace Avalonia\Controls;

/**
 * Stub generated from .NET type Avalonia.Controls.Win32Properties
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Set of Win32 specific properties and events that allow deeper customization of the application per platform.
 */
abstract class Win32Properties
{
    /**
     * Adds a callback to set the window's style.
     * @param \Avalonia\Controls\TopLevel $topLevel The window implementation
     * @param \Avalonia\Controls\Win32Properties\CustomWindowStylesCallback $callback The callback
     * @return void
     */
    public static function AddWindowStylesCallback($topLevel, $callback) {}

    /**
     * Removes a callback to set the window's style.
     * @param \Avalonia\Controls\TopLevel $topLevel The window implementation
     * @param \Avalonia\Controls\Win32Properties\CustomWindowStylesCallback $callback The callback
     * @return void
     */
    public static function RemoveWindowStylesCallback($topLevel, $callback) {}

    /**
     * Adds a custom callback for the window's WndProc
     * @param \Avalonia\Controls\TopLevel $topLevel The window
     * @param \Avalonia\Controls\Win32Properties\CustomWndProcHookCallback $callback The callback
     * @return void
     */
    public static function AddWndProcHookCallback($topLevel, $callback) {}

    /**
     * Removes a custom callback for the window's WndProc
     * @param \Avalonia\Controls\TopLevel $topLevel The window
     * @param \Avalonia\Controls\Win32Properties\CustomWndProcHookCallback $callback The callback
     * @return void
     */
    public static function RemoveWndProcHookCallback($topLevel, $callback) {}

    /**
     * @param \Avalonia\Visual $obj
     * @param \Avalonia\Controls\Win32Properties\Win32HitTestValue $value
     * @return void
     */
    public static function SetNonClientHitTestResult($obj, $value) {}

    /**
     * @param \Avalonia\Visual $obj
     * @return \Avalonia\Controls\Win32Properties\Win32HitTestValue
     */
    public static function GetNonClientHitTestResult($obj) {}

}
