{!! '<?xml version="1.0" encoding="UTF-8"?>' !!}
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
    <url><loc>{{ url('/') }}</loc></url>
    <url><loc>{{ route('products.index') }}</loc></url>
    @foreach ($products as $product)
        <url><loc>{{ route('products.show', $product->slug) }}</loc></url>
    @endforeach
    <url><loc>{{ route('applications.index') }}</loc></url>
    @foreach ($applications as $application)
        <url><loc>{{ route('applications.show', $application['slug']) }}</loc></url>
    @endforeach
    <url><loc>{{ route('contact') }}</loc></url>
    <url><loc>{{ route('privacy') }}</loc></url>
</urlset>
