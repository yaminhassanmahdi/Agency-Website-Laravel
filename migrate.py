import os
import re

def process_file(file_path, is_home=False):
    with open(file_path, 'r', encoding='utf-8') as f:
        content = f.read()
    
    # Update branding
    content = content.replace("Aigocy", "Rozdi")
    content = content.replace("aigocy", "rozdi")
    content = content.replace("AIGOCY", "ROZDI")
    
    # Extract body content for Blade view
    # Usually between <!-- Header --> or <!-- Hero Banner --> and <!-- footer -->
    # For home page, it's after </header> till <!-- footer -->
    
    header_end = content.find("</header>")
    if header_end == -1:
        return content, None, None
    header_end += len("</header>")
    
    footer_start = content.find("<!-- footer -->")
    if footer_start == -1:
        footer_start = content.find("<footer")
        
    main_start = content.find("<main id=\"wrapper\">")
    
    if is_home:
        # Save layout
        layout = content[:header_end] + "\n        @yield('content')\n        " + content[footer_start:]
        # Fix asset paths in layout
        layout = layout.replace('href="assets/', 'href="{{ asset(\'assets/')
        layout = layout.replace('.css"', '.css\') }}"')
        layout = layout.replace('.svg"', '.svg\') }}"')
        layout = layout.replace('.png"', '.png\') }}"')
        layout = layout.replace('.js"', '.js\') }}"')
        layout = layout.replace('src="assets/', 'src="{{ asset(\'assets/')
        
        # Routing links in layout
        layout = re.sub(r'href="index(-v2)?\.html"', 'href="{{ route(\'home\') }}"', layout)
        layout = re.sub(r'href="about\.html"', 'href="{{ route(\'about\') }}"', layout)
        layout = re.sub(r'href="service\.html"', 'href="{{ route(\'service.index\') }}"', layout)
        layout = re.sub(r'href="service-single\.html"', 'href="{{ route(\'service.show\') }}"', layout)
        layout = re.sub(r'href="work\.html"', 'href="{{ route(\'works.index\') }}"', layout)
        layout = re.sub(r'href="work-single\.html"', 'href="{{ route(\'works.show\', [\'slug\' => \'example\']) }}"', layout)
        layout = re.sub(r'href="blog-three-columns\.html"', 'href="{{ route(\'blog.index\') }}"', layout)
        layout = re.sub(r'href="blog-single\.html"', 'href="{{ route(\'blog.show\', [\'slug\' => \'example\']) }}"', layout)
        layout = re.sub(r'href="contact\.html"', 'href="{{ route(\'contact\') }}"', layout)
        
        os.makedirs("resources/views/layouts", exist_ok=True)
        with open("resources/views/layouts/app.blade.php", 'w', encoding='utf-8') as f:
            f.write(layout)
    
    # View content
    view_content = "@extends('layouts.app')\n@section('content')\n" + content[header_end:footer_start] + "\n@endsection"
    # Fix image src in view
    view_content = view_content.replace('src="assets/', 'src="{{ asset(\'assets/')
    view_content = view_content.replace('.png"', '.png\') }}"')
    view_content = view_content.replace('.jpg"', '.jpg\') }}"')
    view_content = view_content.replace('.svg"', '.svg\') }}"')
    view_content = view_content.replace('.mp4"', '.mp4\') }}"')
    view_content = view_content.replace('href="assets/', 'href="{{ asset(\'assets/')
    
    return view_content

def main():
    pages = {
        "index-v2.html": "home.blade.php",
        "about.html": "about.blade.php",
        "contact.html": "contact.blade.php",
        "service.html": "service/index.blade.php",
        "service-single.html": "service/show.blade.php",
        "work.html": "works/index.blade.php",
        "work-single.html": "works/show.blade.php",
        "blog-three-columns.html": "blog/index.blade.php",
        "blog-single.html": "blog/show.blade.php",
        "404.html": "errors/404.blade.php"
    }
    
    for html_file, blade_file in pages.items():
        html_path = os.path.join("backup_html", html_file)
        if not os.path.exists(html_path):
            continue
            
        blade_path = os.path.join("resources/views", blade_file)
        os.makedirs(os.path.dirname(blade_path), exist_ok=True)
        
        is_home = html_file == "index-v2.html"
        view_content = process_file(html_path, is_home)
        
        if isinstance(view_content, tuple):
            view_content = view_content[0] # Just string
            
        with open(blade_path, 'w', encoding='utf-8') as f:
            f.write(view_content)
            print(f"Processed {html_file} -> {blade_file}")

if __name__ == '__main__':
    main()
