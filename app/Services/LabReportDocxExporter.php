<?php

namespace App\Services;

use RuntimeException;
use ZipArchive;

class LabReportDocxExporter
{
    /**
     * Compile a structured LabReportBuilder array into a binary OOXML (.docx) document using PHP ZipArchive.
     *
     * @param  array<string, mixed>  $report
     */
    public function compile(array $report): string
    {
        if (! class_exists(ZipArchive::class)) {
            throw new RuntimeException('PHP ZipArchive extension is required to generate OOXML .docx reports.');
        }

        $tmpPath = tempnam(sys_get_temp_dir(), 'coauth_lab_');
        if ($tmpPath === false) {
            throw new RuntimeException('Unable to allocate temporary file for .docx generation.');
        }

        $zip = new ZipArchive;
        if ($zip->open($tmpPath, ZipArchive::OVERWRITE) !== true) {
            @unlink($tmpPath);
            throw new RuntimeException('Unable to initialize OOXML archive.');
        }

        $metrics = $report['metrics'];
        $projectTitle = (string) ($metrics['title'] ?? 'Co-Auth Research Platform');

        $zip->addFromString('[Content_Types].xml', $this->contentTypesXml());
        $zip->addFromString('_rels/.rels', $this->rootRelsXml());
        $zip->addFromString('word/_rels/document.xml.rels', $this->documentRelsXml());
        $zip->addFromString('word/styles.xml', $this->stylesXml());
        $zip->addFromString('word/settings.xml', $this->settingsXml());
        $zip->addFromString('word/header1.xml', $this->headerXml('PROJECT REPORT — '.strtoupper($projectTitle)));
        $zip->addFromString('word/footer1.xml', $this->footerXml($projectTitle));
        $zip->addFromString('word/document.xml', $this->documentXml($report));

        $zip->close();

        $binary = file_get_contents($tmpPath);
        @unlink($tmpPath);

        if ($binary === false) {
            throw new RuntimeException('Failed reading compiled OOXML .docx payload.');
        }

        return $binary;
    }

    /**
     * @param  array<string, mixed>  $report
     */
    private function documentXml(array $report): string
    {
        $metrics = $report['metrics'];
        $body = [];

        // Page 1: Designated Lab Report Cover Page
        $body[] = $this->paragraphXml('[USE DESIGNATED LAB REPORT COVER PAGE]', 'CoverBanner');
        $body[] = $this->paragraphXml((string) $metrics['title'], 'Title');
        $body[] = $this->paragraphXml('Co-Auth Collaborative Academic Research Studio & MCP Platform — System Lab Report', 'Subtitle');
        $body[] = $this->tableXml(
            ['Metadata Parameter', 'Observed System Value'],
            [
                ['Project Title', (string) $metrics['title']],
                ['Discipline', (string) $metrics['discipline']],
                ['Methodology Paradigm', (string) $metrics['methodology']],
                ['Platform Runtime', 'PHP '.$metrics['php_version'].' · Laravel 13.x · '.strtoupper((string) $metrics['database_driver'])],
                ['Cryptographic Integrity', 'Merkle Root '.substr((string) $metrics['merkle_root'], 0, 16).'... · Chain '.($metrics['chain_valid'] ? 'Valid' : 'Alert')],
                ['AI Gateway Profile', $metrics['ai_provider'].' · '.$metrics['ai_model']],
                ['Generated Timestamp', (string) $metrics['generated_at']],
            ]
        );
        $body[] = $this->pageBreakXml();

        // Page 2: Table of Contents & List of Figures and Tables
        $body[] = $this->paragraphXml('Table of Contents', 'HeadingUnnumbered');
        $body[] = $this->paragraphXml('In Microsoft Word, right-click the Table of Contents field below and select "Update Field" (or use References -> Update Table) to populate exact page numbers from Heading 1-3 styles.', 'Normal');
        $body[] = $this->tocFieldXml('TOC \\o "1-3" \\h \\z \\u');
        $body[] = $this->paragraphXml('List of Figures and Tables', 'HeadingUnnumbered');
        $body[] = $this->paragraphXml('Right-click below in Microsoft Word to update automatic table captions across the document.', 'Normal');
        $body[] = $this->tocFieldXml('TOC \\h \\z \\c "Table"');
        $body[] = $this->pageBreakXml();

        // Main Report Sections
        $tableCounter = 1;
        foreach ($report['sections'] as $section) {
            $body[] = $this->sectionXml($section, $tableCounter);
        }

        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<w:document xmlns:w="http://schemas.openxmlformats.org/wordprocessingml/2006/main" '
            .'xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
            .'<w:body>'
            .implode('', $body)
            .'<w:sectPr>'
            .'<w:headerReference w:type="default" r:id="rIdHeader"/>'
            .'<w:footerReference w:type="default" r:id="rIdFooter"/>'
            .'<w:pgSz w:w="12240" w:h="15840"/>'
            .'<w:pgMar w:top="1440" w:right="1440" w:bottom="1440" w:left="1440" w:header="720" w:footer="720" w:gutter="0"/>'
            .'</w:sectPr>'
            .'</w:body></w:document>';
    }

