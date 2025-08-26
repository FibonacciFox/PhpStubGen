<?php
declare(strict_types=1);

namespace Pchp\Library;

/**
 * Stub generated from .NET type Pchp.Library.PhpXml
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class PhpXml
{
    /**
     * Creates a new XML parser with XML namespace support and returns a resource handle referencing it to be used by the other XML functions.
     * @param \Pchp\Core\Context $ctx Runtime context.
     * @param string $encoding The optional encoding specifies the character encoding for the input/output in PHP 4. Starting from PHP 5, the input encoding is automatically detected, so that the encoding parameter specifies only the output encoding. In PHP 4, the default output encoding is the same as the input charset. In PHP 5.0.0 and 5.0.1, the default output charset is ISO-8859-1, while in PHP 5.0.2 and upper is UTF-8. The supported encodings are ISO-8859-1, UTF-8 and US-ASCII.
     * @param string $namespaceSeparator With a namespace aware parser tag parameters passed to the various handler functions will consist of namespace and tag name separated by the string specified in seperator.
     * @return \Pchp\Core\PhpResource Returns a resource handle for the new XML parser.
     */
    public static function xml_parser_create_ns($ctx, $encoding = null, $namespaceSeparator = null) {}

    /**
     * Creates a new XML parser and returns a resource handle referencing it to be used by the other XML functions.
     * @param \Pchp\Core\Context $ctx Runtime context.
     * @param string $encoding The optional encoding specifies the character encoding for the input/output in PHP 4. Starting from PHP 5, the input encoding is automatically detected, so that the encoding parameter specifies only the output encoding. In PHP 4, the default output encoding is the same as the input charset. If empty string is passed, the parser attempts to identify which encoding the document is encoded in by looking at the heading 3 or 4 bytes. In PHP 5.0.0 and 5.0.1, the default output charset is ISO-8859-1, while in PHP 5.0.2 and upper is UTF-8. The supported encodings are ISO-8859-1, UTF-8 and US-ASCII.
     * @return \Pchp\Core\PhpResource Returns a resource handle for the new XML parser.
     */
    public static function xml_parser_create($ctx, $encoding = null) {}

    /**
     * Frees the given XML parser.
     * @param \Pchp\Core\PhpResource $parser A reference to the XML parser to free.
     * @return bool This function returns FALSE if parser does not refer to a valid parser, or else it frees the parser and returns TRUE.
     */
    public static function xml_parser_free($parser) {}

    /**
     * Parses an XML document. The handlers for the configured events are called as many times as necessary.
     * @param \Pchp\Core\PhpResource $parser A reference to the XML parser to use.
     * @param string $data Chunk of data to parse. A document may be parsed piece-wise by calling xml_parse() several times with new data, as long as the is_final parameter is set and TRUE when the last data is parsed.
     * @param bool $is_final If set and TRUE, data is the last piece of data sent in this parse.
     * @return int Returns 1 on success or 0 on failure. For unsuccessful parses, error information can be retrieved with xml_get_error_code(), xml_error_string(), xml_get_current_line_number(), xml_get_current_column_number() and xml_get_current_byte_index().
     */
    public static function xml_parse($parser, $data, $is_final = null) {}

    /**
     * This function parses an XML string into 2 parallel array structures, one (index) containing pointers to the location of the appropriate values in the values array. These last two parameters must be passed by reference.
     * @param \Pchp\Core\PhpResource $parser A reference to the XML parser.
     * @param string $data A string containing the XML data.
     * @param \Pchp\Core\PhpAlias $values An array containing the values of the XML data.
     * @param \Pchp\Core\PhpAlias $index An array containing pointers to the location of the appropriate values in the $values.
     * @return int Returns 0 for failure and 1 for success. This is not the same as FALSE and TRUE, be careful with operators such as ===.
     */
    public static function xml_parse_into_struct($parser, $data, $values, $index = null) {}

    /**
     * Sets an option in an XML parser.
     * @param \Pchp\Core\PhpResource $parser A reference to the XML parser to set an option in.
     * @param \Pchp\Library\PhpXml\XmlOption $option One of the following options: XML_OPTION_CASE_FOLDING, XML_OPTION_SKIP_TAGSTART, XML_OPTION_SKIP_WHITE, XML_OPTION_TARGET_ENCODING.
     * @param \Pchp\Core\PhpValue $value The option's new value.
     * @return bool This function returns FALSE if parser does not refer to a valid parser, or if the option could not be set. Else the option is set and TRUE is returned.
     */
    public static function xml_parser_set_option($parser, $option, $value) {}

    /**
     * Gets an option value from an XML parser.
     * @param \Pchp\Core\PhpResource $parser A reference to the XML parser to get an option from.
     * @param int $option Which option to fetch. XML_OPTION_CASE_FOLDING and XML_OPTION_TARGET_ENCODING are available.
     * @return \Pchp\Core\PhpValue This function returns FALSE if parser does not refer to a valid parser or if option isn't valid (generates also a E_WARNING). Else the option's value is returned.
     */
    public static function xml_parser_get_option($parser, $option) {}

    /**
     * Gets the XML parser error string associated with the given code.
     * @param \Pchp\Library\PhpXml\XmlParserError $code An error code from xml_get_error_code().
     * @return string Returns a string with a textual description of the error code, or FALSE if no description was found.
     */
    public static function xml_error_string($code) {}

    /**
     * Gets the XML parser error code.
     * @param \Pchp\Core\PhpResource $parser A reference to the XML parser to get error code from.
     * @return int This function returns FALSE if parser does not refer to a valid parser, or else it returns one of the error codes.
     */
    public static function xml_get_error_code($parser) {}

    /**
     * Gets the current byte index of the given XML parser.
     * @param \Pchp\Core\PhpResource $parser A reference to the XML parser to get byte index from.
     * @return int This function returns FALSE if parser does not refer to a valid parser, or else it returns which byte index the parser is currently at in its data buffer (starting at 0).
     */
    public static function xml_get_current_byte_index($parser) {}

    /**
     * Gets the current column number of the given XML parser.
     * @param \Pchp\Core\PhpResource $parser A reference to the XML parser to get column number from.
     * @return int This function returns FALSE if parser does not refer to a valid parser, or else it returns which column on the current line (as given by xml_get_current_line_number()) the parser is currently at.
     */
    public static function xml_get_current_column_number($parser) {}

    /**
     * Gets the current line number for the given XML parser.
     * @param \Pchp\Core\PhpResource $parser A reference to the XML parser to get line number from.
     * @return int This function returns FALSE if parser does not refer to a valid parser, or else it returns which line the parser is currently at in its data buffer.
     */
    public static function xml_get_current_line_number($parser) {}

    /**
     * This function allows to use parser inside object. All callback functions could be set with xml_set_element_handler() etc and assumed to be methods of object.
     * @param \Pchp\Core\PhpResource $parser A reference to the XML parser to use inside the object.
     * @param \Pchp\Core\PhpValue $objRef The object where to use the XML parser.
     * @return bool Returns TRUE on success or FALSE on failure.
     */
    public static function xml_set_object($parser, $objRef) {}

    /**
     * Sets the default handler function for the XML parser parser.
     * @param \Pchp\Core\PhpResource $parser A reference to the XML parser to set up default handler function.
     * @param \Pchp\Core\PhpValue $default_handler String (or array) containing the name of a function that must exist when xml_parse() is called for parser.
     * @return bool Returns TRUE on success or FALSE on failure.
     */
    public static function xml_set_default_handler($parser, $default_handler) {}

    /**
     * Sets the unparsed entity declaration handler function for the XML parser parser.
     * @param \Pchp\Core\PhpResource $parser A reference to the XML parser to set up unparsed entity declaration handler function.
     * @param \Pchp\Core\PhpValue $hdl String (or array) containing the name of a function that must exist when xml_parse() is called for parser.
     * @return bool Returns TRUE on success or FALSE on failure.
     */
    public static function xml_set_unparsed_entity_decl_handler($parser, $hdl) {}

    /**
     * Sets the element handler functions for the XML parser. start_element_handler and end_element_handler are strings containing the names of functions that must exist when xml_parse() is called for parser.
     * @param \Pchp\Core\PhpResource $parser A reference to the XML parser to set up start and end element handler functions.
     * @param \Pchp\Core\PhpValue $start_element_handler String (or array) containing the name of a function that must exist when xml_parse() is called for parser.
     * @param \Pchp\Core\PhpValue $end_element_handler String (or array) containing the name of a function that must exist when xml_parse() is called for parser.
     * @return bool Returns TRUE on success or FALSE on failure.
     */
    public static function xml_set_element_handler($parser, $start_element_handler, $end_element_handler) {}

    /**
     * Sets the character data handler function for the XML parser parser.
     * @param \Pchp\Core\PhpResource $parser A reference to the XML parser to set up character data handler function.
     * @param \Pchp\Core\PhpValue $character_data_handler String (or array) containing the name of a function that must exist when xml_parse() is called for parser.
     * @return bool Returns TRUE on success or FALSE on failure.
     */
    public static function xml_set_character_data_handler($parser, $character_data_handler) {}

    /**
     * Set a handler to be called when a namespace is declared. Namespace declarations occur inside start tags. But the namespace declaration start handler is called before the start tag handler for each namespace declared in that start tag.
     * @param \Pchp\Core\PhpResource $parser A reference to the XML parser.
     * @param \Pchp\Core\PhpValue $start_namespace_decl_handler String (or array) containing the name of a function that must exist when xml_parse() is called for parser.
     * @return bool Returns TRUE on success or FALSE on failure.
     */
    public static function xml_set_start_namespace_decl_handler($parser, $start_namespace_decl_handler) {}

    /**
     * Set a handler to be called when leaving the scope of a namespace declaration. This will be called, for each namespace declaration, after the handler for the end tag of the element in which the namespace was declared.
     * @param \Pchp\Core\PhpResource $parser A reference to the XML parser.
     * @param \Pchp\Core\PhpValue $end_namespace_decl_handler String (or array) containing the name of a function that must exist when xml_parse() is called for parser.
     * @return bool Returns TRUE on success or FALSE on failure.
     */
    public static function xml_set_end_namespace_decl_handler($parser, $end_namespace_decl_handler) {}

    /**
     * Sets the notation declaration handler function for the XML parser parser.
     * @param \Pchp\Core\PhpResource $parser A reference to the XML parser to set up notation declaration handler function.
     * @param \Pchp\Core\PhpValue $notation_decl_handler String (or array) containing the name of a function that must exist when xml_parse() is called for parser.
     * @return bool Returns TRUE on success or FALSE on failure.
     */
    public static function xml_set_notation_decl_handler($parser, $notation_decl_handler) {}

    /**
     * Sets the processing instruction (PI) handler function for the XML parser parser.
     * @param \Pchp\Core\PhpResource $parser A reference to the XML parser to set up processing instruction (PI) handler function.
     * @param \Pchp\Core\PhpValue $processing_instruction_handler String (or array) containing the name of a function that must exist when xml_parse() is called for parser.
     * @return bool Returns TRUE on success or FALSE on failure.
     */
    public static function xml_set_processing_instruction_handler($parser, $processing_instruction_handler) {}

    /**
     * Sets the external entity reference handler function for the XML parser parser.
     * @param \Pchp\Core\PhpResource $parser A reference to the XML parser to set up external entity reference handler function.
     * @param \Pchp\Core\PhpValue $external_entity_ref_handler String (or array) containing the name of a function that must exist when xml_parse() is called for parser.
     * @return bool Returns TRUE on success or FALSE on failure.
     */
    public static function xml_set_external_entity_ref_handler($parser, $external_entity_ref_handler) {}

}
