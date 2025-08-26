<?php
declare(strict_types=1);

namespace Pchp\Library;

/**
 * Stub generated from .NET type Pchp.Library.PhpIni
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class PhpIni
{
    /**
     * Parse a configuration string.
     * @param \Pchp\Core\Context $ctx Runtime context.
     * @param string $ini The contents of the ini file being parsed.
     * @param bool $processSections By setting the process_sections  parameter to TRUE, you get a multidimensional array, with the section names and settings included. The default for process_sections  is FALSE
     * @param \Pchp\Library\ScannerMode $scanner_mode Can either be INI_SCANNER_NORMAL (default) or INI_SCANNER_RAW. If INI_SCANNER_RAW is supplied, then option values will not be parsed.
     * @return \Pchp\Core\PhpArray The settings are returned as an associative array on success, and FALSE on failure.
     */
    public static function parse_ini_string($ctx, $ini, $processSections = null, $scanner_mode = null) {}

    /**
     * Parses an INI-style configuration file.
     * @param \Pchp\Core\Context $ctx Runtime context.
     * @param string $fileName A file designation (may be a local file path, an URL, or whatever is accepted by fopen).
     * @param bool $processSections If true, the returned array contains nested arrays corresponding to individual INI sections. If false, section names are completely disregarded and the returned array contains directly key-value pairs from all sections.
     * @param \Pchp\Library\ScannerMode $scanner_mode Can either be INI_SCANNER_NORMAL (default) = 0 or INI_SCANNER_RAW = 1. If INI_SCANNER_RAW is supplied, then option values will not be parsed.
     * @return \Pchp\Core\PhpArray An array of key-value pairs ( is false) or an array of arrays of key-value pairs ( is true).
     */
    public static function parse_ini_file($ctx, $fileName, $processSections = null, $scanner_mode = null) {}

}
