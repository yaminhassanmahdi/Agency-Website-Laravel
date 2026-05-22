<?php

function process_file($file_path, $is_home = false) {
    $content = file_get_contents($file_path);
    
    // Update branding
    $content = str_replace("Aigocy", "Rozdi", $content);
    $content = str_replace("aigocy", "rozdi", $content);
    $content = str_replace("AIGOCY", "ROZDI", $content);
    
    $header_end = strpos($content, "</header>");
    if ($header_end === false) {
        return $content;
    }
    $header_end += strlen("</header>");
    
    $footer_start = strpos($content, "<!-- footer -->");
    if ($footer_start === false) {
        $footer_start = strpos($content, "<footer");
    }
    if ($footer_start === false) {
        $footer_start = strlen($content);
    }
    
    if ($is_home) {
        // Save layout
        $layout = substr($content, 0, $header_end) . "\n        @yield('content')\n        " . substr($content, $footer_start);
        
        // Fix asset paths in layout
        $layout = str_replace('href="assets/', 'href="{{ asset(\'assets/', $layout);
        $layout = str_replace('.css"', '.css\') }}"', $layout);
        $layout = str_replace('.svg"', '.svg\') }}"', $layout);
        $layout = str_replace('.png"', '.png\') }}"', $layout);
        $layout = str_replace('.js"', '.js\') }}"', $layout);
        $layout = str_replace('src="assets/', 'src="{{ asset(\'assets/', $layout);
        
        // Routing links in layout
        $layout = preg_replace('/href="index(-v2)?\.html"/', 'href="{{ route(\'home\') }}"', $layout);
        $layout = preg_replace('/href="about\.html"/', 'href="{{ route(\'about\') }}"', $layout);
        $layout = preg_replace('/href="service\.html"/', 'href="{{ route(\'service.index\') }}"', $layout);
        $layout = preg_replace('/href="service-single\.html"/', 'href="{{ route(\'service.show\') }}"', $layout);
        $layout = preg_replace('/href="work\.html"/', 'href="{{ route(\'works.index\') }}"', $layout);
        $layout = preg_replace('/href="work-single\.html"/', 'href="{{ route(\'works.show\', [\'slug\' => \'example\']) }}"', $layout);
        $layout = preg_replace('/href="blog-three-columns\.html"/', 'href="{{ route(\'blog.index\') }}"', $layout);
        $layout = preg_replace('/href="blog-single\.html"/', 'href="{{ route(\'blog.show\', [\'slug\' => \'example\']) }}"', $layout);
        $layout = preg_replace('/href="contact\.html"/', 'href="{{ route(\'contact\') }}"', $layout);
        
        @mkdir("resources/views/layouts", 0777, true);
        file_put_contents("resources/views/layouts/app.blade.php", $layout);
    }
    
    // View content
    $view_content = "@extends('layouts.app')\n@section('content')\n" . substr($content, $header_end, $footer_start - $header_end) . "\n@endsection";
    
    // Fix image src in view
    $view_content = str_replace('src="assets/', 'src="{{ asset(\'assets/', $view_content);
    $view_content = str_replace('.png"', '.png\') }}"', $view_content);
    $view_content = str_replace('.jpg"', '.jpg\') }}"', $view_content);
    $view_content = str_replace('.svg"', '.svg\') }}"', $view_content);
    $view_content = str_replace('.mp4"', '.mp4\') }}"', $view_content);
    $view_content = str_replace('href="assets/', 'href="{{ asset(\'assets/', $view_content);
    
    return $view_content;
}

$pages = [
    "index-v2.html" => "home.blade.php",
    "about.html" => "about.blade.php",
    "contact.html" => "contact.blade.php",
    "service.html" => "service/index.blade.php",
    "service-single.html" => "service/show.blade.php",
    "work.html" => "works/index.blade.php",
    "work-single.html" => "works/show.blade.php",
    "blog-three-columns.html" => "blog/index.blade.php",
    "blog-single.html" => "blog/show.blade.php",
    "404.html" => "errors/404.blade.php"
];

foreach ($pages as $html_file => $blade_file) {
    $html_path = "backup_html/" . $html_file;
    if (!file_exists($html_path)) {
        continue;
    }
    
    $blade_path = "resources/views/" . $blade_file;
    @mkdir(dirname($blade_path), 0777, true);
    
    $is_home = ($html_file === "index-v2.html");
    $view_content = process_file($html_path, $is_home);
    
    file_put_contents($blade_path, $view_content);
    echo "Processed $html_file -> $blade_file\n";
}
