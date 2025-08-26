<?php
declare(strict_types=1);

namespace SixLabors\ImageSharp;

/**
 * Stub generated from .NET type SixLabors.ImageSharp.ImageFrameCollection
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Encapsulates a pixel-agnostic collection of  instances that make up an .
 */
abstract class ImageFrameCollection
{
    /**
     * @var int
     * Gets the number of frames.
     */
    public $Count;

    /**
     * @var \SixLabors\ImageSharp\ImageFrame
     * Gets the root frame.
     */
    public $RootFrame;

    /**
     * @method \SixLabors\ImageSharp\ImageFrame CreateFrame(\SixLabors\ImageSharp\Color $backgroundColor)
     */
    /**
     * Determines the index of a specific  in the .
     * @param \SixLabors\ImageSharp\ImageFrame $frame The  to locate in the .
     * @return int The index of item if found in the list; otherwise, -1.
     */
    public function IndexOf($frame) {}

    /**
     * Clones and inserts the  into the  at the specified .
     * @param int $index The zero-based index to insert the frame at.
     * @param \SixLabors\ImageSharp\ImageFrame $source The  to clone and insert into the .
     * @return \SixLabors\ImageSharp\ImageFrame The cloned .
     */
    public function InsertFrame($index, $source) {}

    /**
     * Clones the  frame and appends the clone to the end of the collection.
     * @param \SixLabors\ImageSharp\ImageFrame $source The raw pixel data to generate the  from.
     * @return \SixLabors\ImageSharp\ImageFrame The cloned .
     */
    public function AddFrame($source) {}

    /**
     * Removes the frame at the specified index and frees all freeable resources associated with it.
     * @param int $index The zero-based index of the frame to remove.
     * @return void
     */
    public function RemoveFrame($index) {}

    /**
     * Determines whether the  contains the .
     * @param \SixLabors\ImageSharp\ImageFrame $frame The frame.
     * @return bool true if the  contains the specified frame; otherwise, false.
     */
    public function Contains($frame) {}

    /**
     * Moves an  from  to .
     * @param int $sourceIndex The zero-based index of the frame to move.
     * @param int $destinationIndex The index to move the frame to.
     * @return void
     */
    public function MoveFrame($sourceIndex, $destinationIndex) {}

    /**
     * Removes the frame at the specified index and creates a new image with only the removed frame with the same metadata as the original image.
     * @param int $index The zero-based index of the frame to export.
     * @return \SixLabors\ImageSharp\Image The new  with the specified frame.
     */
    public function ExportFrame($index) {}

    /**
     * Creates an  with only the frame at the specified index with the same metadata as the original image.
     * @param int $index The zero-based index of the frame to clone.
     * @return \SixLabors\ImageSharp\Image The new  with the specified frame.
     */
    public function CloneFrame($index) {}

    /**
     * Creates a new  and appends it to the end of the collection.
     * @return \SixLabors\ImageSharp\ImageFrame The new .
     */
    public function CreateFrame() {}

}
