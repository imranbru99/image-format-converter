@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">NebulaImageDock centers on Image Format Converter: workspace, batch queue, presets, exports, analytics, and guided support.</p>
        <div class="grid-3">
            @foreach([
                ['image-format-converter-workspace','Image Format Converter Workspace','https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&w=1200&q=80'],
                ['image-format-converter-batch','Batch Queue','https://images.unsplash.com/photo-1432888498266-38ffec0f36d5?auto=format&fit=crop&w=1200&q=80'],
                ['image-format-converter-presets','Presets Library','https://images.unsplash.com/photo-1498050100216-a7fbfcfd8c1e?auto=format&fit=crop&w=1200&q=80'],
                ['image-format-converter-export','Export Center','https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&w=1600&q=80'],
                ['image-format-converter-analytics','Usage Analytics','https://images.unsplash.com/photo-1467232008589-9b284c57e6f8?auto=format&fit=crop&w=1400&q=80'],
                ['image-format-converter-support','Guided Support','https://images.unsplash.com/photo-1542744173-8e7e53415bb0?auto=format&fit=crop&w=1400&q=80'],
            ] as [$slug,$title,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad"><h3>{{ $title }}</h3></div>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
