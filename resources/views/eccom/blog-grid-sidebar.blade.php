@include('eccom.layout.navbar')

<div class="breadcrumbs">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 col-md-6 col-12">
                <div class="breadcrumbs-content">
                    <h1 class="page-title">Blog Grid Sidebar</h1>
                </div>
            </div>
            <div class="col-lg-6 col-md-6 col-12">
                <ul class="breadcrumb-nav">
                    <li><a href="{{ route('home') }}"><i class="lni lni-home"></i>
                            Home</a></li>
                    <li><a href="{{ route('blog') }}">Blog</a></li>
                    <li>Blog Grid Sidebar</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<section class="section blog-section blog-list">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 col-md-12 col-12">
                <div class="row">
                    <div class="col-lg-6 col-md-6 col-12">

                        <div class="single-blog">
                            <div class="blog-img">
                                <a href="{{ route('blog-grid-sidebar') }}">
                                    <img src="{{ asset('eccom') }}/images/blog/blog-1.jpg" alt="#">
                                </a>
                            </div>
                            <div class="blog-content">
                                <a class="category" href="javascript:void(0)">eCommerce</a>
                                <h4>
                                    <a href="{{ route('blog-single-sidebar') }}">What information is
                                        needed for shipping?</a>
                                </h4>
                                <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit,
                                    sed do eiusmod tempor
                                    incididunt.</p>
                                <div class="button">
                                    <a href="javascript:void(0)" class="btn">Read More</a>
                                </div>
                            </div>
                        </div>

                    </div>
                    <div class="col-lg-6 col-md-6 col-12">

                        <div class="single-blog">
                            <div class="blog-img">
                                <a href="{{ route('blog-single-sidebar') }}">
                                    <img src="{{ asset('eccom') }}/images/blog/blog-2.jpg" alt="#">
                                </a>
                            </div>
                            <div class="blog-content">
                                <a class="category" href="javascript:void(0)">Gaming</a>
                                <h4>
                                    <a href="{{ route('blog-single-sidebar') }}">Interesting fact about
                                        gaming consoles</a>
                                </h4>
                                <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit,
                                    sed do eiusmod tempor
                                    incididunt.</p>
                                <div class="button">
                                    <a href="javascript:void(0)" class="btn">Read More</a>
                                </div>
                            </div>
                        </div>

                    </div>
                    <div class="col-lg-6 col-md-6 col-12">

                        <div class="single-blog">
                            <div class="blog-img">
                                <a href="{{ route('blog-single-sidebar') }}">
                                    <img src="{{ asset('eccom') }}/images/blog/blog-3.jpg" alt="#">
                                </a>
                            </div>
                            <div class="blog-content">
                                <a class="category" href="javascript:void(0)">Electronic</a>
                                <h4>
                                    <a href="{{ route('blog-single-sidebar') }}">Electronics,
                                        instrumentation & control
                                        engineering
                                    </a>
                                </h4>
                                <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit,
                                    sed do eiusmod tempor
                                    incididunt.</p>
                                <div class="button">
                                    <a href="javascript:void(0)" class="btn">Read More</a>
                                </div>
                            </div>
                        </div>

                    </div>
                    <div class="col-lg-6 col-md-6 col-12">

                        <div class="single-blog">
                            <div class="blog-img">
                                <a href="{{ route('blog-single-sidebar') }}">
                                    <img src="{{ asset('eccom') }}/images/blog/blog-1.jpg" alt="#">
                                </a>
                            </div>
                            <div class="blog-content">
                                <a class="category" href="javascript:void(0)">eCommerce</a>
                                <h4>
                                    <a href="{{ route('blog-single-sidebar') }}">What information is
                                        needed for shipping?</a>
                                </h4>
                                <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit,
                                    sed do eiusmod tempor
                                    incididunt.</p>
                                <div class="button">
                                    <a href="javascript:void(0)" class="btn">Read More</a>
                                </div>
                            </div>
                        </div>

                    </div>
                    <div class="col-lg-6 col-md-6 col-12">

                        <div class="single-blog">
                            <div class="blog-img">
                                <a href="{{ route('blog-single-sidebar') }}">
                                    <img src="{{ asset('eccom') }}/images/blog/blog-2.jpg" alt="#">
                                </a>
                            </div>
                            <div class="blog-content">
                                <a class="category" href="javascript:void(0)">Gaming</a>
                                <h4>
                                    <a href="{{ route('blog-single-sidebar') }}">Interesting fact about
                                        gaming consoles</a>
                                </h4>
                                <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit,
                                    sed do eiusmod tempor
                                    incididunt.</p>
                                <div class="button">
                                    <a href="javascript:void(0)" class="btn">Read More</a>
                                </div>
                            </div>
                        </div>

                    </div>
                    <div class="col-lg-6 col-md-6 col-12">

                        <div class="single-blog">
                            <div class="blog-img">
                                <a href="{{ route('blog-single-sidebar') }}">
                                    <img src="{{ asset('eccom') }}/images/blog/blog-3.jpg" alt="#">
                                </a>
                            </div>
                            <div class="blog-content">
                                <a class="category" href="javascript:void(0)">Electronic</a>
                                <h4>
                                    <a href="{{ route('blog-single-sidebar') }}">Electronics,
                                        instrumentation & control
                                        engineering
                                    </a>
                                </h4>
                                <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit,
                                    sed do eiusmod tempor
                                    incididunt.</p>
                                <div class="button">
                                    <a href="javascript:void(0)" class="btn">Read More</a>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>

                <div class="pagination left blog-grid-page">
                    <ul class="pagination-list">
                        <li><a href="javascript:void(0)">Prev</a></li>
                        <li class="active"><a href="javascript:void(0)">2</a></li>
                        <li><a href="javascript:void(0)">3</a></li>
                        <li><a href="javascript:void(0)">4</a></li>
                        <li><a href="javascript:void(0)">Next</a></li>
                    </ul>
                </div>

            </div>
            <aside class="col-lg-4 col-md-12 col-12">
                <div class="sidebar blog-grid-page">

                    <div class="widget search-widget">
                        <h5 class="widget-title">Search This Site</h5>
                        <form action="#">
                            <input type="text" placeholder="Search Here...">
                            <button type="submit"><i class="lni lni-search-alt"></i></button>
                        </form>
                    </div>

                    <div class="widget popular-feeds">
                        <h5 class="widget-title">Featured Posts</h5>
                        <div class="popular-feed-loop">
                            <div class="single-popular-feed">
                                <div class="feed-desc">
                                    <a class="feed-img" href="{{ route('blog-single-sidebar') }}">
                                        <img src="{{ asset('eccom') }}/images/blog/blog-sidebar-1.jpg"
                                            alt="#">
                                    </a>
                                    <h6 class="post-title"><a href="{{ route('blog-single-sidebar') }}">What
                                            information is
                                            needed for shipping?</a></h6>
                                    <span class="time"><i class="lni lni-calendar"></i> 05th
                                        Nov 2023</span>
                                </div>
                            </div>
                            <div class="single-popular-feed">
                                <div class="feed-desc">
                                    <a class="feed-img" href="{{ route('blog-single-sidebar') }}">
                                        <img src="{{ asset('eccom') }}/images/blog/blog-sidebar-2.jpg"
                                            alt="#">
                                    </a>
                                    <h6 class="post-title"><a href="{{ route('blog-single-sidebar') }}">Interesting
                                            fact
                                            about
                                            gaming consoles</a></h6>
                                    <span class="time"><i class="lni lni-calendar"></i> 24th
                                        March 2023</span>
                                </div>
                            </div>
                            <div class="single-popular-feed">
                                <div class="feed-desc">
                                    <a class="feed-img" href="{{ route('blog-single-sidebar') }}">
                                        <img src="{{ asset('eccom') }}/images/blog/blog-sidebar-3.jpg"
                                            alt="#">
                                    </a>
                                    <h6 class="post-title"><a href="{{ route('blog-single-sidebar') }}">Electronics,
                                            instrumentation & control engineering </a></h6>
                                    <span class="time"><i class="lni lni-calendar"></i> 30th
                                        Jan 2023</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="widget categories-widget">
                        <h5 class="widget-title">Top Categories</h5>
                        <ul class="custom">
                            <li>
                                <a href="{{ route('blog-category', ['category' => 'editor-choice']) }}">Editor's
                                    Choice</a><span>(24)</span>
                            </li>
                            <li>
                                <a
                                    href="{{ route('blog-category', ['category' => 'electronics']) }}">Electronics</a><span>(12)</span>
                            </li>
                            <li>
                                <a href="{{ route('blog-category', ['category' => 'industrial-design']) }}">Industrial
                                    Design</a><span>(5)</span>
                            </li>
                            <li>
                                <a href="{{ route('blog-category', ['category' => 'secure-payments']) }}">Secure
                                    Payments
                                    Online</a><span>(15)</span>
                            </li>
                            <li>
                                <a href="{{ route('blog-category', ['category' => 'online-shopping']) }}">Online
                                    Shopping</a><span>(7)</span>
                            </li>
                        </ul>
                    </div>

                    <div class="widget popular-tag-widget">
                        <h5 class="widget-title">Popular Tags</h5>
                        <div class="tags">
                            <a href="{{ route('blog-tag', ['tag' => 'electronics']) }}">#electronics</a>
                            <a href="{{ route('blog-tag', ['tag' => 'cpu']) }}">#cpu</a>
                            <a href="{{ route('blog-tag', ['tag' => 'gadgets']) }}">#gadgets</a>
                            <a href="{{ route('blog-tag', ['tag' => 'wearables']) }}">#wearables</a>
                            <a href="{{ route('blog-tag', ['tag' => 'smartphones']) }}">#smartphones</a>
                        </div>
                    </div>

                </div>
            </aside>
        </div>
    </div>
</section>
@include('eccom.layout.footer')
