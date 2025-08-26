<?php
declare(strict_types=1);

namespace System\Security\Cryptography\Xml;

/**
 * Stub generated from .NET type System.Security.Cryptography.Xml.KeyInfoX509Data
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents an  subelement of an XMLDSIG or XML Encryption  element.
 */
class KeyInfoX509Data extends \System\Security\Cryptography\Xml\KeyInfoClause
{
    /**
     * @var \System\Collections\ArrayList
     * Gets a list of the X.509v3 certificates contained in the  object.
     */
    public $Certificates;

    /**
     * @var \System\Collections\ArrayList
     * Gets a list of the subject key identifiers (SKIs) contained in the  object.
     */
    public $SubjectKeyIds;

    /**
     * @var \System\Collections\ArrayList
     * Gets a list of the subject names of the entities contained in the  object.
     */
    public $SubjectNames;

    /**
     * @var \System\Collections\ArrayList
     * Gets a list of  structures that represent an issuer name and serial number pair.
     */
    public $IssuerSerials;

    /**
     * @var array
     * Gets or sets the Certificate Revocation List (CRL) contained within the  object.
     */
    public $CRL;

    /**
     * @method void AddSubjectKeyId(string $subjectKeyId)
     */
    /**
     * Adds the specified X.509v3 certificate to the .
     * @param \System\Security\Cryptography\X509Certificates\X509Certificate $certificate The  object to add to the  object.
     * @return void
     */
    public function AddCertificate($certificate) {}

    /**
     * Adds the specified subject key identifier (SKI) byte array to the  object.
     * @param array $subjectKeyId A byte array that represents the subject key identifier (SKI) to add to the  object.
     * @return void
     */
    public function AddSubjectKeyId($subjectKeyId) {}

    /**
     * Adds the subject name of the entity that was issued an X.509v3 certificate to the  object.
     * @param string $subjectName The name of the entity that was issued an X.509 certificate to add to the  object.
     * @return void
     */
    public function AddSubjectName($subjectName) {}

    /**
     * Adds the specified issuer name and serial number pair to the  object.
     * @param string $issuerName The issuer name portion of the pair to add to the  object.
     * @param string $serialNumber The serial number portion of the pair to add to the  object.
     * @return void
     */
    public function AddIssuerSerial($issuerName, $serialNumber) {}

    /**
     * Returns an XML representation of the  object.
     * @return \System\Xml\XmlElement An XML representation of the  object.
     */
    public function GetXml() {}

    /**
     * Parses the input  object and configures the internal state of the  object to match.
     * @param \System\Xml\XmlElement $element The  object that specifies the state of the  object.
     * @return void
     */
    public function LoadXml($element) {}

}
