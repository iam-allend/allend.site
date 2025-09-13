@extends('layouts.main')

@section('content')


    <!-- content -->
    <div class="art-content">

        <!-- curtain -->
        <div class="art-curtain"></div>

        <!-- top background -->
        <div class="art-top-bg" style="background-image: url(img/bg.jpg)">
        <!-- overlay -->
        <div class="art-top-bg-overlay"></div>
        <!-- overlay end -->
        </div>
        <!-- top background end -->

        <!-- swup container -->
        <div class="transition-fade" id="swup">

        <!-- scroll frame -->
        <div id="scrollbar" class="art-scroll-frame">

            <!-- container -->
            <div class="container-fluid">

            <!-- row -->
            <div class="row p-30-0">

                <!-- col -->
                <div class="col-lg-12">

                <!-- section title -->
                <div class="art-section-title">
                    <!-- title frame -->
                    <div class="art-title-frame">
                    <!-- title -->
                    <h4>My Portfolio Site</h4>
                    </div>
                    <!-- title frame end -->
                    <!-- right frame -->
                    <div class="art-right-frame">
                    <div class="art-project-category">web app</div>
                    </div>
                    <!-- right frame end -->
                </div>
                <!-- section title end -->

                </div>
                <!-- col end -->

                <!-- col -->
                <div class="col-lg-12">

                <!-- slider container -->
                <div class="swiper-container art-works-slider" style="overflow: visible">
                    <!-- slider wrapper -->
                    <div class="swiper-wrapper">
                    <!-- slide -->
                    <div class="swiper-slide">
                        <!-- item frame -->
                        <a data-fancybox="gallery" href="img/works/original-size/portfolio1.jpg"
                        class="art-a art-portfolio-item-frame art-horizontal">
                        <!-- img -->
                        <img src="img/works/thumbnail/portfolio1.jpg" alt="item">
                        <!-- zoom icon -->
                        <span class="art-item-hover"><i class="fas fa-expand"></i></span>
                        </a>
                        <!-- item end -->
                    </div>
                    <!-- slide end -->
                    <!-- slide -->
                    <div class="swiper-slide">
                        <!-- item frame -->
                        <a data-fancybox="gallery" href="img/works/original-size/portfolio2.jpg"
                        class="art-a art-portfolio-item-frame art-horizontal">
                        <!-- img -->
                        <img src="img/works/thumbnail/portfolio2.jpg" alt="item">
                        <!-- zoom icon -->
                        <span class="art-item-hover"><i class="fas fa-expand"></i></span>
                        </a>
                        <!-- item end -->
                    </div>
                    <!-- slide end -->
                    <!-- slide -->
                    <div class="swiper-slide">
                        <!-- item frame -->
                        <a data-fancybox="gallery" href="img/works/original-size/portfolio3.jpg"
                        class="art-a art-portfolio-item-frame art-horizontal">
                        <!-- img -->
                        <img src="img/works/thumbnail/portfolio3.jpg" alt="item">
                        <!-- zoom icon -->
                        <span class="art-item-hover"><i class="fas fa-expand"></i></span>
                        </a>
                        <!-- item end -->
                    </div>
                    <!-- slide end -->
                    <!-- slide -->
                    <div class="swiper-slide">
                        <!-- item frame -->
                        <a data-fancybox="gallery" href="img/works/original-size/portfolio4.jpg"
                        class="art-a art-portfolio-item-frame art-horizontal">
                        <!-- img -->
                        <img src="img/works/thumbnail/portfolio4.jpg" alt="item">
                        <!-- zoom icon -->
                        <span class="art-item-hover"><i class="fas fa-expand"></i></span>
                        </a>
                        <!-- item end -->
                    </div>
                    <!-- slide end -->
                    <!-- slide -->
                    <div class="swiper-slide">
                        <!-- item frame -->
                        <a data-fancybox="gallery" href="img/works/original-size/portfolio5.jpg"
                        class="art-a art-portfolio-item-frame art-horizontal">
                        <!-- img -->
                        <img src="img/works/thumbnail/portfolio5.jpg" alt="item">
                        <!-- zoom icon -->
                        <span class="art-item-hover"><i class="fas fa-expand"></i></span>
                        </a>
                        <!-- item end -->
                    </div>
                    <!-- slide end -->
                    </div>
                    <!-- slider wrapper end -->
                </div>
                <!-- slider container end -->

                </div>
                <!-- col end -->

                <!-- col -->
                <div class="col-lg-12">

                <!-- slider navigation -->
                <div class="art-slider-navigation">

                    <!-- left side -->
                    <div class="art-sn-left">

                    <!-- slider pagination -->
                    <div class="swiper-pagination"></div>

                    </div>
                    <!-- left side end -->

                    <!-- right side -->
                    <div class="art-sn-right">

                    <!-- slider navigation -->
                    <div class="art-slider-nav-frame">
                        <!-- prev -->
                        <div class="art-slider-nav art-works-swiper-prev"><i class="fas fa-chevron-left"></i></div>
                        <!-- next -->
                        <div class="art-slider-nav art-works-swiper-next"><i class="fas fa-chevron-right"></i></div>
                    </div>
                    <!-- slider navigation -->

                    </div>
                    <!-- right side end -->

                </div>
                <!-- slider navigation end -->

                </div>
                <!-- col end -->

            </div>
            <!-- row end -->

            </div>
            <!-- container end -->

            <div class="container-fluid">

            <!-- row -->
            <div class="row p-30-0">

                <!-- col -->
                <div class="col-lg-12">

                <!-- section title -->
                <div class="art-section-title">
                    <!-- title frame -->
                    <div class="art-title-frame">
                    <!-- title -->
                    <h4>Project details</h4>
                    </div>
                    <!-- title frame end -->
                </div>
                <!-- section title end -->

                </div>
                <!-- col end -->

                <!-- col -->
                <div class="col-lg-8">

                <div class="art-a art-card art-fluid-card">
                    <h5 class="mb-15">Description</h5>
                    <div class="mb-15">This is my portfolio site. 
                    Here, I used HTML, CSS, BOOTSTRAP, JavaScript for design the front end.                        
                    </div>
                    <h5 class="mb-15">Technology Used</h5>
                    <div class="mb-15">
                    <ul>
                        <li>HTML</li>
                        <li>CSS</li>
                        <li>BOOTSTRAP</li>                          
                        <li>JavaScript</li>                          
                    </ul>
                    </div>
                    <h5 class="mb-15">My Role</h5>
                    <div class="mb-15">Planning, Design, Development and Deployment.</br>
                    Whole project completed by me.
                    </div>
                </div>

                </div>
                <!-- col end -->
                <!-- col -->
                <div class="col-lg-4">

                <div class="art-a art-card">
                    <!-- table -->
                    <div class="art-table p-15-15">
                    <ul>
                        <li>
                        <h6>Start Date:</h6><span>05 Sep 2022</span>
                        </li>
                        <li>
                        <h6>End Date:</h6><span>updating</span>
                        </li>
                        <li>
                        <h6>Duration:</h6><span>15 days</span>
                        </li>
                        <li>
                        <h6>Status:</h6><span>Complete</span>
                        </li>
                    </ul>
                    </div>
                    <!-- table end -->
                    <!-- button -->
                    <div class="row" style="margin-left: 0px;margin-right: 0px; text-align: center;">
                    <div class="art-buttons-frame">
                        <!-- button -->
                        <a href="https://github.com/mursalinir/mursalinir.github.io" class="art-btn art-btn-md" target="_blank"><span>
                            <i class="fab fa-github"></i> Github</span></a>
                    </div>
                    </div>
                </div>
                </div>
                <!-- col end -->
            </div>
            <!-- row end -->
            </div>
            <!-- container -->
            <div class="container-fluid">
            <!-- footer -->
            <footer>
                <!-- copyright -->
                <div>© 2022 Mursalin Islam</div>
            </footer>
            <!-- footer end -->
            </div>
            <!-- container end -->

        </div>
        <!-- scroll frame end -->

        </div>
        <!-- swup container end -->

    </div>
    <!-- content end -->

@endsection