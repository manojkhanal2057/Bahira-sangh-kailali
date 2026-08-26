@extends('frontend.layouts.master')

@section('content')
    <!-- Page Title -->
    <div class="page-title light-background">
        <div class="background-image-wrapper">
            <div class="overlay"></div>
            <div class="container">
                <h1 class="display-4 fw-bold text-white mb-2">BAHIRA SANGH KAILALI</h1>
                <nav class="breadcrumbs">
                    <ol>
                        <li><a href="{{ url('/') }}"><i class="fas fa-home me-1"></i> Home</a></li>
                        <li class="current">News & Updates</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    <!-- ==========================================
         FEATURED NEWS SECTION
    =========================================== -->
    <section class="py-5" style="background-color: #f8faff;">
        <div class="container py-4">

            <div class="text-center mb-5 pb-2">
                <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill mb-3 fw-bold text-uppercase tracking-wide">
                    Top Story
                </span>
                <h2 class="display-5 fw-bold text-dark">Featured News</h2>
            </div>

            <div class="row">
                @foreach ($news->take(1) as $newss)
                <div class="col-lg-12 mx-auto">
                    <div class="card border-0 shadow-lg rounded-4 overflow-hidden featured-news-card transition-hover">
                        <div class="row g-0 align-items-center">

                            <!-- Image Side -->
                            <div class="col-lg-6 position-relative overflow-hidden h-100">
                                <div class="img-zoom-wrapper h-100">
                                    <img src="{{ asset('news/' . $newss->image) }}" class="w-100 h-100 object-fit-cover" alt="{{ $newss->type }}" style="min-height: 350px;">
                                </div>
                                <div class="position-absolute top-0 start-0 m-4">
                                    <span class="badge bg-danger px-3 py-2 rounded-pill shadow-sm fw-bold tracking-wide">
                                        <i class="fas fa-star me-1 text-warning"></i> IMPORTANT
                                    </span>
                                </div>
                            </div>

                            <!-- Content Side -->
                            <div class="col-lg-6">
                                <div class="card-body p-4 p-md-5 d-flex flex-column justify-content-center h-100 bg-white">

                                    <div class="d-flex flex-wrap gap-2 mb-3">
                                        <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-1 rounded-pill fw-semibold">
                                            <i class="fas fa-universal-access me-1"></i> {{ $newss['type'] }}
                                        </span>
                                        <span class="badge bg-light text-secondary border px-3 py-1 rounded-pill fw-medium">
                                            Community
                                        </span>
                                    </div>

                                    <h2 class="card-title fw-bold text-dark mb-3" style="line-height: 1.3;">
                                        {{ $newss['title'] }}
                                    </h2>

                                    <p class="text-muted fw-medium mb-3">
                                        <i class="far fa-calendar-alt text-primary me-2"></i>
                                        {{ $newss['created_at'] ? $newss['created_at']->format('d M Y') : 'Recent' }}
                                    </p>

                                    <!-- Clean description (stripped of HTML and limited lines) -->
                                    <div class="card-text text-secondary mb-4 text-clamp-3" style="line-height: 1.7; font-size: 1.05rem;">
                                        {!! strip_tags($newss['short_description']) !!}
                                    </div>

                                    <div class="mt-2">
                                        <a href="{{ route('frontend.newsdetail', $newss['id']) }}" class="btn btn-primary btn-lg rounded-pill px-5 fw-bold shadow-sm btn-hover-lift">
                                            Read Full Story <i class="fas fa-arrow-right ms-2"></i>
                                        </a>
                                    </div>

                                </div>
                            </div>

                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- ==========================================
         RECENT NEWS GRID SECTION
    =========================================== -->
    <section class="py-5 bg-white">
        <div class="container py-4">

            <div class="d-flex justify-content-between align-items-end border-bottom pb-3 mb-5">
                <div>
                    <h2 class="fw-bold text-dark mb-0">Recent News</h2>
                    <p class="text-muted mb-0 mt-1">Catch up on our latest community updates</p>
                </div>
            </div>

            <div class="row g-4">
                <!-- Loop through remaining news -->
                @foreach($news->skip(1) as $new)
                <div class="col-md-6 col-lg-4">
                    <div class="card news-premium-card h-100 border-0 rounded-4 overflow-hidden shadow-sm bg-white transition-hover">

                        <!-- Thumbnail -->
                        <div class="img-zoom-wrapper position-relative" style="height: 240px;">
                            <img src="{{ asset('news/icons/' . $new->icon) }}" class="w-100 h-100 object-fit-cover" alt="{{ $new->type }}">
                            <div class="position-absolute top-0 end-0 m-3">
                                <span class="badge bg-white text-primary shadow-sm px-3 py-1 rounded-pill fw-bold">
                                    {{ $new['type'] }}
                                </span>
                            </div>
                        </div>

                        <!-- Card Body -->
                        <div class="card-body p-4 d-flex flex-column">
                            <p class="text-muted small fw-medium mb-2">
                                <i class="far fa-calendar-alt text-primary me-1"></i>
                                {{ $new['created_at'] ? $new['created_at']->format('d M Y') : 'Recent' }}
                            </p>

                            <h4 class="card-title fw-bold text-dark mb-3 text-clamp-2" title="{{ $new['title'] }}">
                                {{ $new['title'] }}
                            </h4>

                            <div class="card-text text-muted small mb-4 text-clamp-3" style="line-height: 1.6;">
                                {!! strip_tags($new['short_description']) !!}
                            </div>

                            <!-- Align button to the bottom -->
                            <div class="mt-auto pt-3 border-top">
                                <!-- BUG FIXED HERE: changed $newss['id'] to $new['id'] -->
                                <a href="{{ route('frontend.newsdetail', $new['id']) }}" class="btn btn-outline-primary rounded-pill w-100 fw-semibold btn-hover-lift">
                                    Read More
                                </a>
                            </div>
                        </div>

                    </div>
                </div>
                @endforeach
            </div>

            <!-- Optional Pagination Placement -->
            <!--
            <div class="d-flex justify-content-center mt-5">
                {{-- $news->links() --}}
            </div>
            -->

        </div>
    </section>

@endsection


