<?php
declare(strict_types=1);

namespace Pchp\Library\Spl;

/**
 * Stub generated from .NET type Pchp.Library.Spl.SplFileInfo
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class SplFileInfo
{
    /**
     * @param \Pchp\Core\Context $ctx
     * @param string $file_name
     * @return void
     */
    public function __construct($ctx, $file_name) {}

    /**
     * @param string $suffix
     * @return string
     */
    public function getBasename($suffix = null) {}

    /**
     * @return int
     */
    public function getATime() {}

    /**
     * @return int
     */
    public function getCTime() {}

    /**
     * @return int
     */
    public function getMTime() {}

    /**
     * @return string
     */
    public function getExtension() {}

    /**
     * @param \Pchp\Core\Context $ctx
     * @param string $class_name
     * @return \Pchp\Library\Spl\SplFileInfo
     */
    public function getFileInfo($ctx, $class_name = null) {}

    /**
     * @return string
     */
    public function getFilename() {}

    /**
     * @return int
     */
    public function getGroup() {}

    /**
     * @return int
     */
    public function getInode() {}

    /**
     * @return string
     */
    public function getLinkTarget() {}

    /**
     * @return int
     */
    public function getOwner() {}

    /**
     * @return string
     */
    public function getPath() {}

    /**
     * @param \Pchp\Core\Context $ctx
     * @param string $class_name
     * @return \Pchp\Library\Spl\SplFileInfo
     */
    public function getPathInfo($ctx, $class_name = null) {}

    /**
     * Gets the path to the file
     * @return string
     */
    public function getPathname() {}

    /**
     * @return int
     */
    public function getPerms() {}

    /**
     * This method expands all symbolic links, resolves relative references and returns the real path to the file.
     * @return string
     */
    public function getRealPath() {}

    /**
     * @return int
     */
    public function getSize() {}

    /**
     * Returns the type of the file referenced.
     * @return string A string representing the type of the entry. May be one of file, link, or dir.
     */
    public function getType() {}

    /**
     * @return bool
     */
    public function isDir() {}

    /**
     * @return bool
     */
    public function isExecutable() {}

    /**
     * @return bool
     */
    public function isFile() {}

    /**
     * @return bool
     */
    public function isLink() {}

    /**
     * @return bool
     */
    public function isReadable() {}

    /**
     * @return bool
     */
    public function isWritable() {}

    /**
     * @param \Pchp\Core\Context $ctx
     * @param string $open_mode
     * @param bool $use_include_path
     * @param \Pchp\Core\PhpResource $context
     * @return \Pchp\Library\Spl\SplFileObject
     */
    public function openFile($ctx, $open_mode = null, $use_include_path = null, $context = null) {}

    /**
     * @param string $class_name
     * @return void
     */
    public function setFileClass($class_name = null) {}

    /**
     * @param string $class_name
     * @return void
     */
    public function setInfoClass($class_name = null) {}

    /**
     * @return string
     */
    public function __toString() {}

    /**
     * @return string
     */
    public function ToString() {}

}
