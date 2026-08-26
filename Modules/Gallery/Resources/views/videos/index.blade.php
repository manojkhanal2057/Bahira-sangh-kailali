@extends('setting::layouts.master')

@section('title', 'Videos')
<style>
    iframe {
        height: 200px !important;
        width: 400px !important;
    }
</style>
@section('breadcrumb')
<ol class="breadcrumb border-0 m-0">
    <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
    <li class="breadcrumb-item active">Videos</li>
</ol>
@endsection

@section('content')
<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Create Gallery</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                        <li class="breadcrumb-item active">Videos</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-8">
                    <div class="card">
                        <div class="card-header">
                            <h4>Videos</h4>
                        </div>
                        <div class="card-body">
                            <table id="example1" class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>S.N</th>
                                        <th>Video Link</th>
                                        <th>Status</th>
                                        <th class="text-center">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($videos as $key => $gallery)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>
                                            <iframe src="{{ $gallery['url'] }}" allowfullscreen frameborder="0"
                                                name="tab"></iframe>
                                        </td>


                                        <td class="text-center">
                                            @if ($gallery->status == 'on')
                                            <a href="{{ route('videos.status', $gallery->id) }}"
                                                class="btn btn-success">On</a>
                                            @else
                                            <a href="{{ route('videos.status', $gallery->id) }}"
                                                class="btn btn-danger">Off</a>
                                            @endif
                                        </td>
                                        <td>
                                            <button id="delete" class="btn btn-danger btn-sm"
                                                onclick="
                                        event.preventDefault();
                                        if (confirm('Are you sure? It will delete the data permanently!')) {
                                            document.getElementById('destroy{{ $gallery->id }}').submit()
                                        }
                                        ">
                                                <i class="fa fa-trash"></i>
                                                <form id="destroy{{ $gallery->id }}" class="d-none"
                                                    action="{{ route('videos.destroy', $gallery->id) }}"
                                                    method="POST">
                                                    @csrf
                                                    @method('delete')
                                                </form>
                                            </button>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="col-4">
                    <div class="card">
                        <div class="card-header">
                            <h4>Create Gallery</h4>
                        </div>
                        <form action="{{ route('videos.store') }}" method="post" enctype="multipart/form-data">
                            @csrf
                            <div class="card-body">
                                <div class="form-group">
                                    <label for="title">Video Link</label>
                                    <input type="text" name="title" class="form-control" placeholder="Enter Gallery Title">
                                </div>
                                 <div class="form-group">
                                    <label for="image">Thumbnail</label>
                                    <input type="file" name="image" class="form-control" >
                                </div>
                                <div class="form-group">
                                    <label>Publish</label>
                                    <input type="checkbox" name="status" checked data-bootstrap-switch data-off-color="danger" data-on-color="success">
                                </div>
                            </div>

                            <div class="card-footer">
                                <button class="btn btn-success" type="submit">Save Changes</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
<style>
    .preview-container {
        position: relative;
        display: inline-block;
        margin: 5px;
    }
</style>