    /**
     * @param  array<string, mixed>  $section
     */
    private function sectionXml(array $section, int &$tableCounter): string
    {
        $level = (int) ($section['level'] ?? 1);
        $style = match ($level) {
            1 => 'Heading1',
            2 => 'Heading2',
            default => 'Heading3',
        };

        $xml = [$this->paragraphXml((string) $section['heading'], $style)];

        foreach ($section['blocks'] ?? [] as $block) {
            $type = $block['type'] ?? 'paragraph';
            if ($type === 'paragraph') {
                $xml[] = $this->paragraphXml((string) ($block['text'] ?? ''), 'Normal');
            } elseif ($type === 'list') {
                foreach ($block['items'] ?? [] as $item) {
                    $xml[] = $this->paragraphXml('• '.(string) $item, 'ListBullet');
                }
            } elseif ($type === 'code') {
                $xml[] = $this->codeBlockXml((string) ($block['text'] ?? ''));
            } elseif ($type === 'table') {
                if (! empty($block['caption'])) {
                    $xml[] = $this->captionXml('Table', $tableCounter, (string) $block['caption']);
                    $tableCounter++;
                }
                $xml[] = $this->tableXml($block['headers'] ?? [], $block['rows'] ?? []);
                $xml[] = $this->paragraphXml('', 'Spacer');
            }
        }

        foreach ($section['children'] ?? [] as $child) {
            $xml[] = $this->sectionXml($child, $tableCounter);
        }

        return implode('', $xml);
    }

    private function paragraphXml(string $text, string $style = 'Normal'): string
    {
        $lines = explode("\n", $text);
        $runs = [];
        foreach ($lines as $idx => $line) {
            if ($idx > 0) {
                $runs[] = '<w:r><w:br/></w:r>';
            }
            $runs[] = '<w:r><w:t xml:space="preserve">'.$this->xml($line).'</w:t></w:r>';
        }

        return '<w:p><w:pPr><w:pStyle w:val="'.$this->xml($style).'"/></w:pPr>'.implode('', $runs).'</w:p>';
    }

    private function captionXml(string $seqName, int $number, string $title): string
    {
        return '<w:p><w:pPr><w:pStyle w:val="Caption"/><w:keepNext/></w:pPr>'
            .'<w:r><w:t xml:space="preserve">'.$this->xml($seqName).' </w:t></w:r>'
            .'<w:fldSimple w:instr=" SEQ '.$this->xml($seqName).' \\* ARABIC "><w:r><w:t>'.$number.'</w:t></w:r></w:fldSimple>'
            .'<w:r><w:t xml:space="preserve">: '.$this->xml($title).'</w:t></w:r>'
            .'</w:p>';
    }

    private function codeBlockXml(string $code): string
    {
        $lines = explode("\n", $code);
        $runs = [];
        foreach ($lines as $idx => $line) {
            if ($idx > 0) {
                $runs[] = '<w:r><w:br/></w:r>';
            }
            $runs[] = '<w:r><w:t xml:space="preserve">'.$this->xml($line).'</w:t></w:r>';
        }

        return '<w:p><w:pPr><w:pStyle w:val="CodeBlock"/>'
            .'<w:shd w:val="clear" w:color="auto" w:fill="F4F6F9"/>'
            .'<w:pBdr>'
            .'<w:top w:val="single" w:sz="4" w:space="6" w:color="CBD5E1"/>'
            .'<w:left w:val="single" w:sz="12" w:space="8" w:color="17365D"/>'
            .'<w:bottom w:val="single" w:sz="4" w:space="6" w:color="CBD5E1"/>'
            .'<w:right w:val="single" w:sz="4" w:space="6" w:color="CBD5E1"/>'
            .'</w:pBdr></w:pPr>'.implode('', $runs).'</w:p>';
    }

