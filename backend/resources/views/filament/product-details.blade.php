<div>
    @foreach (config('gabacloud.locales') as $code => $info)
        @if (! empty($product->title[$code]))
            <section dir="{{ $info['direction'] }}" style="margin-bottom: 1.5rem">
                <h3 style="font-weight: 600">{{ $info['name'] }}: {{ $product->title[$code] }}</h3>
                <p>{{ $product->summary[$code] ?? '' }}</p>
                <p style="white-space: pre-wrap">{{ $product->description[$code] ?? '' }}</p>
            </section>
        @endif
    @endforeach
</div>
