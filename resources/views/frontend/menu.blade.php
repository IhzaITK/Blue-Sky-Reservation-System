<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $restaurant }} Menu - Blue Sky Hotel</title>

    <link href="{{ asset('css/vendors.min.css') }}" rel="stylesheet">
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">
    <link href="{{ asset('css/custom.css') }}" rel="stylesheet">
</head>

<body>
    @include('frontend.partials.header')

    <main>
        <div class="hero_single inner_pages background-image" data-background="{{ asset('img/golden.jpg') }}">
            <div class="opacity-mask" data-opacity-mask="rgba(0,0,0,0.6)">
                <div class="container text-center">
                    <h1>{{ $restaurant }} Menu</h1>
                    <p>Authentic {{ $restaurant }} Dishes</p>
                </div>
            </div>
        </div>

        <div class="pattern_2">
            <div class="container margin_60_40" data-cue="slideInUp">

                {{-- Category Tabs --}}
                <ul class="nav nav-tabs mb-4 justify-content-center flex-nowrap overflow-auto" role="tablist" style="gap: 0.5rem;">
                    @foreach ($menus as $category => $items)
                        <li class="nav-item" role="presentation">
                            <a class="nav-link {{ $loop->first ? 'active' : '' }}"
                               id="tab-{{ Str::slug($category) }}-tab"
                               data-bs-toggle="tab"
                               href="#tab-{{ Str::slug($category) }}"
                               role="tab"
                               aria-controls="tab-{{ Str::slug($category) }}"
                               aria-selected="{{ $loop->first ? 'true' : 'false' }}">
                                {{ $category }}
                            </a>
                        </li>
                    @endforeach
                </ul>

                {{-- Menu Items --}}
                <div class="tab-content">
                    @foreach ($menus as $category => $items)
                        <div class="tab-pane fade {{ $loop->first ? 'show active' : '' }}" id="tab-{{ Str::slug($category) }}" role="tabpanel">
                            <div class="row">
                                @forelse ($items as $menu)
                                    <div class="col-lg-6 mb-4">
                                        <div class="menu_item d-flex align-items-start">
                                            @if ($menu->image)
                                                <figure class="me-3 mb-0">
                                                    <a href="{{ asset('storage/' . $menu->image) }}" class="magnific-gallery" title="{{ $menu->name }}">
                                                        <img src="{{ asset('storage/' . $menu->image) }}" alt="{{ $menu->name }}" class="img-fluid rounded shadow-sm" style="width:100px; height:100px; object-fit:cover;">
                                                    </a>
                                                </figure>
                                            @endif
                                            <div>
                                                <h5 class="fw-semibold mb-1">{{ $menu->name }}</h5>
                                                @if($menu->description)
                                                    <p class="mb-1 text-muted small">{{ $menu->description }}</p>
                                                @endif
                                                <p class="text-primary fw-bold mb-0">Rp {{ number_format($menu->price, 0, ',', '.') }}</p>
                                            </div>
                                        </div>
                                    </div>
                                @empty
                                    <p class="text-center text-muted">No menu items found for this category.</p>
                                @endforelse
                            </div>
                        </div>
                    @endforeach
                </div>

            </div>
        </div>
    </main>

    @include('frontend.partials.footer')

    <script src="{{ asset('js/common_scripts.min.js') }}"></script>
    <script src="{{ asset('js/common_func.js') }}"></script>
</body>
</html>
