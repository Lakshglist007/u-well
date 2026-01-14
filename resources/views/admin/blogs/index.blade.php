@extends('admin.layout')

@section('title', 'Manage Blogs')
@section('page-title', 'Manage Blogs')

@section('styles')
<style>
    .card {
        border: none;
        border-radius: 15px;
        box-shadow: 0 0 20px rgba(0,0,0,0.1);
        background: white;
    }
    .btn-primary {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border: none;
    }
    .btn-primary:hover {
        background: linear-gradient(135deg, #764ba2 0%, #667eea 100%);
    }
    .table-hover tbody tr:hover {
        background-color: #f0f0f0;
    }
    .blog-image {
        width: 80px;
        height: 80px;
        object-fit: cover;
        border-radius: 8px;
    }
    .description-preview {
        max-width: 300px;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }
</style>
@endsection

@section('content')
<div class="card">
    <div class="card-header bg-white py-3">
        <div class="row align-items-center">
            <div class="col">
                <h4 class="mb-0"><i class="fas fa-blog"></i> Manage Blogs</h4>
            </div>
            <div class="col-auto">
                <a href="{{ route('admin.blogs.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Add New Blog
                </a>
            </div>
        </div>
    </div>
    <div class="card-body">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if($blogs->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Image</th>
                            <th>Heading</th>
                            <th>Description</th>
                            <th>Created At</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($blogs as $blog)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>
                                    <div class="position-relative">
                                        @if($blog->video_url)
                                            @php
                                                preg_match('/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/', $blog->video_url, $matches);
                                                $videoId = $matches[1] ?? null;
                                            @endphp
                                            @if($videoId)
                                                <img src="https://img.youtube.com/vi/{{ $videoId }}/mqdefault.jpg" alt="{{ $blog->heading }}" class="blog-image">
                                                <div class="position-absolute top-50 start-50 translate-middle">
                                                    <i class="fab fa-youtube text-danger" style="font-size: 32px; text-shadow: 0 0 10px rgba(0,0,0,0.5);"></i>
                                                </div>
                                            @else
                                                <div class="blog-image bg-secondary d-flex align-items-center justify-content-center text-white">
                                                    <i class="fas fa-image fa-2x"></i>
                                                </div>
                                            @endif
                                        @elseif($blog->image)
                                            <img src="{{ asset($blog->image) }}" alt="{{ $blog->heading }}" class="blog-image">
                                        @else
                                            <div class="blog-image bg-secondary d-flex align-items-center justify-content-center text-white">
                                                <i class="fas fa-image fa-2x"></i>
                                            </div>
                                        @endif
                                    </div>
                                </td>
                                <td><strong>{{ $blog->heading }}</strong></td>
                                <td>
                                    <div class="description-preview">
                                        {!! strip_tags($blog->description) !!}
                                    </div>
                                </td>
                                <td>{{ $blog->created_at->format('M d, Y') }}</td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('admin.blogs.show', $blog->id) }}" class="btn btn-sm btn-info" title="View">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('admin.blogs.edit', $blog->id) }}" class="btn btn-sm btn-warning" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('admin.blogs.destroy', $blog->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this blog?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" title="Delete">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="d-flex justify-content-center mt-4">
                {{ $blogs->links() }}
            </div>
        @else
            <div class="text-center py-5">
                <i class="fas fa-blog fa-4x text-muted mb-3"></i>
                <h5 class="text-muted">No blogs found</h5>
                <p class="text-muted">Start by creating your first blog post!</p>
                <a href="{{ route('admin.blogs.create') }}" class="btn btn-primary mt-3">
                    <i class="fas fa-plus"></i> Create Blog
                </a>
            </div>
        @endif
    </div>
</div>
@endsection