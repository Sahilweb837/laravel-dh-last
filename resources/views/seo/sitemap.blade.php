<?php echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n"; ?>
<?php echo '<?xml-stylesheet type="text/css" href="https://www.xml-sitemaps.com/css/sitemap.css"?>' . "\n"; ?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:xhtml="http://www.w3.org/1999/xhtml">
    @php
        $static = [
            ['loc' => route('home'), 'priority' => '1.0000', 'freq' => 'daily'],
            ['loc' => route('about'), 'priority' => '0.8000', 'freq' => 'daily'],
            ['loc' => route('rooms'), 'priority' => '0.9000', 'freq' => 'daily'],
            ['loc' => route('blog.index'), 'priority' => '0.9000', 'freq' => 'daily'],
            ['loc' => route('destination-wedding'), 'priority' => '0.8000', 'freq' => 'daily'],
            ['loc' => route('events'), 'priority' => '0.8000', 'freq' => 'daily'],
            ['loc' => route('contact'), 'priority' => '0.8000', 'freq' => 'daily'],
            ['loc' => route('gallery'), 'priority' => '0.8000', 'freq' => 'daily'],
            ['loc' => route('privacy-policy'), 'priority' => '0.5000', 'freq' => 'monthly'],
        ];
    @endphp
    @foreach($static as $item)
  <url>
       <loc>{{ $item['loc'] }}</loc>
       <lastmod>{{ now()->toIso8601String() }}</lastmod>
       <changefreq>{{ $item['freq'] }}</changefreq>
       <priority>{{ $item['priority'] }}</priority>
  </url>
    @endforeach
    @foreach($rooms as $room)
  <url>
       <loc>{{ $room->url }}</loc>
       <lastmod>{{ ($room->updated_at ?: now())->toIso8601String() }}</lastmod>
       <changefreq>daily</changefreq>
       <priority>0.8500</priority>
  </url>
    @endforeach
    @foreach($blogs as $blog)
  <url>
       <loc>{{ $blog->url }}</loc>
       <lastmod>{{ ($blog->updated_at ?: $blog->created_at ?: now())->toIso8601String() }}</lastmod>
       <changefreq>daily</changefreq>
       <priority>0.8000</priority>
  </url>
    @endforeach
</urlset>
