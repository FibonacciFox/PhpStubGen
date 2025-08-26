<?php
declare(strict_types=1);

namespace Avalonia\OpenGL;

/**
 * Stub generated from .NET type Avalonia.OpenGL.GlInterface
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * GlInterface only includes essential members and members necessary for Avalonia itself. It is not a general-purpose interface for OpenGL API.
 */
class GlInterface extends \Avalonia\OpenGL\GlBasicInfoInterface
{
    /**
     * @var string
     */
    public $Version;

    /**
     * @var string
     */
    public $Vendor;

    /**
     * @var string
     */
    public $Renderer;

    /**
     * @var \Avalonia\OpenGL\GlInterface\GlContextInfo
     */
    public $ContextInfo;

    /**
     * @var bool
     */
    public $IsBlitFramebufferAvailable;

    /**
     * @var bool
     */
    public $IsDeleteVertexArraysAvailable;

    /**
     * @var bool
     */
    public $IsBindVertexArrayAvailable;

    /**
     * @var bool
     */
    public $IsGenVertexArraysAvailable;

    /**
     * Returns an OpenGL function by name.
     * @param string $proc Function name.
     * @return \System\IntPtr Handle of function, which can be casted to unmanaged function pointer.
     */
    public function GetProcAddress($proc) {}

    /**
     * @param int $s
     * @return void
     */
    public function ClearStencil($s) {}

    /**
     * @param float $r
     * @param float $g
     * @param float $b
     * @param float $a
     * @return void
     */
    public function ClearColor($r, $g, $b, $a) {}

    /**
     * @param float $value
     * @return void
     */
    public function ClearDepth($value) {}

    /**
     * @param int $value
     * @return void
     */
    public function DepthFunc($value) {}

    /**
     * @param int $value
     * @return void
     */
    public function DepthMask($value) {}

    /**
     * @param int $bits
     * @return void
     */
    public function Clear($bits) {}

    /**
     * @param int $x
     * @param int $y
     * @param int $width
     * @param int $height
     * @return void
     */
    public function Viewport($x, $y, $width, $height) {}

    /**
     * @return void
     */
    public function Flush() {}

    /**
     * @return void
     */
    public function Finish() {}

    /**
     * @return int
     */
    public function GenFramebuffer() {}

    /**
     * @param int $fb
     * @return void
     */
    public function DeleteFramebuffer($fb) {}

    /**
     * @param int $target
     * @param int $fb
     * @return void
     */
    public function BindFramebuffer($target, $fb) {}

    /**
     * @param int $target
     * @return int
     */
    public function CheckFramebufferStatus($target) {}

    /**
     * @param int $srcX0
     * @param int $srcY0
     * @param int $srcX1
     * @param int $srcY1
     * @param int $dstX0
     * @param int $dstY0
     * @param int $dstX1
     * @param int $dstY1
     * @param int $mask
     * @param int $filter
     * @return void
     */
    public function BlitFramebuffer($srcX0, $srcY0, $srcX1, $srcY1, $dstX0, $dstY0, $dstX1, $dstY1, $mask, $filter) {}

    /**
     * @return int
     */
    public function GenRenderbuffer() {}

    /**
     * @param int $renderbuffer
     * @return void
     */
    public function DeleteRenderbuffer($renderbuffer) {}

    /**
     * @param int $target
     * @param int $fb
     * @return void
     */
    public function BindRenderbuffer($target, $fb) {}

    /**
     * @param int $target
     * @param int $internalFormat
     * @param int $width
     * @param int $height
     * @return void
     */
    public function RenderbufferStorage($target, $internalFormat, $width, $height) {}

    /**
     * @param int $target
     * @param int $attachment
     * @param int $renderbufferTarget
     * @param int $renderbuffer
     * @return void
     */
    public function FramebufferRenderbuffer($target, $attachment, $renderbufferTarget, $renderbuffer) {}

    /**
     * @return int
     */
    public function GenTexture() {}

    /**
     * @param int $target
     * @param int $fb
     * @return void
     */
    public function BindTexture($target, $fb) {}

    /**
     * @param int $texture
     * @return void
     */
    public function ActiveTexture($texture) {}

    /**
     * @param int $texture
     * @return void
     */
    public function DeleteTexture($texture) {}

    /**
     * @param int $target
     * @param int $level
     * @param int $internalFormat
     * @param int $width
     * @param int $height
     * @param int $border
     * @param int $format
     * @param int $type
     * @param \System\IntPtr $data
     * @return void
     */
    public function TexImage2D($target, $level, $internalFormat, $width, $height, $border, $format, $type, $data) {}

