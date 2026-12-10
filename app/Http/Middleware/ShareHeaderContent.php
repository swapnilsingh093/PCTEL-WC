<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Cache;

class ShareHeaderContent
{
    public function handle(Request $request, Closure $next)
    {
        if (!Cache::has('header_content')) {
            $url = "https://pctel.com";
            $html = @file_get_contents($url); // Avoid error if site is down

            if ($html) {
                preg_match('/<header[^>]*>([\s\S]*?)<\/header>/', $html, $matches);
                $headerContent = $matches[0] ?? "Header not found.";

                preg_match_all('/<style[^>]*>([\s\S]*?)<\/style>/', $html, $cssMatches);
                $inlineCss = isset($cssMatches[1]) ? implode("\n", $cssMatches[1]) : '';

                preg_match_all('/<link[^>]+rel=["\']stylesheet["\'][^>]+href=["\']([^"\']+)["\']/i', $html, $cssLinks);

                Cache::put('header_content', $headerContent);
                Cache::put('inline_css', $inlineCss);
                Cache::put('css_links', $cssLinks[1] ?? []);
            }
        }
        if (!Cache::has('prefooterContent')) {
            // Fetch content from external URL
            $url = "https://pctel.com"; // Replace with your actual URL
            $html = @file_get_contents($url); // Suppress errors with '@'
    
            if ($html === false) {
                throw new \Exception("Unable to fetch content from the URL: " . $url);
            }
    
            // Extract <section id="prefooter" ...>...</section>
            preg_match('/<section[^>]+id="prefooter"[^>]*>([\s\S]*?)<\/section>/', $html, $prefooterMatch);
            $prefooterContent = isset($prefooterMatch[0]) ? $prefooterMatch[0] : "Prefooter section not found."; // Default message if not found
    
            // Extract <footer>...</footer> content
            preg_match('/<footer[^>]*>([\s\S]*?)<\/footer>/', $html, $footerMatch);
            $footerContent = isset($footerMatch[0]) ? $footerMatch[0] : "Footer section not found."; // Default message if not found
            // Save to session to avoid refetching on the next request
            //session([
           //     'prefooterContent' => $prefooterContent,
              //  'footerContent' => $footerContent
           // ]);
            Cache::put('prefooterContent', $prefooterContent, now()->addHours(6));
            Cache::put('footerContent', $footerContent, now()->addHours(6));
        }

        return $next($request);
    }
}
