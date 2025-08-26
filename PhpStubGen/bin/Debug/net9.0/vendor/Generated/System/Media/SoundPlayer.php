<?php
declare(strict_types=1);

namespace System\Media;

/**
 * Stub generated from .NET type System.Media.SoundPlayer
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Controls playback of a sound from a .wav file.
 */
class SoundPlayer extends \System\ComponentModel\Component implements \System\Runtime\Serialization\ISerializable
{
    /**
     * @var bool
     * Gets a value indicating whether loading of a .wav file has successfully completed.
     */
    public $IsLoadCompleted;

    /**
     * @var int
     * Gets or sets the time, in milliseconds, in which the .wav file must load.
     */
    public $LoadTimeout;

    /**
     * @var string
     * Gets or sets the file path or URL of the .wav file to load.
     */
    public $SoundLocation;

    /**
     * @var \System\IO\Stream
     * Gets or sets the  from which to load the .wav file.
     */
    public $Stream;

    /**
     * @var \System\Object
     * Gets or sets the  that contains data about the .
     */
    public $Tag;

    /**
     * @var \Pchp\Core\ClrEvent
     * Occurs when a .wav file has been successfully or unsuccessfully loaded.
     * Use: $hook = $this->LoadCompleted->add(callable $callback);
     */
    public $LoadCompleted;

    /**
     * @var \Pchp\Core\ClrEvent
     * Occurs when a new audio source path for this  has been set.
     * Use: $hook = $this->SoundLocationChanged->add(callable $callback);
     */
    public $SoundLocationChanged;

    /**
     * @var \Pchp\Core\ClrEvent
     * Occurs when a new  audio source for this  has been set.
     * Use: $hook = $this->StreamChanged->add(callable $callback);
     */
    public $StreamChanged;

    /**
     * Loads a sound synchronously.
     * @return void
     */
    public function Load() {}

    /**
     * Loads a .wav file from a stream or a Web resource using a new thread.
     * @return void
     */
    public function LoadAsync() {}

    /**
     * Plays the .wav file using a new thread, and loads the .wav file first if it has not been loaded.
     * @return void
     */
    public function Play() {}

    /**
     * Plays and loops the .wav file using a new thread, and loads the .wav file first if it has not been loaded.
     * @return void
     */
    public function PlayLooping() {}

    /**
     * Plays the .wav file and loads the .wav file first if it has not been loaded.
     * @return void
     */
    public function PlaySync() {}

    /**
     * Stops playback of the sound if playback is occurring.
     * @return void
     */
    public function Stop() {}

    /**
     * @param \System\Runtime\Serialization\SerializationInfo $info
     * @param \System\Runtime\Serialization\StreamingContext $context
     * @return void
     */
    public function GetObjectData($info, $context) {}

}
