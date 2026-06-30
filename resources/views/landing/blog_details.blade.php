@extends('frontend.layouts.app')

{{-- @section('title', $blog->title) --}}
@section('title', $blog->meta_title ?: $blog->title)
@section('meta_description', $blog->meta_description)

@section('content')

<style>
    .blog-details-section{
        background:#f8f9fa;
    }

    .blog-main-card{
        background:#fff;
        border-radius:20px;
        overflow:hidden;
        box-shadow:0 10px 40px rgba(0,0,0,0.08);
    }

    .blog-image{
        overflow:hidden;
    }

    .blog-image img{
        width:100%;
        height:500px;
        object-fit:cover;
        transition:0.5s;
    }

    .blog-image:hover img{
        transform:scale(1.05);
    }

    .blog-content{
        padding:40px;
    }

    .blog-title{
        font-size:38px;
        font-weight:800;
        line-height:55px;
        margin-bottom:20px;
        color:#111;
    }

    .blog-meta{
        display:flex;
        gap:20px;
        flex-wrap:wrap;
        margin-bottom:30px;
        color:#777;
        font-size:15px;
    }

    .blog-meta i{
        color:#ff6600;
        margin-right:6px;
    }

    .blog-description{
        font-size:17px;
        line-height:34px;
        color:#555;
    }

    .blog-description p{
        margin-bottom:20px;
    }

    .blog-description img{
        max-width:100%;
        border-radius:12px;
        margin:20px 0;
    }

    .blog-description h2,
    .blog-description h3,
    .blog-description h4{
        margin-top:25px;
        margin-bottom:15px;
        font-weight:700;
        color:#111;
    }

    .back-btn{
        display:inline-block;
        padding:12px 28px;
        background:#000;
        color:#fff;
        border-radius:50px;
        text-decoration:none;
        margin-top:40px;
        transition:0.3s;
        font-weight:600;
    }

    .back-btn:hover{
        background:#ff6600;
        color:#fff;
    }

    /* Sidebar */

    .sidebar-box{
        background:#fff;
        border-radius:20px;
        padding:25px;
        box-shadow:0 10px 35px rgba(0,0,0,0.08);
        margin-bottom:30px;
    }

    .sidebar-title{
        font-size:24px;
        font-weight:700;
        margin-bottom:25px;
        position:relative;
        padding-bottom:10px;
    }

    .sidebar-title:after{
        content:'';
        width:60px;
        height:3px;
        background:#ff6600;
        position:absolute;
        left:0;
        bottom:0;
    }

    .recent-blog{
        display:flex;
        gap:15px;
        margin-bottom:20px;
        align-items:center;
    }

    .recent-blog:last-child{
        margin-bottom:0;
    }

    .recent-blog img{
        width:90px;
        height:90px;
        object-fit:cover;
        border-radius:12px;
    }

    .recent-blog h5{
        font-size:16px;
        line-height:25px;
        margin-bottom:8px;
        font-weight:600;
    }

    .recent-blog h5 a{
        color:#111;
        text-decoration:none;
        transition:0.3s;
    }

    .recent-blog h5 a:hover{
        color:#ff6600;
    }

    .recent-blog span{
        font-size:13px;
        color:#777;
    }

    
.blog-details-section{
    background:#f8f9fa;
    padding-top:130px !important;
}

    @media(max-width:768px){

        .blog-image img{
            height:280px;
        }

        .blog-content{
            padding:25px;
        }

        .blog-title{
            font-size:28px;
            line-height:42px;
        }

        .blog-description{
            font-size:16px;
            line-height:30px;
        }

        .recent-blog{
            flex-direction:column;
            align-items:flex-start;
        }

        .recent-blog img{
            width:100%;
            height:180px;
        }
    }
</style>

 

<!-- Blog Details -->
<section class="blog-details-section py-5">

    <div class="container">

        <div class="row">

            <!-- Left Content -->
            <div class="col-lg-8 mb-4">

                <div class="blog-main-card">

                    <!-- Blog Image -->
                    <div class="blog-image">

                        <img src="{{ asset('uploads/blog/' . $blog->image) }}"
                            alt="{{ $blog->title }}">

                    </div>

                    <!-- Blog Content -->
                    <div class="blog-content">

                        <!-- Blog Meta -->
                        <div class="blog-meta">

                            <span>
                                <i class="fa fa-calendar"></i>
                                {{ date('d M Y', strtotime($blog->created_at)) }}
                            </span>

                            <span>
                                <i class="fa fa-user"></i>
                                Admin
                            </span>

                        </div>

                        <!-- Blog Title -->
                        <h1 class="blog-title">
                            {{ $blog->title }}
                        </h1>

                        <!-- Blog Description -->
                        <div class="blog-description">
                            {!! $blog->description !!}
                        </div>

                        <!-- Back Button -->
                        <a href="{{ url('/blogs') }}"
                            class="back-btn">
                            ← Back To Blogs
                        </a>

                    </div>

                </div>

            </div>

            <!-- Right Sidebar -->
            <div class="col-lg-4">

                <!-- Recent Blogs -->
                <div class="sidebar-box">

                    <h3 class="sidebar-title">
                        Recent Blogs
                    </h3>

                    @foreach($recentBlogs as $recent)

                        <div class="recent-blog">

                            <img src="{{ asset('uploads/blog/' . $recent->image) }}"
                                alt="{{ $recent->title }}">

                            <div>

                                <h5>
                                    <a href="{{ url('blogs/' . $recent->slug) }}">
                                        {{ \Illuminate\Support\Str::limit($recent->title, 45) }}
                                    </a>
                                </h5>

                                <span>
                                    <i class="fa fa-calendar"></i>
                                    {{ date('d M Y', strtotime($recent->created_at)) }}
                                </span>

                            </div>

                        </div>

                    @endforeach

                </div>

            </div>

        </div>

    </div>

</section>

@endsection