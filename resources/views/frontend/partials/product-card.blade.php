@php use Illuminate\Support\Str; @endphp

@foreach($products as $product)
    <div class="news-block-three col-lg-4 col-md-6 col-sm-12">
        <div class="inner-box">

            <div class="image">
                @if ($product->image)
                    <img src="{{ asset('uploads/products/' . $product->image) }}"
                        alt="{{ $product->name }}"
                        style="height:240px;width:100%;object-fit:cover;" />
                @else
                    <img src="{{ asset('frontend/warnmat/no-image.png') }}"
                        alt="No Image"
                        style="height:240px;width:100%;object-fit:cover;" />
                @endif

                <a class="overlay-link" href="{{ route('product.detail', $product->slug) }}">
                    <span class="icon fa fa-link"></span>
                </a>
            </div>

            <div class="lower-content">
                <h3>
                    <a href="{{ route('product.detail', $product->slug) }}">
                        {{ $product->name }}
                    </a>
                </h3>
                <div class="text">
                    {{ Str::limit(strip_tags($product->description), 100) }}
                </div>
            </div>

        </div>
    </div>
@endforeach