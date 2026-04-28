@if(isset($seo))
     <title>{{ $seo->meta_title ?? 'My Weightloss Centre' }}</title>
    <meta name="description" content="{{ $seo->meta_description ?? 'Default description' }}">
@else
    <title>My Weightloss Centre</title>
    <meta name="description" content="Default description">
@endif

@if(isset($schemaMarkup) && !empty($schemaMarkup->schema_data))
    <script type="application/ld+json">
        {!! is_array($schemaMarkup->schema_data)
            ? json_encode($schemaMarkup->schema_data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT)
            : $schemaMarkup->schema_data !!}
    </script>
@endif
@isset($schemaMarkup)
    {{-- @dd($schemaMarkup->schema_data) --}}
@endisset