    /**
     * @param int $target
     * @param int $level
     * @param int $xoffset
     * @param int $yoffset
     * @param int $x
     * @param int $y
     * @param int $width
     * @param int $height
     * @return void
     */
    public function CopyTexSubImage2D($target, $level, $xoffset, $yoffset, $x, $y, $width, $height) {}

    /**
     * @param int $target
     * @param int $name
     * @param int $value
     * @return void
     */
    public function TexParameteri($target, $name, $value) {}

    /**
     * @param int $target
     * @param int $attachment
     * @param int $texTarget
     * @param int $texture
     * @param int $level
     * @return void
     */
    public function FramebufferTexture2D($target, $attachment, $texTarget, $texture, $level) {}

    /**
     * @param int $shaderType
     * @return int
     */
    public function CreateShader($shaderType) {}

    /**
     * @param int $shader
     * @param int $count
     * @param \System\IntPtr $strings
     * @param \System\IntPtr $lengths
     * @return void
     */
    public function ShaderSource($shader, $count, $strings, $lengths) {}

    /**
     * @param int $shader
     * @param string $source
     * @return void
     */
    public function ShaderSourceString($shader, $source) {}

    /**
     * @param int $shader
     * @return void
     */
    public function CompileShader($shader) {}

    /**
     * @param int $shader
     * @param string $source
     * @return string
     */
    public function CompileShaderAndGetError($shader, $source) {}

    /**
     * @return int
     */
    public function CreateProgram() {}

    /**
     * @param int $program
     * @param int $shader
     * @return void
     */
    public function AttachShader($program, $shader) {}

    /**
     * @param int $program
     * @return void
     */
    public function LinkProgram($program) {}

    /**
     * @param int $program
     * @return string
     */
    public function LinkProgramAndGetError($program) {}

    /**
     * @param int $program
     * @param int $index
     * @param \System\IntPtr $name
     * @return void
     */
    public function BindAttribLocation($program, $index, $name) {}

    /**
     * @param int $program
     * @param int $index
     * @param string $name
     * @return void
     */
    public function BindAttribLocationString($program, $index, $name) {}

    /**
     * @return int
     */
    public function GenBuffer() {}

    /**
     * @param int $target
     * @param int $buffer
     * @return void
     */
    public function BindBuffer($target, $buffer) {}

    /**
     * @param int $target
     * @param \System\IntPtr $size
     * @param \System\IntPtr $data
     * @param int $usage
     * @return void
     */
    public function BufferData($target, $size, $data, $usage) {}

    /**
     * @param int $program
     * @param \System\IntPtr $name
     * @return int
     */
    public function GetAttribLocation($program, $name) {}

    /**
     * @param int $program
     * @param string $name
     * @return int
     */
    public function GetAttribLocationString($program, $name) {}

    /**
     * @param int $index
     * @param int $size
     * @param int $type
     * @param int $normalized
     * @param int $stride
     * @param \System\IntPtr $pointer
     * @return void
     */
    public function VertexAttribPointer($index, $size, $type, $normalized, $stride, $pointer) {}

    /**
     * @param int $index
     * @return void
     */
    public function EnableVertexAttribArray($index) {}

    /**
     * @param int $program
     * @return void
     */
    public function UseProgram($program) {}

    /**
     * @param int $mode
     * @param int $first
     * @param \System\IntPtr $count
     * @return void
     */
    public function DrawArrays($mode, $first, $count) {}

    /**
     * @param int $mode
     * @param int $count
     * @param int $type
     * @param \System\IntPtr $indices
     * @return void
     */
    public function DrawElements($mode, $count, $type, $indices) {}

    /**
     * @param int $program
     * @param \System\IntPtr $name
     * @return int
     */
    public function GetUniformLocation($program, $name) {}

    /**
     * @param int $program
     * @param string $name
     * @return int
     */
    public function GetUniformLocationString($program, $name) {}

    /**
     * @param int $location
     * @param float $falue
     * @return void
     */
    public function Uniform1f($location, $falue) {}

    /**
     * @param int $what
     * @return void
     */
    public function Enable($what) {}

    /**
     * @param int $what
     * @return void
     */
    public function Disable($what) {}

    /**
     * @param int $buffer
     * @return void
     */
    public function DeleteBuffer($buffer) {}

    /**
     * @param int $program
     * @return void
     */
    public function DeleteProgram($program) {}

    /**
     * @param int $shader
     * @return void
     */
    public function DeleteShader($shader) {}

    /**
     * @param int $array
     * @return void
     */
    public function DeleteVertexArray($array) {}

    /**
     * @param int $array
     * @return void
     */
    public function BindVertexArray($array) {}

    /**
     * @return int
     */
    public function GenVertexArray() {}

}
