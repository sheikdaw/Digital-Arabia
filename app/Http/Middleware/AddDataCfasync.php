<?php
namespace App\Http\Middleware;

use Closure;

class AddDataCfasync
{
    public function handle($request, Closure $next)
    {
        $response = $next($request);

        // only modify HTML responses
        $type = $response->headers->get('Content-Type') ?: '';
        if (strpos($type, 'text/html') === false) {
            return $response;
        }

        $html = $response->getContent();
        libxml_use_internal_errors(true);
        $dom = new \DOMDocument();

        // preserve UTF-8
        $dom->loadHTML('<?xml encoding="utf-8"?>' . $html, LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);
        $scripts = $dom->getElementsByTagName('script');

        // iterate in reverse to avoid issues when modifying DOM
        for ($i = $scripts->length - 1; $i >= 0; $i--) {
            $script = $scripts->item($i);
            $typeAttr = $script->getAttribute('type');

            // skip JSON-LD or already-marked scripts
            if (strtolower($typeAttr) === 'application/ld+json' || $script->hasAttribute('data-cfasync')) {
                continue;
            }

            // add the opt-out attribute
            $script->setAttribute('data-cfasync', 'false');
        }

        $newHtml = $dom->saveHTML();
        $response->setContent($newHtml);
        return $response;
    }
}
