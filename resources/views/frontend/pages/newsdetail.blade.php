@extends('frontend.layouts.master')
@section('content')
<div class="page-title light-background">
    <div class="background-image-wrapper">
        <div class="overlay"></div>
        <div class="container">
            <h1>BAHIRA SANGH KAILALI</h1>
            <nav class="breadcrumbs">
                <ol>
                    <li><a href="{{ url('/') }}"><i class="fas fa-home"></i> Home</a></li>
                    <li class="current">News & Updates</li>
                </ol>
            </nav>
        </div>
    </div>
</div>

<!-- News Content -->
<section class="news-content mt-5">
    <div class="container">
        <div class="row">
            @foreach ($newsdetail->take(1) as $newss)
            <div class="col-lg-12 mx-auto">
                <!-- Main Image -->
                <img src="{{ asset('news/' . $newss->image) }}" alt="Group of diverse deaf individuals having a discussion in a community center" class="img-fluid news-image">
                <p class="caption">Community members discuss accessibility needs at a recent town hall meeting</p>

                <p class="lead"></p>

                <p>{!! $newss['short_description'] !!}</p>

                <!-- <div class="highlight-box">
                    <h4><i class="fas fa-exclamation-circle text-primary me-2"></i> Key Provisions</h4>
                    <ul>
                        <li>Mandatory sign language interpreters in all federal facilities</li>
                        <li>Visual emergency alert systems in public spaces</li>
                        <li>Funding for deaf awareness training for public employees</li>
                        <li>Grants for businesses to improve accessibility</li>
                    </ul>
                </div> -->
                <!-- ASL Video Section -->
                <div class="asl-video-section">
                    <div class="row align-items-center">
                        @foreach ($newsdetail->take(1) as $newsvdo)
                        <div class="col-md-6">
                            <div class="ratio ratio-16x9">
                                <iframe src="{{ $newsvdo->video }}" frameborder="0" allowfullscreen></iframe>
                            </div>

                        </div>
                        @endforeach

                        <div class="col-md-6">
                            <h3><i class="fas fa-hands sign-language-icon me-2"></i> ASL Translation</h3>
                            <p>{!! $newss['video_description'] !!}</p>
                            <p><small><i class="fas fa-info-circle me-1"></i> Video includes closed captions for hard of hearing viewers.</small></p>
                        </div>
                    </div>
                </div>

                <p>{!! $newss['description'] !!}</p>

                <!-- Social Sharing -->
                <div class="social-sharing mt-5 pt-4 border-top">
                    <h5>Share this news:</h5>
                    @foreach ($profile as $profiles)
                    <a href="{{ $profiles->facebook }}" class="text-primary"><i class="fab fa-facebook"></i></a>
                    <a href="{{ $profiles->twitter}}" class="text-info"><i class="fab fa-twitter"></i></a>
                    <a href="{{ $profiles->instagram }}" class="text-danger"><i class="fab fa-instagram"></i></a>
                    <a href="{{ $profiles->youtube }}"><i class="fab fa-youtube"></i></a>
                    @endforeach
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Related News -->
<section class="related-news py-5 bg-light">
    <div class="container">
        <h2 class="text-center fw-bold mb-5">Related News</h2>
        <div class="row">
             @foreach($news->skip(1) as $new)
            <div class="col-md-6 col-lg-4 mb-3">
                <div class="card news-card">
                    <img src="{{ asset('news/icons/' . $new->icon) }}" class="card-img-top" alt="{{$new->type}}">
                    <div class="card-body">
                        <span class="news-category">{{$new['type']}}</span>
                        <h5 class="card-title">{{$new['title']}}</h5>
                        <p class="news-date"><i class="far fa-calendar me-1"></i> {{ $new['created_at']->format('d M Y') }}</p>
                        <p class="card-text">{!! $new['short_description'] !!}</p>
                        <a href="{{ route('frontend.newsdetail',$newss['id']) }}" class="btn btn-outline-primary btn-sm">Read More</a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>




@endsection