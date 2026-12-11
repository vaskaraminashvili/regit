<x-layouts.master>
    <!--== Start Slider Area Wrapper ==-->
    <div class="slider-area-wrapper home-2">
        <div class="slider-content-active">
            @forelse($slides as $slide)
                <div class="slider-slide-item bg-img">
                    <div class="container-fluid h-100">
                        <div class="row align-items-center h-100">
                            <div class="col-lg-12 order-0 order-lg-1 h-100">
                                <div class="slide-img h-100">
                                    @if ($slide->url)
                                        <a href="{{ $slide->url }}" class="d-block h-100">
                                    @endif
                                    <img class="img-fluid w-100 h-100 mw-100" style="object-fit:contain;"
                                        src="{{ $slide->getFirstMediaUrl('image') }}"
                                        alt="{{ $slide->title ?? 'Slider' }}" />
                                    @if ($slide->url)
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                {{-- Default banner until a slide is added in the admin panel --}}
                <div class="slider-slide-item bg-img">
                    <div class="container-fluid h-100">
                        <div class="row align-items-center h-100">
                            <div class="col-lg-12 order-0 order-lg-1 h-100">
                                <div class="slide-img h-100">
                                    <img class="img-fluid w-100 h-100 mw-100" style="object-fit:cover;"
                                        src="assets/banner1.jpeg" alt="Slider" />
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforelse
        </div>

        <div class="slider-dots-arrow-area">
            <div class="container container-wide">
                <div class="slider-dots-arrow">
                </div>
            </div>
        </div>
    </div>
    <!--== End Slider Area Wrapper ==-->

    @if ($brands->isNotEmpty())
        <!--== Start Brand Slider ==-->
        <div class="brand-slider-wrapper mt-4">
            <div class="container container-wide">
                <div class="brand-logo-content" data-slick='{"autoplay": true}'>
                    @foreach ($brands as $brand)
                        <div class="brand-slide">
                            @if ($brand->url)
                                <a href="{{ $brand->url }}" target="_blank" rel="noopener">
                            @endif
                            <img src="{{ $brand->getFirstMediaUrl('image') }}" alt="{{ $brand->title ?? 'Brand' }}" />
                            @if ($brand->url)
                                </a>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
        <!--== End Brand Slider ==-->
    @endif

    <!--== Start Products Area Wrapper ==-->
    <div class="products-area-wrapper mt-3 mb-5">
        <div class="container container-wide">
            <div class="row mb-3">
                <div class="col-lg-5 m-auto text-center">
                    <div class="d-flex align-items-center ">
                        <img src="assets/adzone.jpeg" class=" img-fluid w-25 me-2" alt="">
                        <p>— ის ბრენდის პრემიუმ კლასის ვიდეო რეგისტრატორები</p>
                    </div>
                </div>
            </div>
            {{--             <div class="row">
                <div class="col-lg-5 m-auto text-center">
                    <div class="section-title">
                        <h2 class="h3">ონლაინ მაღაზია</h2>
                    </div>
                </div>
            </div> --}}
            <div class="row">
                @foreach ($products as $product)
                    <!-- Start Product Item -->
                    <div class="col-xl-4">
                        <div class="product-item">
                            <div class="product-item__thumb">

                                <a href="{{ route('product.show', ['product' => $product->id]) }}">
                                    <img class="" src="{{ $product->getFirstMediaUrl('products') }}"
                                        alt="Product" />
                                </a>
                            </div>

                            <div class="product-item__content">
                                <div class="ratting">
                                    <span><i class="ion-android-star"></i></span>
                                    <span><i class="ion-android-star"></i></span>
                                    <span><i class="ion-android-star"></i></span>
                                    <span><i class="ion-android-star"></i></span>
                                    <span><i class="ion-android-star"></i></span>
                                </div>
                                <h4 class="title"><a
                                        href="{{ route('product.show', ['product' => $product->id]) }}">{{ $product->title }}</a>
                                </h4>
                                <span class="price">სრულად ნახვა</span>
                            </div>


                        </div>
                    </div>
                    <!-- End Product Item -->
                @endforeach

            </div>
        </div>
    </div>
    <!--== End Products Area Wrapper ==-->

    <div class="page-content-wrapper sm-top sm-bottom">
        <div class="about-page-content">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <div class="section-title">
                            <h2 class="h1 text-center fw-bold ">განვადება</h2>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12">
                        <div class="d-flex flex-wrap justify-content-center align-items-center gap-3">
                            <img src="assets/installment/bog.jpeg" class="installment-logo w-auto mw-100"
                                alt="BOG" />
                            <img src="assets/installment/tbc.jpeg" class="installment-logo w-auto mw-100"
                                alt="TBC" />
                            <div data-bs-toggle="modal" data-bs-target="#exampleModal">
                                <img src="assets/installment/credo.jpeg" class="installment-logo w-auto mw-100"
                                    alt="Credo" />
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


</x-layouts.master>
