<?php
declare(strict_types=1);

namespace Devsense\PHP\Syntax;

/**
 * Stub generated from .NET type Devsense.PHP.Syntax.SourceUnit
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents single source document.
 */
abstract class SourceUnit implements \Devsense\PHP\Text\ILineBreaks, \Devsense\PHP\Syntax\IPropertyCollection
{
    /**
     * @var string
     * Source file containing the unit. For evals, it can be even a non-php source file. Used for emitting debug information and error reporting.
     */
    public $FilePath;

    /**
     * @var \Devsense\PHP\Syntax\Ast\GlobalCode
     * Parsed syntax tree.
     */
    public $Ast;

    /**
     * @var \Devsense\PHP\Text\ILineBreaks
     * Gets line breaks for this source unit.
     */
    public $LineBreaks;

    /**
     * @var \Devsense\PHP\Syntax\IPropertyCollection
     * Properties associated with this source unit.
     */
    public $PropertyCollection;

    /**
     * @var \Devsense\PHP\Syntax\NamingContext
     * Naming context defining aliases.
     */
    public $Naming;

    /**
     * @var \System\Text\Encoding
     * Encoding of the file or the containing file.
     */
    public $Encoding;

    /**
     * @var bool
     * Gets value indicating whether we are in pure mode.
     */
    public $IsPure;

    /**
     * @var bool
     * Gets value indicating whether we are processing transient unit.
     */
    public $IsTransient;

    /**
     * @return void
     */
    public function Close() {}

    /**
     * @param \System\Object $key
     * @param \System\Object $value
     * @return void
     */
    public function SetProperty($key, $value) {}

    /**
     * @param \System\Object $key
     * @return bool
     */
    public function RemoveProperty($key) {}

    /**
     * @return int
     */
    public function get_Count() {}

    /**
     * @return int
     */
    public function get_TextLength() {}

    /**
     * Gets position of -th line end, including its break characters.
     * @param int $index Index of te line.
     * @return int Position of the line end.
     */
    public function EndOfLineBreak($index) {}

    /**
     * Gets property from the collection.
     * @param \System\Object $key Key to the property, cannot be null.
     * @return \System\Object Property value or null if property does not exist.
     */
    public function GetProperty($key) {}

    /**
     * Clear the collection of properties.
     * @return void
     */
    public function ClearProperties() {}

    /**
     * @param \System\Object $key
     * @return \System\Object
     */
    public function get_Item($key) {}

    /**
     * @param \System\Object $key
     * @param \System\Object $value
     * @return void
     */
    public function set_Item($key, $value) {}

}
