<?php

namespace App\Services;

use DOMDocument;
use DOMElement;

class HtmlSanitizer
{
    /**
     * Sanitize rich text HTML allowing only safe structural tags and safe attributes.
     */
    public static function cleanRichHtml(?string $html): string
    {
        if ($html === null || trim($html) === '') {
            return '';
        }

        $allowedTags = ['p', 'br', 'strong', 'b', 'em', 'i', 'ul', 'ol', 'li', 'a', 'blockquote', 'h3', 'h4', 'code'];
        $doc = new DOMDocument();
        $prev = libxml_use_internal_errors(true);
        $wrapped = '<!DOCTYPE html><html><body><div>' . mb_convert_encoding($html, 'HTML-ENTITIES', 'UTF-8') . '</div></body></html>';
        $doc->loadHTML($wrapped, LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD | LIBXML_NONET);
        libxml_clear_errors();
        libxml_use_internal_errors($prev);

        $root = $doc->getElementsByTagName('div')->item(0);
        if (!$root) {
            return strip_tags($html, '<p><br><strong><em><ul><ol><li>');
        }

        self::sanitizeNode($root, $allowedTags);

        $output = '';
        foreach ($root->childNodes as $child) {
            $output .= $doc->saveHTML($child);
        }

        return trim($output);
    }

    private static function sanitizeNode(\DOMNode $node, array $allowedTags): void
    {
        $toRemove = [];
        $toUnwrap = [];

        foreach ($node->childNodes as $child) {
            if ($child instanceof DOMElement) {
                $tag = strtolower($child->tagName);
                if (in_array($tag, ['script', 'style', 'iframe', 'object', 'embed', 'svg', 'form', 'input', 'button'], true)) {
                    $toRemove[] = $child;
                    continue;
                }

                if (!in_array($tag, $allowedTags, true)) {
                    self::sanitizeNode($child, $allowedTags);
                    $toUnwrap[] = $child;
                    continue;
                }

                $attrsToRemove = [];
                foreach ($child->attributes as $attr) {
                    $attrName = strtolower($attr->name);
                    if ($tag === 'a' && in_array($attrName, ['href', 'target', 'rel'], true)) {
                        if ($attrName === 'href' && !preg_match('/^(https?:\/\/|mailto:|#)/i', trim($attr->value))) {
                            $attrsToRemove[] = $attr->name;
                        }
                    } else {
                        $attrsToRemove[] = $attr->name;
                    }
                }
                foreach ($attrsToRemove as $aName) {
                    $child->removeAttribute($aName);
                }
                if ($tag === 'a' && $child->hasAttribute('href')) {
                    $child->setAttribute('rel', 'noopener noreferrer');
                }

                self::sanitizeNode($child, $allowedTags);
            }
        }

        foreach ($toRemove as $rem) {
            $node->removeChild($rem);
        }

        foreach ($toUnwrap as $unwrap) {
            while ($unwrap->firstChild) {
                $node->insertBefore($unwrap->firstChild, $unwrap);
            }
            $node->removeChild($unwrap);
        }
    }

    /**
     * Sanitize an SVG string strictly, removing scripts, event handlers, foreignObject, and unsafe URIs.
     * Returns null if XML is invalid or root is not <svg>.
     */
    public static function cleanSvg(string $svgContent): ?string
    {
        if (stripos($svgContent, '<!ENTITY') !== false) {
            return null;
        }

        $doc = new DOMDocument();
        $prev = libxml_use_internal_errors(true);
        $loaded = $doc->loadXML($svgContent, LIBXML_NONET | LIBXML_NOENT);
        libxml_clear_errors();
        libxml_use_internal_errors($prev);

        if (!$loaded || !$doc->documentElement || strtolower($doc->documentElement->localName) !== 'svg') {
            return null;
        }

        self::sanitizeSvgElement($doc->documentElement);

        return $doc->saveXML($doc->documentElement);
    }

    private static function sanitizeSvgElement(DOMElement $el): void
    {
        $forbiddenTags = ['script', 'foreignobject', 'iframe', 'object', 'embed', 'audio', 'video'];
        $removeChildren = [];

        foreach ($el->childNodes as $child) {
            if ($child instanceof DOMElement) {
                if (in_array(strtolower($child->localName), $forbiddenTags, true)) {
                    $removeChildren[] = $child;
                    continue;
                }
                self::sanitizeSvgElement($child);
            }
        }

        foreach ($removeChildren as $rem) {
            $el->removeChild($rem);
        }

        $removeAttrs = [];
        foreach ($el->attributes as $attr) {
            $name = strtolower($attr->name);
            $val = trim($attr->value);
            if (str_starts_with($name, 'on')) {
                $removeAttrs[] = $attr->name;
            } elseif (in_array($name, ['href', 'xlink:href'], true) && !str_starts_with($val, '#')) {
                $removeAttrs[] = $attr->name;
            } elseif (preg_match('/(javascript:|data:text\/html|vbscript:)/i', $val)) {
                $removeAttrs[] = $attr->name;
            }
        }

        foreach ($removeAttrs as $rName) {
            $el->removeAttribute($rName);
        }
    }
}
