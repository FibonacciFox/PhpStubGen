<?php
declare(strict_types=1);

namespace System\IO;

/**
 * Stub generated from .NET type System.IO.TextWriter
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class TextWriter extends \System\MarshalByRefObject implements \System\IDisposable, \System\IAsyncDisposable
{
    /**
     * @var \System\IFormatProvider
     */
    public $FormatProvider;

    /**
     * @var \System\Text\Encoding
     */
    public $Encoding;

    /**
     * @var string
     */
    public $NewLine;

    /**
     * @method void Write(array $buffer)
     * @method void Write(array $buffer, int $index, int $count)
     * @method void Write(bool $value)
     * @method void Write(int $value)
     * @method void Write(int $value)
     * @method void Write(int $value)
     * @method void Write(int $value)
     * @method void Write(float $value)
     * @method void Write(float $value)
     * @method void Write(float $value)
     * @method void Write(string $value)
     * @method void Write(\System\Object $value)
     * @method void Write(\System\Text\StringBuilder $value)
     * @method void Write(string $format, \System\Object $arg0)
     * @method void Write(string $format, \System\Object $arg0, \System\Object $arg1)
     * @method void Write(string $format, \System\Object $arg0, \System\Object $arg1, \System\Object $arg2)
     * @method void Write(string $format, array $arg)
     * @method void WriteLine(\System\Char $value)
     * @method void WriteLine(array $buffer)
     * @method void WriteLine(array $buffer, int $index, int $count)
     * @method void WriteLine(bool $value)
     * @method void WriteLine(int $value)
     * @method void WriteLine(int $value)
     * @method void WriteLine(int $value)
     * @method void WriteLine(int $value)
     * @method void WriteLine(float $value)
     * @method void WriteLine(float $value)
     * @method void WriteLine(float $value)
     * @method void WriteLine(string $value)
     * @method void WriteLine(\System\Text\StringBuilder $value)
     * @method void WriteLine(\System\Object $value)
     * @method void WriteLine(string $format, \System\Object $arg0)
     * @method void WriteLine(string $format, \System\Object $arg0, \System\Object $arg1)
     * @method void WriteLine(string $format, \System\Object $arg0, \System\Object $arg1, \System\Object $arg2)
     * @method void WriteLine(string $format, array $arg)
     * @method \System\Threading\Tasks\Task WriteAsync(string $value)
     * @method \System\Threading\Tasks\Task WriteAsync(\System\Text\StringBuilder $value, \System\Threading\CancellationToken $cancellationToken)
     * @method \System\Threading\Tasks\Task WriteAsync(array $buffer)
     * @method \System\Threading\Tasks\Task WriteAsync(array $buffer, int $index, int $count)
     * @method \System\Threading\Tasks\Task WriteLineAsync(\System\Char $value)
     * @method \System\Threading\Tasks\Task WriteLineAsync(string $value)
     * @method \System\Threading\Tasks\Task WriteLineAsync(\System\Text\StringBuilder $value, \System\Threading\CancellationToken $cancellationToken)
     * @method \System\Threading\Tasks\Task WriteLineAsync(array $buffer)
     * @method \System\Threading\Tasks\Task WriteLineAsync(array $buffer, int $index, int $count)
     * @method \System\Threading\Tasks\Task FlushAsync(\System\Threading\CancellationToken $cancellationToken)
     */
    /**
     * @return void
     */
    public function Close() {}

    /**
     * @return void
     */
    public function Dispose() {}

    /**
     * @return \System\Threading\Tasks\ValueTask
     */
    public function DisposeAsync() {}

    /**
     * @return void
     */
    public function Flush() {}

    /**
     * @param \System\Char $value
     * @return void
     */
    public function Write($value) {}

    /**
     * @return void
     */
    public function WriteLine() {}

    /**
     * @param \System\Char $value
     * @return \System\Threading\Tasks\Task
     */
    public function WriteAsync($value) {}

    /**
     * @return \System\Threading\Tasks\Task
     */
    public function WriteLineAsync() {}

    /**
     * @return \System\Threading\Tasks\Task
     */
    public function FlushAsync() {}

    /**
     * @param \System\IO\TextWriter $writer
     * @return \System\IO\TextWriter
     */
    public static function Synchronized($writer) {}

    /**
     * @param array $writers
     * @return \System\IO\TextWriter
     */
    public static function CreateBroadcasting($writers) {}

}
