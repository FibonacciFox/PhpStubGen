<?php
declare(strict_types=1);

namespace SkiaSharp;

/**
 * Stub generated from .NET type SkiaSharp.SKPictureRecorder
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * The picture recorder is used to record drawing operations made to a  and stored in a .
 */
class SKPictureRecorder extends \SkiaSharp\SKObject implements \SkiaSharp\ISKSkipObjectRegistration
{
    /**
     * @var \SkiaSharp\SKCanvas
     * Gets the current recording canvas.
     */
    public $RecordingCanvas;

    /**
     * Start the recording process and return the recording canvas.
     * @param \SkiaSharp\SKRect $cullRect The culling rectangle for the new picture.
     * @return \SkiaSharp\SKCanvas Returns the current recording canvas. The same can be retrieved using .
     */
    public function BeginRecording($cullRect) {}

    /**
     * Signal that the caller is done recording.
     * @return \SkiaSharp\SKPicture Returns the  containing the recorded content.
     */
    public function EndRecording() {}

    /**
     * Signal that the caller is done recording.
     * @return \SkiaSharp\SKDrawable Returns the  containing the recorded content.
     */
    public function EndRecordingAsDrawable() {}

}
