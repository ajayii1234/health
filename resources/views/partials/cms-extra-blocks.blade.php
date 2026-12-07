@php($extraBlocks = isset($cmsPage) ? cms_blocks($cmsPage) : collect())

@if($extraBlocks->isNotEmpty())

<section class="cms-extra">

    <div class="container">

        @foreach($extraBlocks as $block)

            @if($block->type === 'image')

                @php($extraImage = \App\Support\Cms::imageUrl($block->value))

                @if($extraImage)

                <figure class="cms-extra-media">

                    <img src="{{ $extraImage }}" alt="{{ $block->label }}" loading="lazy">

                    <figcaption>{{ $block->label }}</figcaption>

                </figure>

                @endif

            @elseif($block->type === 'html')

                <div class="cms-extra-block">{!! $block->value !!}</div>

            @else

                <div class="cms-extra-block">

                    <h2>{{ $block->label }}</h2>

                    <p>{!! nl2br(e($block->value)) !!}</p>

                </div>

            @endif

        @endforeach

    </div>

</section>

@endif
