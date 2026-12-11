{!! '<'.'?xml version="1.0" encoding="UTF-8"?'.'>' !!}
<rss version="2.0" xmlns:g="http://base.google.com/ns/1.0">
    <channel>
        <title>Regit</title>
        <link>{{ route('home') }}</link>
        <description>Regit product catalog</description>
@foreach ($products as $product)
        <item>
            <g:id>{{ $product->id }}</g:id>
            <g:title>{{ $product->title }}</g:title>
            <g:description>{{ trim(html_entity_decode(strip_tags($product->description), ENT_QUOTES | ENT_HTML5)) ?: $product->title }}</g:description>
            <g:link>{{ route('product.show', $product) }}</g:link>
            <g:image_link>{{ $product->getFirstMediaUrl('products') }}</g:image_link>
            <g:availability>{{ $product->in_stock ? 'in stock' : 'out of stock' }}</g:availability>
            <g:condition>new</g:condition>
            <g:price>{{ $product->price }}.00 GEL</g:price>
            <g:brand>AdZone</g:brand>
        </item>
@endforeach
    </channel>
</rss>
