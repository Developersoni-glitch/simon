 {{-- <div class="container ptb-100">
        <div class="row align-items-end mb-30">
            <div class="col-xxl-5 col-xl-6 col-lg-7 col-md-8">
                <div class="section-title-one ">
                    <span>Our Blog</span>
                    <h2>Upgrade Your Knowledge With Our Blog Post & Content</h2>
                </div>
            </div>
            <div class="col-xxl-7 col-xl-6 col-lg-5 col-md-4 text-md-end sm-none">
                <a href="#" class="btn-one">View All Blog Post</a>
            </div>
        </div>
        <div class="row justify-content-center">
            <div class="col-xl-4 col-lg-6 col-md-6" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="200">
                <div class="blog-card-one">
                    <div class="blog-card-img">
                        <img src="frontend/simon/assets/img/blog/blog-1.webp" alt="Image">
                    </div>
                    <div class="blog-card-info">
                        <ul class="blog-metainfo list-style">
                            <li><i class="ri-user-3-line"></i><a href="posts-by-date.html">By Admin</a></li>
                            <li><i class="ri-chat-3-line"></i>No Comment</li>
                        </ul>
                        <div class="blog-title">
                            <a href="posts-by-date.html" class="blog-date"><span>25</span>Mar</a>
                            <h3><a href="blog-details-left-sidebar.html">Identifying And Treating Pain From Nerve
                                    Tension</a></h3>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-4 col-lg-6 col-md-6" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="300">
                <div class="blog-card-one">
                    <div class="blog-card-img">
                        <img src="frontend/simon/assets/img/blog/blog-2.webp" alt="Image">
                    </div>
                    <div class="blog-card-info">
                        <ul class="blog-metainfo list-style">
                            <li><i class="ri-user-3-line"></i><a href="posts-by-date.html">By Admin</a></li>
                            <li><i class="ri-chat-3-line"></i>3 Comments</li>
                        </ul>
                        <div class="blog-title">
                            <a href="posts-by-date.html" class="blog-date"><span>22</span>Mar</a>
                            <h3><a href="blog-details-left-sidebar.html">Therapy Found Effective For Carpal Syndrome</a>
                            </h3>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-4 col-lg-6 col-md-6" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="400">
                <div class="blog-card-one">
                    <div class="blog-card-img">
                        <img src="frontend/simon/assets/img/blog/blog-3.webp" alt="Image">
                    </div>
                    <div class="blog-card-info">
                        <ul class="blog-metainfo list-style">
                            <li><i class="ri-user-3-line"></i><a href="posts-by-date.html">By Admin</a></li>
                            <li><i class="ri-chat-3-line"></i>1 Comment</li>
                        </ul>
                        <div class="blog-title">
                            <a href="posts-by-date.html" class="blog-date"><span>10</span>Mar</a>
                            <h3><a href="blog-details-left-sidebar.html">How Physiotherapists Help Sports Energy
                                    Recovery</a></h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="text-center d-md-none">
            <a href="blog-left-sidebar.html" class="btn-one">View All Blog Post</a>
        </div>
    </div> --}}



    {{-- <div class="container ptb-100">

    <div class="row align-items-end mb-30">
        <div class="col-xxl-5 col-xl-6 col-lg-7 col-md-8">
            <div class="section-title-one">
                <span>Our Blog</span>
                <h2>Upgrade Your Knowledge With Our Blog Post & Content</h2>
            </div>
        </div>

        <div class="col-xxl-7 col-xl-6 col-lg-5 col-md-4 text-md-end sm-none">
            <a href="{{ url('/blogs') }}" class="btn-one">
                View All Blog Post
            </a>
        </div>
    </div>

    <div class="row justify-content-center">

        @foreach($blogs->take(3) as $blog)

        <div class="col-xl-4 col-lg-6 col-md-6"
             data-aos="fade-up"
             data-aos-duration="1000">

            <div class="blog-card-one">

                <div class="blog-card-img">
                    <img src="{{ asset('uploads/blog/'.$blog->image) }}"
                         alt="{{ $blog->image_alt }}">
                </div>

                <div class="blog-card-info">

                    <ul class="blog-metainfo list-style">
                        <li>
                            <i class="ri-user-3-line"></i>
                            <a href="#">By Admin</a>
                        </li>

                        <li>
                            <i class="ri-calendar-line"></i>
                            {{ date('d M Y', strtotime($blog->created_at)) }}
                        </li>
                    </ul>

                    <div class="blog-title">

                        <a href="{{ url('blog/'.$blog->slug) }}"
                           class="blog-date">
                            <span>{{ date('d', strtotime($blog->created_at)) }}</span>
                            {{ date('M', strtotime($blog->created_at)) }}
                        </a>

                        <h3>
                            <a href="{{ url('blog/'.$blog->slug) }}">
                                {{ \Illuminate\Support\Str::limit($blog->title, 60) }}
                            </a>
                        </h3>

                    </div>

                </div>

            </div>

        </div>

        @endforeach

    </div>

    <div class="text-center d-md-none">
        <a href="{{ url('/blogs') }}" class="btn-one">
            View All Blog Post
        </a>
    </div>

</div> --}}



<div class="container ptb-100">
    <div class="row align-items-end mb-30">
        <div class="col-xxl-5 col-xl-6 col-lg-7 col-md-8">
            <div class="section-title-one ">
                <span>Our Blog</span>
                <h2>Upgrade Your Knowledge With Our Blog Post & Content</h2>
            </div>
        </div>
        <div class="col-xxl-7 col-xl-6 col-lg-5 col-md-4 text-md-end sm-none">
            <a href="{{ url('blogs') }}" class="btn-one">View All Blog Post</a>
        </div>
    </div>

    <div class="row justify-content-center">

        @foreach($blogs as $blog)

        <div class="col-xl-4 col-lg-6 col-md-6"
             data-aos="fade-up"
             data-aos-duration="1000">

            <div class="blog-card-one">

                <div class="blog-card-img">
                    <img src="{{ asset('uploads/blog/'.$blog->image) }}"
                         alt="{{ $blog->image_alt }}">
                </div>

                <div class="blog-card-info">

                    <ul class="blog-metainfo list-style">
                        <li>
                            <i class="ri-user-3-line"></i>
                            <a href="#">By Admin</a>
                        </li>

                        <li>
                            <i class="ri-calendar-line"></i>
                            {{ date('d M Y', strtotime($blog->created_at)) }}
                        </li>
                    </ul>

                    <div class="blog-title">
      

                        <a href="{{ url('blogs/'.$blog->slug) }}"
                           class="blog-date">
                            <span>{{ date('d', strtotime($blog->created_at)) }}</span>
                            {{ date('M', strtotime($blog->created_at)) }}
                        </a>

                        <h3>
                            <a href="{{ url('blogs/'.$blog->slug) }}">
                                {{ \Illuminate\Support\Str::limit($blog->title, 60) }}
                            </a>
                        </h3> 
    

                    </div>

                </div>

            </div>

        </div>

        @endforeach

    </div>

    <div class="text-center d-md-none">
        <a href="{{ url('blogs') }}" class="btn-one">View All Blog Post</a>
    </div>
</div>