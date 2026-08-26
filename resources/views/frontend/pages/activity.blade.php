@extends('frontend.layouts.master')
@section('content')
  <section class="py-5 contact-background">
    <div class="container">
        <div class="row g-4">
            @foreach($activities as $activity)
                <div class="col-md-6 col-lg-4">
                    <div class="activity-card p-3 border rounded shadow-sm h-100">
                        <h4>{{ $activity->name}}</h4>
                      <h5>{{$activity->email}}</h5>
                      <h2>{{$activity->designation}}</h2>
                    </div>
                </div>
            @endforeach

            @if($activities->isEmpty())
                <p>No activities found.</p>
            @endif
        </div>
    </div>
</section>




@endsection