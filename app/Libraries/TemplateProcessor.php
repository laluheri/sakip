<?php
namespace App\Libraries;

class TemplateProcessor extends \PhpOffice\PhpWord\TemplateProcessor {
    public function cloneBlock($blockname, $clones = 1, $replace = true, $indexVariables = false, $variableReplacements = null)
    {
        $xmlBlock = null;
        $matches = [];
        preg_match(
            '/(<w:p\b(.(?!<w:p\b))*?\${' . $blockname . '}.*?<\/w:p>)(.*?)(<w:p\b(.(?!<w:p\b))*?\${\/' . $blockname . '}.*?<\/w:p>)/is',
            $this->tempDocumentMainPart,
            $matches
        );

        if (isset($matches[3])) {
            $xmlBlock = $matches[3];
            if ($indexVariables) {
                $cloned = $this->indexClonedVariables($clones, $xmlBlock);
            } elseif ($variableReplacements !== null && is_array($variableReplacements)) {
                $cloned = $this->replaceClonedVariables($variableReplacements, $xmlBlock);
            } else {
                $cloned = [];
                for ($i = 1; $i <= $clones; ++$i) {
                    $cloned[] = $xmlBlock;
                }
            }

            if ($replace) {
                $this->tempDocumentMainPart = str_replace(
                    $matches[1] . $matches[3] . $matches[4],
                    implode('', $cloned),
                    $this->tempDocumentMainPart
                );
            }
        }

        return $xmlBlock;
    }

    public function replaceBlock($blockname, $replacement): void
    {
        $matches = [];
        preg_match(
            '/(<w:p\b(.(?!<w:p\b))*?\${' . $blockname . '}.*?<\/w:p>)(.*?)(<w:p\b(.(?!<w:p\b))*?\${\/' . $blockname . '}.*?<\/w:p>)/is',
            $this->tempDocumentMainPart,
            $matches
        );

        if (isset($matches[3])) {
            $this->tempDocumentMainPart = str_replace(
                $matches[1] . $matches[3] . $matches[4],
                $replacement,
                $this->tempDocumentMainPart
            );
        }
    }
}