    /**
     * @param  array<int, string>  $headers
     * @param  array<int, array<int, string>>  $rows
     */
    private function tableXml(array $headers, array $rows): string
    {
        $colCount = max(1, count($headers));
        $colWidth = (int) floor(9360 / $colCount);

        $gridCols = str_repeat('<w:gridCol w:w="'.$colWidth.'"/>', $colCount);
        $tblPr = '<w:tblPr>'
            .'<w:tblW w:w="9360" w:type="dxa"/>'
            .'<w:tblBorders>'
            .'<w:top w:val="single" w:sz="6" w:space="0" w:color="94A3B8"/>'
            .'<w:left w:val="single" w:sz="6" w:space="0" w:color="94A3B8"/>'
            .'<w:bottom w:val="single" w:sz="6" w:space="0" w:color="94A3B8"/>'
            .'<w:right w:val="single" w:sz="6" w:space="0" w:color="94A3B8"/>'
            .'<w:insideH w:val="single" w:sz="4" w:space="0" w:color="CBD5E1"/>'
            .'<w:insideV w:val="single" w:sz="4" w:space="0" w:color="CBD5E1"/>'
            .'</w:tblBorders></w:tblPr>';

        $rowXml = [];
        if ($headers !== []) {
            $cells = [];
            foreach ($headers as $header) {
                $cells[] = $this->tableCellXml((string) $header, $colWidth, true);
            }
            $rowXml[] = '<w:tr><w:trPr><w:tblHeader/><w:cantSplit/></w:trPr>'.implode('', $cells).'</w:tr>';
        }

        foreach ($rows as $rowIndex => $row) {
            $cells = [];
            $fill = $rowIndex % 2 === 1 ? 'F8FAFC' : null;
            for ($i = 0; $i < $colCount; $i++) {
                $cells[] = $this->tableCellXml((string) ($row[$i] ?? ''), $colWidth, false, $fill);
            }
            $rowXml[] = '<w:tr><w:trPr><w:cantSplit/></w:trPr>'.implode('', $cells).'</w:tr>';
        }

        return '<w:tbl>'.$tblPr.'<w:tblGrid>'.$gridCols.'</w:tblGrid>'.implode('', $rowXml).'</w:tbl>';
    }

    private function tableCellXml(string $text, int $width, bool $isHeader, ?string $zebraFill = null): string
    {
        $shd = $isHeader
            ? '<w:shd w:val="clear" w:color="auto" w:fill="17365D"/>'
            : ($zebraFill !== null ? '<w:shd w:val="clear" w:color="auto" w:fill="'.$zebraFill.'"/>' : '');

        $lines = explode("\n", $text);
        $runs = [];
        foreach ($lines as $idx => $line) {
            if ($idx > 0) {
                $runs[] = '<w:r><w:br/></w:r>';
            }
            $rPr = $isHeader
                ? '<w:rPr><w:b/><w:color w:val="FFFFFF"/><w:sz w:val="19"/></w:rPr>'
                : '<w:rPr><w:color w:val="111827"/><w:sz w:val="19"/></w:rPr>';
            $runs[] = '<w:r>'.$rPr.'<w:t xml:space="preserve">'.$this->xml($line).'</w:t></w:r>';
        }

        $keepNext = $isHeader ? '<w:keepNext/>' : '';

        return '<w:tc><w:tcPr><w:tcW w:w="'.$width.'" w:type="dxa"/>'.$shd
            .'<w:tcMar><w:top w:w="90" w:type="dxa"/><w:bottom w:w="90" w:type="dxa"/><w:left w:w="120" w:type="dxa"/><w:right w:w="120" w:type="dxa"/></w:tcMar>'
            .'</w:tcPr><w:p><w:pPr>'.$keepNext.'<w:spacing w:before="0" w:after="40" w:line="240" w:lineRule="auto"/></w:pPr>'.implode('', $runs).'</w:p></w:tc>';
    }

