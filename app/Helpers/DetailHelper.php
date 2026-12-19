<?php
namespace App\Helpers;
class DetailHelper {
    public static function clean(string $html): string {
        $dom=new \DOMDocument();
        $dom->loadHTML('<?xml encoding="UTF-8"><div id="detail-root">'.$html.'</div>',LIBXML_HTML_NOIMPLIED|LIBXML_HTML_NODEFDTD|LIBXML_NOERROR|LIBXML_NOWARNING);
        $root=$dom->getElementById('detail-root');
        if (!$root) return '';
        $allowed=['p','br','strong','b','em','i','ul','ol','li','h2','h3','h4','blockquote'];
        $walk=function(\DOMNode $node) use (&$walk,$allowed) {
            foreach(iterator_to_array($node->childNodes) as $child) {
                if ($child instanceof \DOMElement) {
                    $tag=strtolower($child->tagName);
                    if (in_array($tag,['script','style','iframe','object','svg','math'],true)) { $node->removeChild($child); continue; }
                    while ($child->attributes->length) $child->removeAttributeNode($child->attributes->item(0));
                    $walk($child);
                    if (!in_array($tag,$allowed,true)) { while($child->firstChild) $node->insertBefore($child->firstChild,$child); $node->removeChild($child); }
                } elseif (!($child instanceof \DOMText)) $node->removeChild($child);
            }
        };
        $walk($root); $out=''; foreach($root->childNodes as $child) $out.=$dom->saveHTML($child); return trim($out);
    }
}
