<?php
declare(strict_types=1);

namespace Avalonia\Input;

/**
 * Stub generated from .NET type Avalonia.Input.KeyboardNavigation
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Defines attached properties that control keyboard navigation behaviour for a container.
 */
abstract class KeyboardNavigation
{
    /**
     * Gets the  for an element.
     * @param \Avalonia\Input\IInputElement $element The container.
     * @return int The  for the container.
     */
    public static function GetTabIndex($element) {}

    /**
     * Sets the  for an element.
     * @param \Avalonia\Input\IInputElement $element The element.
     * @param int $value The tab index.
     * @return void
     */
    public static function SetTabIndex($element, $value) {}

    /**
     * Gets the  for a container.
     * @param \Avalonia\Input\InputElement $element The container.
     * @return \Avalonia\Input\KeyboardNavigationMode The  for the container.
     */
    public static function GetTabNavigation($element) {}

    /**
     * Sets the  for a container.
     * @param \Avalonia\Input\InputElement $element The container.
     * @param \Avalonia\Input\KeyboardNavigationMode $value The  for the container.
     * @return void
     */
    public static function SetTabNavigation($element, $value) {}

    /**
     * Gets the  for a container.
     * @param \Avalonia\Input\InputElement $element The container.
     * @return \Avalonia\Input\IInputElement The active element for the container.
     */
    public static function GetTabOnceActiveElement($element) {}

    /**
     * Sets the  for a container.
     * @param \Avalonia\Input\InputElement $element The container.
     * @param \Avalonia\Input\IInputElement $value The active element for the container.
     * @return void
     */
    public static function SetTabOnceActiveElement($element, $value) {}

    /**
     * Sets the  for an element.
     * @param \Avalonia\Input\InputElement $element The container.
     * @param bool $value Value indicating whether the container is a tab stop.
     * @return void
     */
    public static function SetIsTabStop($element, $value) {}

    /**
     * Gets the  for an element.
     * @param \Avalonia\Input\InputElement $element The container.
     * @return bool Whether the container is a tab stop.
     */
    public static function GetIsTabStop($element) {}

}
