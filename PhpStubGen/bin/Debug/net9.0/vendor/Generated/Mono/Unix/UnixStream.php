<?php
declare(strict_types=1);

namespace Mono\Unix;

/**
 * Stub generated from .NET type Mono.Unix.UnixStream
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class UnixStream extends \System\IO\Stream
{
    /**
     * @var int
     */
    public $Handle;

    /**
     * @var bool
     */
    public $CanRead;

    /**
     * @var bool
     */
    public $CanSeek;

    /**
     * @var bool
     */
    public $CanWrite;

    /**
     * @var int
     */
    public $Length;

    /**
     * @var int
     */
    public $Position;

    /**
     * @var \Mono\Unix\Native\FilePermissions
     */
    public $Protection;

    /**
     * @var \Mono\Unix\FileTypes
     */
    public $FileType;

    /**
     * @var \Mono\Unix\FileAccessPermissions
     */
    public $FileAccessPermissions;

    /**
     * @var \Mono\Unix\FileSpecialAttributes
     */
    public $FileSpecialAttributes;

    /**
     * @var \Mono\Unix\UnixUserInfo
     */
    public $OwnerUser;

    /**
     * @var int
     */
    public $OwnerUserId;

    /**
     * @var \Mono\Unix\UnixGroupInfo
     */
    public $OwnerGroup;

    /**
     * @var int
     */
    public $OwnerGroupId;

    /**
     * @method void AdviseFileAccessPattern(\Mono\Unix\FileAccessPattern $pattern, int $offset, int $len)
     * @method void SendTo(\Mono\Unix\UnixStream $output, int $count)
     * @method void SendTo(int $out_fd, int $count)
     * @method void SetOwner(int $user, int $group)
     * @method void SetOwner(string $user, string $group)
     */
    /**
     * @param \Mono\Unix\FileAccessPattern $pattern
     * @return void
     */
    public function AdviseFileAccessPattern($pattern) {}

    /**
     * @return void
     */
    public function Flush() {}

    /**
     * @param array $buffer
     * @param int $offset
     * @param int $count
     * @return int
     */
    public function Read($buffer, $offset, $count) {}

    /**
     * @param array $buffer
     * @param int $offset
     * @param int $count
     * @param int $fileOffset
     * @return int
     */
    public function ReadAtOffset($buffer, $offset, $count, $fileOffset) {}

    /**
     * @param int $offset
     * @param \System\IO\SeekOrigin $origin
     * @return int
     */
    public function Seek($offset, $origin) {}

    /**
     * @param int $value
     * @return void
     */
    public function SetLength($value) {}

    /**
     * @param array $buffer
     * @param int $offset
     * @param int $count
     * @return void
     */
    public function Write($buffer, $offset, $count) {}

    /**
     * @param array $buffer
     * @param int $offset
     * @param int $count
     * @param int $fileOffset
     * @return void
     */
    public function WriteAtOffset($buffer, $offset, $count, $fileOffset) {}

    /**
     * @param \Mono\Unix\UnixStream $output
     * @return void
     */
    public function SendTo($output) {}

    /**
     * @param string $user
     * @return void
     */
    public function SetOwner($user) {}

    /**
     * @param \Mono\Unix\Native\PathconfName $name
     * @return int
     */
    public function GetConfigurationValue($name) {}

    /**
     * @return void
     */
    public function Close() {}

}
