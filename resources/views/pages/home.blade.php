
@extends('layouts.main')

@section('content')

        <!-- content -->
        <div class="art-content">

          <!-- curtain -->
          <div class="art-curtain"></div>

          <!-- top background -->
          <div class="banner" style="background-image: url('{{ asset('storage/img/bg.png') }}');">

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
                <div class="row p-60-0 p-lg-30-0 p-md-15-0">
                  <!-- col -->
                  <div class="col-lg-12">

                    <!-- banner -->
                    <div class="art-a art-banner" style="background-image: url('{{ asset('storage/img/bg.png') }}');">
                      <!-- banner back -->
                      <div class="art-banner-back"></div>
                      <!-- banner dec -->
                      <div class="art-banner-dec"></div>
                      <!-- banner overlay -->
                      <div class="art-banner-overlay">
                        <!-- main title -->
                        <div class="art-banner-title">
                          <!-- title -->
                          <h1 class="mb-15">Welcome to My<br>Portfolio!</h1>
                          <!-- suptitle -->
                          <div class="art-lg-text art-code mb-25">&lt;<i>code</i>&gt; I'am a <span class="txt-rotate"
                              data-period="2000"
                              data-rotate='[ "Anur Mustakim", "Web Developer", "Graphic Designer", "Web Developer" ]'></span>&lt;/<i>code</i>&gt;
                          </div>
                          <div class="art-buttons-frame">
                            <!-- button -->
                            <a href="https://github.com/iam-allend" class="art-btn art-btn-md" target="_blank"><span
                                style="font-size: 15px" ;><i class="fab fa-github"></i> GitHub</span></a>
                          </div>
                        </div>
                        <!-- main title end -->
                        <!-- photo -->
                        <img src="{{ asset('storage/img/face-2.png'); }}" class="art-banner-photo" alt="Anur Mustakim">
                      </div>
                      <!-- banner overlay end -->
                    </div>
                    <!-- banner end -->

                  </div>
                  <!-- col end -->
                </div>
                <!-- row end -->

              </div>
              <!-- container end -->

              <!-- container -->
              <div class="container-fluid">

                <!-- row -->
                <div class="row p-30-0">

                  <!-- col -->
                  <div class="col-md-3 col-6">

                    <!-- couner frame -->
                    <div class="art-counter-frame">
                      <!-- counter -->
                      <div class="art-counter-box">
                        <!-- counter number -->
                        <span class="art-counter">3</span><span class="art-counter-plus">+</span>
                      </div>
                      <!-- counter end -->
                      <!-- title -->
                      <h6>Years Experience</h6>
                    </div>
                    <!-- couner frame end -->

                  </div>
                  <!-- col end -->

                  <!-- col -->
                  <div class="col-md-3 col-6">

                    <!-- couner frame -->
                    <div class="art-counter-frame">
                      <!-- counter -->
                      <div class="art-counter-box">
                        <!-- counter number -->
                        <span class="art-counter">30</span><span class="art-counter-plus">+</span>
                      </div>
                      <!-- counter end -->
                      <!-- title -->
                      <h6>Completed Projects</h6>
                    </div>
                    <!-- couner frame end -->

                  </div>
                  <!-- col end -->

                  <!-- col -->
                  <div class="col-md-3 col-6">

                    <!-- couner frame -->
                    <div class="art-counter-frame">
                      <!-- counter -->
                      <div class="art-counter-box">
                        <!-- counter number -->
                        <span class="art-counter">17</span>
                      </div>
                      <!-- counter end -->
                      <!-- title -->
                      <h6>Happy Clients</h6>
                    </div>
                    <!-- couner frame end -->

                  </div>
                  <!-- col end -->

                  <!-- col -->
                  <div class="col-md-3 col-6">

                    <!-- couner frame -->
                    <div class="art-counter-frame">
                      <!-- counter -->
                      <div class="art-counter-box">
                        <!-- counter number -->
                        <span class="art-counter">20</span><span class="art-counter-plus">+</span>
                      </div>
                      <!-- counter end -->
                      <!-- title -->
                      <h6>Honors and Awards</h6>
                    </div>
                    <!-- couner frame end -->

                  </div>
                  <!-- col end -->

                </div>
                <!-- row end -->

              </div>
              <!-- container end -->

              <!-- container -->
              <div class="container-fluid">

                <!-- row -->
                <div class="row">

                  <!-- col -->
                  <div class="col-lg-12">

                    <!-- section title -->
                    <div class="art-section-title">
                      <!-- title frame -->
                      <div class="art-title-frame">
                        <!-- title -->
                        <h4>My Field of Experience</h4>
                      </div>
                      <!-- title frame end -->
                    </div>
                    <!-- section title end -->

                  </div>
                  <!-- col end -->

                  <!-- col -->
                  <div class="col-lg-4 col-md-6">

                    <!-- service -->
                    <div class="art-a art-service-icon-box">
                      <!-- service content -->
                      <div class="art-service-ib-content">
                        <!-- title -->
                        <h5 class="mb-15">Web Development</h5>
                        <!-- text -->
                        <div class="mb-15">
                          Developing Dynamic and Responsive Websites using HTML, CSS, PHP, JS, Laravel/Codeigniter, Tailwind, Bootstrap, Mysql and other programming language
                        </div>
                        <!-- button -->
                        <div class="art-buttons-frame"><a href=" web.html" class="art-link art-color-link art-w-chevron"
                            target="_blank">View Projects</a></div>
                      </div>
                      <!-- service content end -->
                    </div>
                    <!-- service end -->

                  </div>
                  <!-- col end -->

                  <!-- col -->
                  <div class="col-lg-4 col-md-6">

                    <!-- service -->
                    <div class="art-a art-service-icon-box">
                      <!-- service content -->
                      <div class="art-service-ib-content">
                        <!-- title -->
                        <h5 class="mb-15">Mobile Apps Development</h5>
                        <!-- text -->
                        <div class="mb-15">
                        Develop dynamic and responsive android applications with Android Studio. From simple apps to ecommerce 
                        </div>
                        <!-- button -->
                        <div class="art-buttons-frame"><a href=" iot.html" class="art-link art-color-link art-w-chevron"
                            target="_blank">View Projects</a></div>
                      </div>
                      <!-- service content end -->
                    </div>
                    <!-- service end -->

                  </div>
                  <!-- col end -->

                  <!-- col -->
                  <div class="col-lg-4 col-md-6">

                    <!-- service -->
                    <div class="art-a art-service-icon-box">
                      <!-- service content -->
                      <div class="art-service-ib-content">
                        <!-- title -->
                        <h5 class="mb-15">Graphic Design</h5>
                        <!-- text -->
                        <div class="mb-15">
                            Create marketing collaterals and social media design/post promotional or branding needs. Transform ideas into aesthetic and informative visuals                        <!-- button -->
                        <div class="art-buttons-frame"><a href=" microcontroller.html"
                            class="art-link art-color-link art-w-chevron" target="_blank">View Projects</a></div>
                      </div>
                      <!-- service content end -->
                    </div>
                    <!-- service end -->

                  </div>
                  <!-- col end -->

                </div>
                <!-- row end -->

              </div>
              <!-- container end -->

              <!-- start portfolio -->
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
                        <h4>My Portfolio</h4>
                      </div>
                      <!-- title frame end -->
                    </div>
                    <!-- section title end -->

                    <!-- filter -->
                    <div class="art-filter mb-30">
                      <!-- filter link -->
                      <a href="#" data-filter="*" class="art-link art-current">All Categories</a>
                      <!-- filter link -->
                      <a href="#" data-filter=".web" class="art-link">Web</a>
                      <!-- filter link -->
                      <a href="#" data-filter=".iot" class="art-link">Mobile</a>
                      <!-- filter link -->
                      <a href="#" data-filter=".microcontroller" class="art-link">Design</a>
                    </div>
                    <!-- filter end -->

                  </div>
                  <!-- col end -->

                  <div class="art-grid art-grid-2-col art-gallery">

                    <!-- grid item -->
                    <div class="art-grid-item web">

                      <!-- grid item frame -->
                      <a data-fancybox="gallery" href="img/works/original-size/sampleporto1.png"
                        class="art-a art-portfolio-item-frame art-horizontal">
                        <!-- img -->
                        <img src="img/works/thumbnail/sampleporto1.png" alt="item">
                        <!-- zoom icon -->
                        <span class="art-item-hover"><i class="fas fa-expand"></i></span>
                      </a>
                      <!-- grid item frame end -->
                      <!-- description -->
                      <div class="art-item-description">
                        <!-- title -->
                        <h5 class="mb-15">Portofolio Website</h5>
                        <div style="margin-bottom: 5px;">
                          <div class="art-project-category">HTML5</div>
                          <div class="art-project-category">CSS</div>
                          <div class="art-project-category">JS</div>
                          <div class="art-project-category">PHP</div>
                          <div class="art-project-category">Laravel</div>
                          <div class="art-project-category">Mysql</div>
                        </div>
                        <div class="mb-15">This is my portfolio website. built with a dynamic system and responsive display.</div>
                        <!-- button -->
                        <a href=" " class="art-link art-color-link art-w-chevron" target="_blank">Read
                          more</a>
                      </div>
                      <!-- description end -->

                    </div>
                    <!-- grid item end -->
                     
                  </div>
                </div>
              </div>

              <!-- OTHER CONTENT -->

              <!--  end portfolio-->
              
              <!-- container -->
              <div class="container-fluid">
                <!-- footer -->
                <footer>
                  <!-- copyright -->
                  <div>© 2025 Anur Mustakim</div>
                </footer>
                <!-- footer end -->
              </div>
              <!-- container end -->
            </div>
            <!-- scroll frame end -->
          </div>
          <!-- swup container end -->
        </div>
      </div>
        
@endsection