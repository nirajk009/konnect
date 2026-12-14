<?php

namespace App\Libraries;

class MemberCertificate
{
    public const CATEGORIES = array(
        'membership' => 'Membership',
        'chapter_accreditation' => 'Chapter Accreditation',
        'compliance' => 'Compliance'
    );

    public static function pdfName($name)
    {
        $name = preg_replace('/[^A-Za-z0-9._-]/', '_', basename(str_replace('\\', '/', (string) $name)));
        $stem = pathinfo($name, PATHINFO_FILENAME);
        return (trim($stem, '._-') === '' ? 'certificate' : substr($stem, 0, 251)).'.pdf';
    }

    public static function pdfResponse($response, $data, $name, $download)
    {
        $disposition = $download ? 'attachment' : 'inline';
        return $response->setHeader('Content-Type', 'application/pdf')
            ->setHeader('Content-Disposition', $disposition.'; filename="'.self::pdfName($name).'"')
            ->setHeader('Content-Length', (string) strlen($data))
            ->setHeader('X-Content-Type-Options', 'nosniff')
            ->setHeader('Referrer-Policy', 'no-referrer')
            ->setHeader('Cache-Control', 'private, no-store')->setBody($data);
    }
}