    private function tocFieldXml(string $instruction): string
    {
        return '<w:p><w:r><w:fldChar w:fldCharType="begin"/></w:r>'
            .'<w:r><w:instrText xml:space="preserve"> '.$this->xml($instruction).' </w:instrText></w:r>'
            .'<w:r><w:fldChar w:fldCharType="separate"/></w:r>'
            .'<w:r><w:rPr><w:i/><w:color w:val="64748B"/></w:rPr><w:t>[Right-click and choose Update Field in Microsoft Word to refresh]</w:t></w:r>'
            .'<w:r><w:fldChar w:fldCharType="end"/></w:r></w:p>';
    }

    private function pageBreakXml(): string
    {
        return '<w:p><w:r><w:br w:type="page"/></w:r></w:p>';
    }

    private function headerXml(string $label): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<w:hdr xmlns:w="http://schemas.openxmlformats.org/wordprocessingml/2006/main">'
            .'<w:p><w:pPr><w:jc w:val="right"/></w:pPr>'
            .'<w:r><w:rPr><w:color w:val="64748B"/><w:sz w:val="17"/></w:rPr>'
            .'<w:t>'.$this->xml($label).'</w:t></w:r></w:p></w:hdr>';
    }

    private function footerXml(string $projectTitle): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<w:ftr xmlns:w="http://schemas.openxmlformats.org/wordprocessingml/2006/main">'
            .'<w:p><w:pPr><w:jc w:val="center"/></w:pPr>'
            .'<w:r><w:rPr><w:color w:val="475569"/><w:sz w:val="18"/></w:rPr>'
            .'<w:t xml:space="preserve">'.$this->xml($projectTitle).' | </w:t></w:r>'
            .'<w:fldSimple w:instr=" PAGE "><w:r><w:rPr><w:sz w:val="18"/></w:rPr><w:t>1</w:t></w:r></w:fldSimple>'
            .'</w:p></w:ftr>';
    }

    private function stylesXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<w:styles xmlns:w="http://schemas.openxmlformats.org/wordprocessingml/2006/main">'
            .'<w:docDefaults><w:rPrDefault><w:rPr>'
            .'<w:rFonts w:ascii="Calibri" w:hAnsi="Calibri" w:cs="Calibri"/>'
            .'<w:color w:val="111827"/><w:sz w:val="22"/>'
            .'</w:rPr></w:rPrDefault></w:docDefaults>'
            .'<w:style w:type="paragraph" w:default="1" w:styleId="Normal"><w:name w:val="Normal"/><w:pPr><w:spacing w:before="0" w:after="120" w:line="276" w:lineRule="auto"/></w:pPr></w:style>'
            .'<w:style w:type="paragraph" w:styleId="CoverBanner"><w:name w:val="Cover Banner"/><w:basedOn w:val="Normal"/><w:pPr><w:jc w:val="center"/><w:spacing w:before="1400" w:after="360"/></w:pPr><w:rPr><w:b/><w:color w:val="17365D"/><w:sz w:val="36"/></w:rPr></w:style>'
            .'<w:style w:type="paragraph" w:styleId="Title"><w:name w:val="Title"/><w:basedOn w:val="Normal"/><w:pPr><w:jc w:val="center"/><w:spacing w:before="120" w:after="140"/></w:pPr><w:rPr><w:b/><w:color w:val="0F172A"/><w:sz w:val="44"/></w:rPr></w:style>'
            .'<w:style w:type="paragraph" w:styleId="Subtitle"><w:name w:val="Subtitle"/><w:basedOn w:val="Normal"/><w:pPr><w:jc w:val="center"/><w:spacing w:before="0" w:after="360"/></w:pPr><w:rPr><w:color w:val="475569"/><w:sz w:val="24"/></w:rPr></w:style>'
            .'<w:style w:type="paragraph" w:styleId="Heading1"><w:name w:val="heading 1"/><w:basedOn w:val="Normal"/><w:next w:val="Normal"/><w:pPr><w:keepNext/><w:spacing w:before="280" w:after="120"/><w:outlineLvl w:val="0"/></w:pPr><w:rPr><w:b/><w:color w:val="17365D"/><w:sz w:val="32"/></w:rPr></w:style>'
            .'<w:style w:type="paragraph" w:styleId="Heading2"><w:name w:val="heading 2"/><w:basedOn w:val="Normal"/><w:next w:val="Normal"/><w:pPr><w:keepNext/><w:spacing w:before="220" w:after="90"/><w:outlineLvl w:val="1"/></w:pPr><w:rPr><w:b/><w:color w:val="1F4E79"/><w:sz w:val="26"/></w:rPr></w:style>'
            .'<w:style w:type="paragraph" w:styleId="Heading3"><w:name w:val="heading 3"/><w:basedOn w:val="Normal"/><w:next w:val="Normal"/><w:pPr><w:keepNext/><w:spacing w:before="160" w:after="70"/><w:outlineLvl w:val="2"/></w:pPr><w:rPr><w:b/><w:color w:val="2E5984"/><w:sz w:val="23"/></w:rPr></w:style>'
            .'<w:style w:type="paragraph" w:styleId="HeadingUnnumbered"><w:name w:val="Heading Unnumbered"/><w:basedOn w:val="Normal"/><w:pPr><w:keepNext/><w:spacing w:before="220" w:after="120"/></w:pPr><w:rPr><w:b/><w:color w:val="17365D"/><w:sz w:val="30"/></w:rPr></w:style>'
            .'<w:style w:type="paragraph" w:styleId="ListBullet"><w:name w:val="List Bullet"/><w:basedOn w:val="Normal"/><w:pPr><w:ind w:left="360"/><w:spacing w:before="0" w:after="80"/></w:pPr></w:style>'
            .'<w:style w:type="paragraph" w:styleId="CodeBlock"><w:name w:val="Code Block"/><w:basedOn w:val="Normal"/><w:pPr><w:spacing w:before="100" w:after="140" w:line="240" w:lineRule="auto"/></w:pPr><w:rPr><w:rFonts w:ascii="Consolas" w:hAnsi="Consolas" w:cs="Consolas"/><w:color w:val="0F172A"/><w:sz w:val="19"/></w:rPr></w:style>'
            .'<w:style w:type="paragraph" w:styleId="Caption"><w:name w:val="caption"/><w:basedOn w:val="Normal"/><w:pPr><w:keepNext/><w:spacing w:before="140" w:after="60"/></w:pPr><w:rPr><w:b/><w:i/><w:color w:val="1F4E79"/><w:sz w:val="20"/></w:rPr></w:style>'
            .'<w:style w:type="paragraph" w:styleId="Spacer"><w:name w:val="Spacer"/><w:basedOn w:val="Normal"/><w:pPr><w:spacing w:before="0" w:after="80"/></w:pPr></w:style>'
            .'</w:styles>';
    }

    private function settingsXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<w:settings xmlns:w="http://schemas.openxmlformats.org/wordprocessingml/2006/main">'
            .'<w:updateFields w:val="true"/>'
            .'</w:settings>';
    }

    private function contentTypesXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">'
            .'<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>'
            .'<Default Extension="xml" ContentType="application/xml"/>'
            .'<Override PartName="/word/document.xml" ContentType="application/vnd.openxmlformats-officedocument.wordprocessingml.document.main+xml"/>'
            .'<Override PartName="/word/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.wordprocessingml.styles+xml"/>'
            .'<Override PartName="/word/settings.xml" ContentType="application/vnd.openxmlformats-officedocument.wordprocessingml.settings+xml"/>'
            .'<Override PartName="/word/header1.xml" ContentType="application/vnd.openxmlformats-officedocument.wordprocessingml.header+xml"/>'
            .'<Override PartName="/word/footer1.xml" ContentType="application/vnd.openxmlformats-officedocument.wordprocessingml.footer+xml"/>'
            .'</Types>';
    }

    private function rootRelsXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            .'<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="word/document.xml"/>'
            .'</Relationships>';
    }

    private function documentRelsXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            .'<Relationship Id="rIdStyles" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>'
            .'<Relationship Id="rIdSettings" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/settings" Target="settings.xml"/>'
            .'<Relationship Id="rIdHeader" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/header" Target="header1.xml"/>'
            .'<Relationship Id="rIdFooter" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/footer" Target="footer1.xml"/>'
            .'</Relationships>';
    }

    private function xml(string $value): string
    {
        // Strip disallowed control characters in XML 1.0 before escaping entities.
        $clean = preg_replace('/[^\x{0009}\x{000A}\x{000D}\x{0020}-\x{D7FF}\x{E000}-\x{FFFD}]+/u', '', $value) ?? '';

        return htmlspecialchars($clean, ENT_XML1 | ENT_QUOTES, 'UTF-8');
    }
}
