@extends('setting::layouts.master')

@section('title', 'News')

@section('third_party_stylesheets')
<link rel="stylesheet" href="https://cdn.datatables.net/1.10.25/css/dataTables.bootstrap4.min.css">
@endsection

@section('content')
<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>News</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                        <li class="breadcrumb-item active">News</li>
                    </ol>
                </div>
            </div>

            <div class="row">
                <div class="col-12">
                    <div class="card">

                        <!-- Header with Create Button -->
                        <div class="card-header">
                            <h3 class="card-title float-right">
                                <a class="btn btn-primary" data-toggle="modal" data-target="#newsCreate">
                                    <i class="fa fa-plus"></i> Create
                                </a>
                            </h3>

                            <!-- Create Modal -->
                            <div class="modal fade" id="newsCreate" tabindex="-1">
                                <div class="modal-dialog modal-lg">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Create News</h5>
                                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                                        </div>
                                        <div class="modal-body">
                                            <form action="{{ route('updates.store') }}" method="POST" enctype="multipart/form-data">
                                                @csrf
                                                <div class="form-row">
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label for="type">Type</label>
                                                            <input type="text" name="type" class="form-control" required>
                                                        </div>
                                                    </div>

                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label for="title">Title</label>
                                                            <input type="text" name="title" class="form-control" required>
                                                        </div>
                                                    </div>

                                                    <!-- Icon Upload -->
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label for="icon">Icon (Image)</label>
                                                            <input type="file" name="icon" class="form-control" accept="image/*" onchange="showPreview(event, 'iconnew')">
                                                            <div class="preview mt-2">
                                                                <img id="previewiconnew" style="display:none; width:50px;">
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label for="image">Image</label>
                                                            <input type="file" name="image" class="form-control" accept="image/*" onchange="showPreview(event, 'new')">
                                                            <div class="preview mt-2">
                                                                <img id="previewnew" style="display:none; width:200px;">
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label for="video">Video URL</label>
                                                            <input type="text" name="video" class="form-control" placeholder="Enter video URL">
                                                        </div>
                                                    </div>

                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label for="video_description">Video Description</label>
                                                            <textarea name="video_description" class="form-control"></textarea>
                                                        </div>
                                                    </div>

                                                    <div class="col-md-12">
                                                        <div class="form-group">
                                                            <label for="short_description">Short Description</label>
                                                            <textarea name="short_description" class="form-control"></textarea>
                                                        </div>
                                                    </div>

                                                    <div class="col-md-12">
                                                        <div class="form-group">
                                                            <label for="description">Description</label>
                                                            <textarea name="description" class="form-control"></textarea>
                                                        </div>
                                                    </div>

                                                    <div class="col-md-12">
                                                        <div class="card card-secondary">
                                                            <div class="card-header">
                                                                <h3 class="card-title">Publish</h3>
                                                            </div>
                                                            <div class="card-body">
                                                                <input type="hidden" name="status" value="draft">
                                                                <input type="checkbox" name="status" value="published" checked data-bootstrap-switch data-off-color="danger" data-on-color="success">
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                                    <button type="submit" class="btn btn-primary">Save changes</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Table -->
                        <div class="card-body">
                            <table id="example1" class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>S.N</th>
                                        <th>Type</th>
                                        <th>Title</th>
                                        <th>Icon</th>
                                        <th>Image</th>
                                        <th>Video</th>
                                        <th>Status</th>
                                        <th class="text-center">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($news as $item)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $item->type }}</td>
                                        <td>{{ $item->title }}</td>
                                        <td>
                                            @if($item->icon)
                                            <img src="{{ asset('news/icons/'.$item->icon) }}" width="100">
                                            @else
                                            No Icon
                                            @endif
                                        </td>
                                        <td>
                                            @if($item->image)
                                            <img src="{{ asset('news/'.$item->image) }}" width="100">
                                            @else
                                            No Image
                                            @endif
                                        </td>
                                        <td>
                                            @if($item->video)
                                            <div style="width:200px; height:120px; overflow:hidden;">
                                                <iframe src="{{ $item->video }}"
                                                    width="100%"
                                                    height="100%"
                                                    frameborder="0"
                                                    allowfullscreen>
                                                </iframe>
                                            </div>
                                            @else
                                            No Video
                                            @endif
                                        </td>


                                        <td>
                                            @if ($item->status == 'published')
                                            <span class="badge bg-success">Published</span>
                                            @else
                                            <span class="badge bg-danger">Draft</span>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            <a data-toggle="modal" data-target="#newsEdit{{ $item->id }}" class="btn btn-primary btn-sm"><i class="fa fa-edit"></i></a>
                                            <form action="{{ route('updates.destroy', $item->id) }}" method="POST" class="d-inline">
                                                @csrf @method('DELETE')
                                                <button onclick="return confirm('Are you sure?')" class="btn btn-danger btn-sm"><i class="fa fa-trash"></i></button>
                                            </form>
                                        </td>
                                    </tr>

                                    <!-- Edit Modal -->
                                    <div class="modal fade" id="newsEdit{{ $item->id }}" tabindex="-1">
                                        <div class="modal-dialog modal-lg">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">Edit News</h5>
                                                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                                                </div>
                                                <div class="modal-body">
                                                    <form action="{{ route('updates.update', $item->id) }}" method="POST" enctype="multipart/form-data">
                                                        @csrf @method('PUT')
                                                        <div class="form-row">
                                                            <div class="col-md-6">
                                                                <div class="form-group">
                                                                    <label for="type">Type</label>
                                                                    <input type="text" name="type" class="form-control" value="{{ $item->type }}">
                                                                </div>
                                                            </div>

                                                            <div class="col-md-6">
                                                                <div class="form-group">
                                                                    <label for="title">Title</label>
                                                                    <input type="text" name="title" class="form-control" value="{{ $item->title }}">
                                                                </div>
                                                            </div>

                                                            <!-- Edit Icon Upload -->
                                                            <div class="col-md-6">
                                                                <div class="form-group">
                                                                    <label for="icon">Icon (Image)</label>
                                                                    <input type="file" name="icon" class="form-control" accept="image/*" onchange="showPreview(event, 'icon{{ $item->id }}')">
                                                                    <div class="mt-2">
                                                                        @if($item->icon)
                                                                        <img id="previewicon{{ $item->id }}" src="{{ asset('news/icons/'.$item->icon) }}" width="50">
                                                                        @else
                                                                        <img id="previewicon{{ $item->id }}" style="display:none; width:50px;">
                                                                        @endif
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div class="col-md-6">
                                                                <div class="form-group">
                                                                    <label for="image">Image</label>
                                                                    <input type="file" name="image" class="form-control" onchange="showPreview(event, {{ $item->id }})">
                                                                    <div class="mt-2">
                                                                        <img id="preview{{ $item->id }}" src="{{ asset('news/'.$item->image) }}" width="200">
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div class="col-md-6">
                                                                <div class="form-group">
                                                                    <label for="video">Video URL</label>
                                                                    <input type="text" name="video" class="form-control" value="{{ $item->video }}">
                                                                </div>
                                                            </div>

                                                            <div class="col-md-6">
                                                                <div class="form-group">
                                                                    <label for="video_description">Video Description</label>
                                                                    <textarea name="video_description" class="form-control">{{ $item->video_description }}</textarea>
                                                                </div>
                                                            </div>

                                                            <div class="col-md-12">
                                                                <div class="form-group">
                                                                    <label for="short_description">Short Description</label>
                                                                    <textarea name="short_description" class="form-control">{{ $item->short_description }}</textarea>
                                                                </div>
                                                            </div>

                                                            <div class="col-md-12">
                                                                <div class="form-group">
                                                                    <label for="description">Description</label>
                                                                    <textarea name="description" class="form-control">{{ $item->description }}</textarea>
                                                                </div>
                                                            </div>

                                                            <div class="col-md-12">
                                                                <div class="card card-secondary">
                                                                    <div class="card-header">
                                                                        <h3 class="card-title">Publish</h3>
                                                                    </div>
                                                                    <div class="card-body">
                                                                        <input type="hidden" name="status" value="draft">
                                                                        <input type="checkbox" name="status" value="published" {{ $item->status == 'published' ? 'checked' : '' }} data-bootstrap-switch>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                                            <button type="submit" class="btn btn-primary">Save changes</button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<script>
    function showPreview(event, id) {
        let reader = new FileReader();
        reader.onload = function() {
            let output = document.getElementById('preview' + id);
            if (output) {
                output.src = reader.result;
                output.style.display = 'block';
            }
        };
        reader.readAsDataURL(event.target.files[0]);
    }
</script>
@endsection
<style>
    .preview-container {
        position: relative;
        display: inline-block;
        margin: 5px;
    }
</style>