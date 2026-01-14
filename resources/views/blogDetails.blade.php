@extends('components')

@section('content')

    <!-- Breadcrumb Hero Section -->
    <section class="breadcrumb-hero position-relative" style="margin-top: 120px; background-image: url('{{ asset('frontend/img/hero-background.png') }}'); background-size: cover; background-position: center; background-repeat: no-repeat; padding: 60px 0;">
        <div class="hero-overlay position-absolute top-0 start-0 w-100 h-100" ></div>
        <div class="container position-relative">
            <div class="row">
                <div class="col-12 text-center">
                    <!-- Page Title -->
                    <h1 class="display-4 fw-bold text-white mb-0">Blog Detail</h1>
                </div>
            </div>
        </div>
    </section>

    <!-- Blog Detail Content -->
    <main class="blog-detail-main" style="padding-top: 60px;">
        <div class="container">
            <div class="row">
                <div class="col-lg-8">
                    
                    <!-- Blog Header -->
                    <div class="blog-header mb-5">
                        <h1 class="blog-title display-4 fw-bold text-primary mb-4">{{ $blog->heading }}</h1>
                        
                        <div class="blog-meta d-flex align-items-center mb-4">
                            <div class="author-info d-flex align-items-center me-4">
                                <img src="{{ asset('frontend/img/profile-icon.png') }}" alt="Author" class="author-avatar rounded-circle me-2" style="width: 40px; height: 40px;">
                            </div>
                            <div class="blog-date text-muted">
                                <i class="bi bi-calendar3 me-1"></i>
                                {{ $blog->created_at->format('F d, Y') }}
                            </div>
                        </div>
                        
                        <div class="blog-featured-image mb-5">
                            @if($blog->video_url)
                                @php
                                    // Extract YouTube video ID from URL
                                    preg_match('/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/', $blog->video_url, $matches);
                                    $videoId = $matches[1] ?? null;
                                @endphp
                                @if($videoId)
                                    <div class="ratio ratio-16x9 rounded-3 shadow">
                                        <iframe src="https://www.youtube.com/embed/{{ $videoId }}" 
                                                title="{{ $blog->heading }}" 
                                                frameborder="0" 
                                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                                                allowfullscreen>
                                        </iframe>
                                    </div>
                                @else
                                    <img src="{{ asset($blog->image) }}" alt="{{ $blog->heading }}" class="img-fluid rounded-3 shadow">
                                @endif
                            @else
                                <img src="{{ asset($blog->image) }}" alt="{{ $blog->heading }}" class="img-fluid rounded-3 shadow">
                            @endif
                        </div>
                    </div>
                    
                    <!-- Blog Content -->
                    <div class="blog-content">
                        <div class="blog-intro mb-4">
                            {!! $blog->description !!}
                        </div>
                    </div>
                </div>
                
                <!-- Sidebar -->
                <div class="col-lg-4">
                    <div class="sidebar">
                        <!-- Recent Posts Widget -->
                        <div class="widget recent-posts-widget">
                            <h3 class="widget-title h5 fw-bold text-dark mb-4">Recent Posts</h3>
                            <div class="recent-posts" style="max-height: 500px; overflow-y: auto; padding-right: 10px;">
                                @forelse($recentPosts as $recentPost)
                                <div class="recent-post-item d-flex mb-3 pb-3 border-bottom">
                                    <div class="recent-post-image me-3">
                                        @if($recentPost->video_url)
                                            @php
                                                // Extract YouTube video ID from URL
                                                preg_match('/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/', $recentPost->video_url, $matches);
                                                $videoId = $matches[1] ?? null;
                                            @endphp
                                            @if($videoId)
                                                <img src="https://img.youtube.com/vi/{{ $videoId }}/mqdefault.jpg" alt="{{ $recentPost->heading }}" class="img-fluid rounded" style="width: 80px; height: 60px; object-fit: cover;">
                                            @else
                                                <img src="{{ asset('frontend/img/blg-1.jpg') }}" alt="{{ $recentPost->heading }}" class="img-fluid rounded" style="width: 80px; height: 60px; object-fit: cover;">
                                            @endif
                                        @elseif($recentPost->image)
                                            <img src="{{ asset($recentPost->image) }}" alt="{{ $recentPost->heading }}" class="img-fluid rounded" style="width: 80px; height: 60px; object-fit: cover;">
                                        @else
                                            <img src="{{ asset('frontend/img/blg-1.jpg') }}" alt="{{ $recentPost->heading }}" class="img-fluid rounded" style="width: 80px; height: 60px; object-fit: cover;">
                                        @endif
                                    </div>
                                    <div class="recent-post-content">
                                        <h6 class="recent-post-title mb-1">
                                            <a href="{{ route('blogs.view', $recentPost->id) }}" class="text-decoration-none text-dark">{{ Str::limit($recentPost->heading, 50) }}</a>
                                        </h6>
                                        <small class="text-muted">{{ $recentPost->created_at->format('F d, Y') }}</small>
                                    </div>
                                </div>
                                @empty
                                <p class="text-muted">No recent posts available.</p>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    
@endsection