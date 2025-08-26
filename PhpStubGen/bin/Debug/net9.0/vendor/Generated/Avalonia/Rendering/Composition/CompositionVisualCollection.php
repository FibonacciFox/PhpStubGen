<?php
declare(strict_types=1);

namespace Avalonia\Rendering\Composition;

/**
 * Stub generated from .NET type Avalonia.Rendering.Composition.CompositionVisualCollection
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * A collection of CompositionVisual objects
 */
class CompositionVisualCollection extends \Avalonia\Rendering\Composition\CompositionObject
{
    /**
     * @var int
     */
    public $Count;

    /**
     * @var bool
     */
    public $IsReadOnly;

    /**
     * @param \Avalonia\Rendering\Composition\CompositionVisual $newChild
     * @param \Avalonia\Rendering\Composition\CompositionVisual $sibling
     * @return void
     */
    public function InsertAbove($newChild, $sibling) {}

    /**
     * @param \Avalonia\Rendering\Composition\CompositionVisual $newChild
     * @param \Avalonia\Rendering\Composition\CompositionVisual $sibling
     * @return void
     */
    public function InsertBelow($newChild, $sibling) {}

    /**
     * @param \Avalonia\Rendering\Composition\CompositionVisual $newChild
     * @return void
     */
    public function InsertAtTop($newChild) {}

    /**
     * @param \Avalonia\Rendering\Composition\CompositionVisual $newChild
     * @return void
     */
    public function InsertAtBottom($newChild) {}

    /**
     * @return void
     */
    public function RemoveAll() {}

    /**
     * @param \Avalonia\Rendering\Composition\CompositionVisual $item
     * @return void
     */
    public function Add($item) {}

    /**
     * @return void
     */
    public function Clear() {}

    /**
     * @param \Avalonia\Rendering\Composition\CompositionVisual $item
     * @return bool
     */
    public function Contains($item) {}

    /**
     * @param array $array
     * @param int $arrayIndex
     * @return void
     */
    public function CopyTo($array, $arrayIndex) {}

    /**
     * @param \Avalonia\Rendering\Composition\CompositionVisual $item
     * @return bool
     */
    public function Remove($item) {}

    /**
     * @param \Avalonia\Rendering\Composition\CompositionVisual $item
     * @return int
     */
    public function IndexOf($item) {}

    /**
     * @param int $index
     * @param \Avalonia\Rendering\Composition\CompositionVisual $item
     * @return void
     */
    public function Insert($index, $item) {}

    /**
     * @param int $index
     * @return void
     */
    public function RemoveAt($index) {}

}
