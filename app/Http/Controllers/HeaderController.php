<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Cache;

class HeaderController extends Controller
{
    // public function fetchHeader()
    // {
    //    if (!Session::has('header_content')) {
    //         // Get the content of the external WordPress page
    //         $url = "https://pctel.com";
    //         $html = file_get_contents($url);
        
    //         // Extract the header section (assuming it's in <header> tags)
    //         preg_match('/<header[^>]*>([\s\S]*?)<\/header>/', $html, $matches);
        
    //         if (isset($matches[0])) {
    //             $headerContent = $matches[0]; // The header content from the WordPress page
    //         } else {
    //             $headerContent = "Header not found."; // In case there's no header
    //         }
        
    //         // Store the fetched header content in the session
    //         Session::put('header_content', $headerContent);
    //     } else {
    //         // If it's already in the session, get it
    //         $headerContent = Session::get('header_content');
    //     }

    //     // Pass the header content to the view
    //     return view('partials.header', compact('headerContent'));
    // }


    public function fetchHeader()
    {
    // Get the content of the external WordPress page
    $url = "https://pctel.com";
    $html = file_get_contents($url);
    
    // Extract the header section (assuming it's in <header> tags)
    preg_match('/<header[^>]*>([\s\S]*?)<\/header>/', $html, $matches);
    if (isset($matches[0])) {
        $headerContent = $matches[0]; // The header content from the WordPress page
    } else {
        $headerContent = "Header not found."; // In case there's no header
    }

    // Extract inline CSS from <style> tags
    preg_match_all('/<style[^>]*>([\s\S]*?)<\/style>/', $html, $cssMatches);
    $inlineCss = isset($cssMatches[1]) ? implode("\n", $cssMatches[1]) : ''; // Combine multiple styles if present

    preg_match_all('/<link[^>]+rel=["\']stylesheet["\'][^>]+href=["\']([^"\']+)["\']/i', $html, $cssLinks);

    // Check if CSS links were found
    if (isset($cssLinks[1])) {
        foreach ($cssLinks[1] as $link) {
            echo '<link rel="stylesheet" href="' . $link . '">' . PHP_EOL;
        }
    } else {
        echo "No CSS links found.";
    }

    // Store the header content, inline CSS, and CSS links in the session
    //Session::put('header_content', $headerContent);
   // Session::put('inline_css', $inlineCss);
    //Session::put('css_links', $cssLinks);
    if(!Cache::get('header_content')){
		Cache::put('header_content', $headerContent, now()->addHours(6));
		Cache::put('inline_css', $inlineCss, now()->addHours(6));
		Cache::put('css_links', $cssLinks, now()->addHours(6));
	}

    // Pass the content to the view
    return view('partials.header', compact('headerContent', 'inlineCss', 'cssLinks'));
}

 public function getHeaderData()
    {
    // Get the content of the external WordPress page
    $url = "https://pctel.com";
    $html = file_get_contents($url);
    
    // Extract the header section (assuming it's in <header> tags)
    preg_match('/<header[^>]*>([\s\S]*?)<\/header>/', $html, $matches);
    if (isset($matches[0])) {
        $headerContent = $matches[0]; // The header content from the WordPress page
    } else {
        $headerContent = "Header not found."; // In case there's no header
    }

    // Extract inline CSS from <style> tags
    preg_match_all('/<style[^>]*>([\s\S]*?)<\/style>/', $html, $cssMatches);
    $inlineCss = isset($cssMatches[1]) ? implode("\n", $cssMatches[1]) : ''; // Combine multiple styles if present

    preg_match_all('/<link[^>]+rel=["\']stylesheet["\'][^>]+href=["\']([^"\']+)["\']/i', $html, $cssLinks);

    // Check if CSS links were found
    if (isset($cssLinks[1])) {
        foreach ($cssLinks[1] as $link) {
            echo '<link rel="stylesheet" href="' . $link . '">' . PHP_EOL;
        }
    } else {
        echo "No CSS links found.";
    }

    // Store the header content, inline CSS, and CSS links in the session
    //Session::put('header_content', $headerContent);
   // Session::put('inline_css', $inlineCss);
    //Session::put('css_links', $cssLinks);
    if(!Cache::get('header_content')){
		Cache::put('header_content', $headerContent, now()->addHours(6));
		Cache::put('inline_css', $inlineCss, now()->addHours(6));
		Cache::put('css_links', $cssLinks, now()->addHours(6));
	}

    // Pass the content to the view
    return view('partials.header', compact('headerContent', 'inlineCss', 'cssLinks'));
}
}
