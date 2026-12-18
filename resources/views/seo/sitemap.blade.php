{!! '<' . '?xml version="1.0" encoding="UTF-8"?' . '>' !!}
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9"
        xmlns:image="http://www.google.com/schemas/sitemap-image/1.1">
@foreach ($urls as $item)
  <url>
    <loc>{{ $item['loc'] }}</loc>
    <lastmod>{{ $item['lastmod'] }}</lastmod>
    <changefreq>{{ $item['changefreq'] }}</changefreq>
    <priority>{{ $item['priority'] }}</priority>
@if (!empty($item['image']))
    <image:image>
      <image:loc>{{ $item['image'] }}</image:loc>
@if (!empty($item['image_title']))
      <image:title>{{ $item['image_title'] }}</image:title>
@endif
    </image:image>
@endif
  </url>
@endforeach
</urlset>
