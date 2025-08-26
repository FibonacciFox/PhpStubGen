<?php
declare(strict_types=1);

namespace Pchp\Library\Reflection;

/**
 * Stub generated from .NET type Pchp.Library.Reflection.ReflectionExtension
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Information about an extension.
 */
class ReflectionExtension implements \Pchp\Library\Reflection\Reflector
{
    /**
     * @var string
     * Name of the extension.
     */
    public $name;

    /**
     * Constructs a ReflectionExtension.
     * @param string $name
     * @return void
     */
    public function __construct($name) {}

    /**
     * Export.
     * @param \Pchp\Core\Context $ctx
     * @param string $name
     * @param bool $return
     * @return string
     */
    public static function export($ctx, $name, $return = null) {}

    /**
     * Gets classes.
     * @return \Pchp\Core\PhpArray
     */
    public function getClasses() {}

    /**
     * Gets class names.
     * @return \Pchp\Core\PhpArray
     */
    public function getClassNames() {}

    /**
     * Gets constants.
     * @param \Pchp\Core\Context $ctx
     * @return \Pchp\Core\PhpArray
     */
    public function getConstants($ctx) {}

    /**
     * Gets dependencies.
     * @return \Pchp\Core\PhpArray
     */
    public function getDependencies() {}

    /**
     * Gets function names.
     * @return \Pchp\Core\PhpArray
     */
    public function getFunctions() {}

    /**
     * @return \Pchp\Core\PhpArray
     */
    public function getINIEntries() {}

    /**
     * Gets extension name.
     * @return string
     */
    public function getName() {}

    /**
     * Gets extension version.
     * @return string
     */
    public function getVersion() {}

    /**
     * Print extension info.
     * @param \Pchp\Core\Context $ctx
     * @return void
     */
    public function info($ctx) {}

    /**
     * Returns whether this extension is persistent.
     * @return bool
     */
    public function isPersistent() {}

    /**
     * Returns whether this extension is temporary.
     * @return bool
     */
    public function isTemporary() {}

    /**
     * Exports the extension and returns it.
     * @return string
     */
    public function __toString() {}

}
