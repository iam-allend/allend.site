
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
                        <span class="art-counter">7</span><span class="art-counter-plus">+</span>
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
                        <span class="art-counter">3</span>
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
                        <span class="art-counter">2</span><span class="art-counter-plus"></span>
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

                  @foreach($fieldExperiences as $exp)

                  <div class="col-lg-4 col-md-6">

                    <div class="art-a art-service-icon-box">
                      <div class="art-service-ib-content">
                        <h5 class="mb-15">{{ $exp->title }}</h5>
                        <div class="mb-15">{{ $exp->description }}</div>
                        <div class="art-buttons-frame">
                          <a href="{{ route('portfolio.byField', $exp->id_fieldExperience) }}"
                            class="art-link art-color-link art-w-chevron"
                            target="_blank">
                            View Projects
                          </a>
                        </div>
                      </div>
                    </div>
                  </div>
                  @endforeach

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

                    <div class="art-filter mb-30">
                      <a href="#" data-filter="*" class="art-link art-current">All Categories</a>
                      @foreach($fieldExperiences as $exp)
                        <a href="#" data-filter=".field-{{ $exp->id_fieldExperience }}" class="art-link">
                          {{ $exp->title }}
                        </a>
                      @endforeach
                    </div>

                  </div>

                  <div class="art-grid art-grid-2-col art-gallery">

                    @foreach($portfolios as $p)
                    <div class="art-grid-item field-{{ $p->id_fieldExperience }}">

                      <a data-fancybox="gallery" href="{{ asset('storage/' . optional($p->images->first())->url_path) }}" class="art-a art-portfolio-item-frame art-horizontal">

                        <img src="{{ asset('storage/' . optional($p->images->first())->url_path) }}" alt="{{ $p->title }}">

                        <span class="art-item-hover"><i class="fas fa-expand"></i></span>
                      </a>

                      <div class="art-item-description">

                        <h5 class="mb-15">{{ $p->title }}</h5>
                        <div style="margin-bottom: 5px;">
                        @foreach($p->techs as $tech)
                          <div class="art-project-category">{{ $tech->name }}</div>
                        @endforeach                        
                        </div>
                        <div class="mb-15">{{ Str::limit($p->description, 120) }}</div>
                        <a href="{{ $p->url_project }}" class="art-link art-color-link art-w-chevron" target="_blank">
                          Read more
                        </a>
                      </div>

                    </div>
                    @endforeach

                  </div>
                  
                </div>
              </div>

              <!--  end portfolio-->

              <!-- start history -->
              <div class="container-fluid">
                <!-- row -->
                <div class="row p-30-0">
                  <!-- col -->
                  <div class="col-lg-6">
                    <!-- section title -->
                    <div class="art-section-title">
                      <!-- title frame -->
                      <div class="art-title-frame">
                        <!-- title -->
                        <h4>Life Timeline</h4>
                      </div>
                      <!-- title frame end -->
                    </div>
                    <!-- section title end -->

                    <!-- timeline -->
                    <div class="art-timeline art-gallery">
                      <div class="art-timeline-item">
                        <div class="art-timeline-mark-light"></div>
                        <div class="art-timeline-mark"></div>

                        <div class="art-a art-timeline-content">
                          <div class="art-card-header">
                            <div class="art-left-side">
                              <h5>Completed B-JET Training</h5>
                              <div class="art-el-suptitle mb-15">Trainee</div>
                            </div>
                            <div class="art-right-side">
                              <span class="art-date">Apr 2022 - Sep 2022</span>
                            </div>
                          </div>

                          <p>Completed Bangladesh Japan ICT Engineer's Training program. I have Learned about Japanese
                            Language, Japanese Business manner and Corporate Culture. </p>
                          <a data-fancybox="diplome" href="files/bjet_certificate.png"
                            class="art-link art-color-link art-w-chevron">Certificate</a>
                        </div>
                      </div>

                      <div class="art-timeline-item">
                        <div class="art-timeline-mark-light"></div>
                        <div class="art-timeline-mark"></div>

                        <div class="art-a art-timeline-content">
                          <div class="art-card-header">
                            <div class="art-left-side">
                              <h5>Graduated from University.</h5>
                              <div class="art-el-suptitle mb-15">Student</div>
                            </div>
                            <div class="art-right-side">
                              <span class="art-date">Feb 2018 - Jun 2022</span>
                            </div>
                          </div>
                          <div>Graduated from Dhaka University of Engineering & Technology, Gazipur. 4 Years Bsc. in
                            Engineering.
                            Major: CSE Grade: 3.00 out of 4.00 </div>
                        </div>
                      </div>

                      <div class="art-timeline-item">
                        <div class="art-timeline-mark-light"></div>
                        <div class="art-timeline-mark"></div>

                        <div class="art-a art-timeline-content">
                          <div class="art-card-header">
                            <div class="art-left-side">
                              <h5>Achieved ITEE FE Certificate</h5>
                              <div class="art-el-suptitle mb-15"></div>
                            </div>
                            <div class="art-right-side">
                              <span class="art-date">November 2021</span>
                            </div>
                          </div>
                          <p>Fully passed Information Technology Engineers Examinaion's Fundamental Engineering,
                            Conducted by IPA, Japan.</p>
                          <a data-fancybox="diplome" href="files/itee_certificate.jpg"
                            class="art-link art-color-link art-w-chevron">Certificate</a>
                        </div>

                      </div>

                      <div class="art-timeline-item">
                        <div class="art-timeline-mark-light"></div>
                        <div class="art-timeline-mark"></div>

                        <div class="art-a art-timeline-content">
                          <div class="art-card-header">
                            <div class="art-left-side">
                              <h5> Fundamental Certificate.</h5>
                              <div class="art-el-suptitle mb-15"></div>
                            </div>
                            <div class="art-right-side">
                              <span class="art-date">Oct 2020 - Oct 2020</span>
                            </div>
                          </div>
                          <p>Complete Google Technical Support Fundamental Course.</p>
                          <a data-fancybox="diplome" href="files/google_certificate.jpg"
                            class="art-link art-color-link art-w-chevron">Certificate</a>
                        </div>

                      </div>

                      <div class="art-timeline-item">
                        <div class="art-timeline-mark-light"></div>
                        <div class="art-timeline-mark"></div>

                        <div class="art-a art-timeline-content">
                          <div class="art-card-header">
                            <div class="art-left-side">
                              <h5>Diploma in Engineering</h5>
                              <div class="art-el-suptitle mb-15">Student</div>
                            </div>
                            <div class="art-right-side">
                              <span class="art-date">Oct 2011 - Jan 2016</span>
                            </div>
                          </div>
                          <p>Completed 4 years Diploma in Engineering from Kushtia Polytechnic Institute. Department of
                            Computer Technology. Grade: 3.27 out of 4.00 </p>
                        </div>
                      </div>

                      <div class="art-timeline-item">
                        <div class="art-timeline-mark-light"></div>
                        <div class="art-timeline-mark"></div>

                        <div class="art-a art-timeline-content">
                          <div class="art-card-header">
                            <div class="art-left-side">
                              <h5>School</h5>
                              <div class="art-el-suptitle mb-15">Student</div>
                            </div>
                            <div class="art-right-side">
                              <span class="art-date">Jan 2000 - Feb 2011</span>
                            </div>
                          </div>
                          <p>Completed 10 years of school life. Major: Science. Grade: 4.50 out of 5.00 </p>
                        </div>
                      </div>

                      <div class="art-timeline-item">
                        <div class="art-timeline-mark-light"></div>
                        <div class="art-timeline-mark"></div>

                        <div class="art-a art-timeline-content">
                          <div class="art-card-header">
                            <div class="art-left-side">
                              <h5>Born</h5>
                            </div>
                            <div class="art-right-side">
                              <span class="art-date">August 1995</span>
                            </div>
                          </div>
                          <p>Born in the world with zero knowledge.</p>
                        </div>
                      </div>
                    </div>
                    <!-- timeline end -->
                  </div>
                  <div class="col-lg-6">
                    <!-- section title -->
                    <div class="art-section-title">
                      <!-- title frame -->
                      <div class="art-title-frame">
                        <!-- title -->
                        <h4>Work History</h4>
                      </div>
                      <!-- title frame end -->
                    </div>
                    <!-- section title end -->

                    <!-- timeline -->
                    <div class="art-timeline">

                      <div class="art-timeline-item">
                        <div class="art-timeline-mark-light"></div>
                        <div class="art-timeline-mark"></div>


                        <div class="art-a art-timeline-content">
                          <div class="art-card-header">
                            <div class="art-left-side">
                              <h5>Weather Report app</h5>
                              <div class="art-el-suptitle mb-15">Developer</div>
                            </div>
                            <div class="art-right-side">
                              <span class="art-date">Jun 2022 - Jun 2022</span>
                            </div>
                          </div>
                          <p>This is a Weather Monitoring web application.
                            Users can see live weather update report of any
                            city by searching location.</p>
                          <a href="weather_app.html" class="art-link art-color-link art-w-chevron"
                            target="_blank">Details</a>
                        </div>
                      </div>

                      <div class="art-timeline-item">
                        <div class="art-timeline-mark-light"></div>
                        <div class="art-timeline-mark"></div>


                        <div class="art-a art-timeline-content">
                          <div class="art-card-header">
                            <div class="art-left-side">
                              <h5>IoT based Smart Storage</h5>
                              <div class="art-el-suptitle mb-15">Programmer</div>
                            </div>
                            <div class="art-right-side">
                              <span class="art-date">Dec 2021 - Jan 2022</span>
                            </div>
                          </div>
                          <p>Collect Temperature and Humidity data form seed
                            store room by sensors and send it to firebase
                            database through the internet. Via mobile or
                            computer this data can be monitored and could be
                            control.</p>
                          <a href="seed.html" class="art-link art-color-link art-w-chevron" target="_blank">Details</a>
                        </div>
                      </div>

                      <div class="art-timeline-item">
                        <div class="art-timeline-mark-light"></div>
                        <div class="art-timeline-mark"></div>


                        <div class="art-a art-timeline-content">
                          <div class="art-card-header">
                            <div class="art-left-side">
                              <h5>Business Website</h5>
                              <div class="art-el-suptitle mb-15">Developer</div>
                            </div>
                            <div class="art-right-side">
                              <span class="art-date">Jul 2021 - Aug 2021</span>
                            </div>
                          </div>
                          <p>This is a single page business website that is
                            developed for Nion Enterprise.</p>
                          <a href="landing.html" class="art-link art-color-link art-w-chevron"
                            target="_blank">Details</a>
                        </div>
                      </div>

                      <div class="art-timeline-item">
                        <div class="art-timeline-mark-light"></div>
                        <div class="art-timeline-mark"></div>


                        <div class="art-a art-timeline-content">
                          <div class="art-card-header">
                            <div class="art-left-side">
                              <h5>Web Based POS System.</h5>
                              <div class="art-el-suptitle mb-15">Developer</div>
                            </div>
                            <div class="art-right-side">
                              <span class="art-date">Jul 2020 - Nov 2020</span>
                            </div>
                          </div>
                          <p>This is a web-based showroom management
                            system where owner can monitor the sales report,
                            stock reports balance sheet and everything from
                            anywhere through the internet.</p>
                          <a href="pos.html" class="art-link art-color-link art-w-chevron" target="_blank">Details</a>
                        </div>
                      </div>

                      <div class="art-timeline-item">
                        <div class="art-timeline-mark-light"></div>
                        <div class="art-timeline-mark"></div>


                        <div class="art-a art-timeline-content">
                          <div class="art-card-header">
                            <div class="art-left-side">
                              <h5>Android Control Car</h5>
                              <div class="art-el-suptitle mb-15">Programmer</div>
                            </div>
                            <div class="art-right-side">
                              <span class="art-date">Mar 2019 - Apr 2019</span>
                            </div>
                          </div>
                          <p>This is a toy project that can be drive by android smart phones by
                            using Bluetooth technology.</p>
                          <a href="car.html" class="art-link art-color-link art-w-chevron" target="_blank">Details</a>
                        </div>
                      </div>

                      <div class="art-timeline-item">
                        <div class="art-timeline-mark-light"></div>
                        <div class="art-timeline-mark"></div>


                        <div class="art-a art-timeline-content">
                          <div class="art-card-header">
                            <div class="art-left-side">
                              <h5>Line Follower Robot</h5>
                              <div class="art-el-suptitle mb-15">Programmer</div>
                            </div>
                            <div class="art-right-side">
                              <span class="art-date">Mar 2018 - May 2018</span>
                            </div>
                          </div>
                          <p>This is a microcontroller-based machine that can
                            detect and follow the line drawn on the floor with avoiding obstacles.</p>
                          <a href="line_follower.html" class="art-link art-color-link art-w-chevron"
                            target="_blank">Details</a>
                        </div>
                      </div>
                    </div>
                    <!-- timeline end -->
                  </div>
                  <!-- col end -->
                </div>
                <!-- row end -->
              </div>
              <!-- history end -->
              <!-- video section start-->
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
                        <h4>My Nihongo Video</h4>
                      </div>
                      <!-- title frame end -->
                    </div>
                    <!-- section title end -->
                  </div>
                  <!-- col end -->
                  <!-- col -->
                  <div class="col-lg-12">
                    <!-- slider container -->
                    <div class="swiper-container art-testimonial-slider" style="overflow: visible">
                      <!-- slider wrapper -->
                      <div class="swiper-wrapper">
                        <!-- slide -->
                        <div class="swiper-slide">
                          <!-- video start -->
                          <div class="video-container">
                            <iframe src="https://www.youtube.com/embed/bJ13QynWyho" frameborder="0"
                              allow="accelerometer; autoplay; encrypted-media; gyroscope;" allowfullscreen>
                            </iframe>
                          </div>
                          <!-- video end -->
                        </div>
                        <!-- slide end -->
                        <!-- slide -->
                        <div class="swiper-slide">
                          <!-- video start -->
                          <div class="video-container">
                            <iframe src="https://www.youtube.com/embed/gAUXb9z2ie4" frameborder="0"
                              allow="accelerometer; autoplay; encrypted-media; gyroscope;" allowfullscreen>
                            </iframe>
                          </div>
                          <!-- video end -->
                        </div>
                        <!-- slide end -->
                        <!-- slide -->
                        <div class="swiper-slide">
                          <!-- video start -->
                          <div class="video-container">
                            <iframe src="https://www.youtube.com/embed/y9KuJU4UUxY" frameborder="0"
                              allow="accelerometer; autoplay; encrypted-media; gyroscope;" allowfullscreen>
                            </iframe>
                          </div>
                          <!-- video end -->
                        </div>
                        <!-- slide end -->
                        <!-- slide -->
                        <div class="swiper-slide">
                          <!-- video start -->
                          <div class="video-container">
                            <iframe src="https://www.youtube.com/embed/JeOqKwOaDfo" frameborder="0"
                              allow="accelerometer; autoplay; encrypted-media; gyroscope;" allowfullscreen>
                            </iframe>
                          </div>
                          <!-- video end -->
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
                          <div class="art-slider-nav art-testi-swiper-prev"><i class="fas fa-chevron-left"></i></div>
                          <!-- next -->
                          <div class="art-slider-nav art-testi-swiper-next"><i class="fas fa-chevron-right"></i></div>
                        </div>
                        <!-- slider navigation -->
                      </div>
                      <!-- right side end -->
                    </div>
                    <!-- slider navigation end -->
                    <a href="https://youtube.com/playlist?list=PLgMKquvr8KxNxiKe6AQHriAkDsDNzAXL6"
                      class="art-link art-color-link art-w-chevron" target="_blank">View Full Playlist</a>
                  </div>
                  <!-- col end -->
                </div>
                <!-- row end -->
              </div>
              <!-- container end -->
              <!-- video section end-->
              <!-- contact start -->
              <section id="contact" data-element_type="section">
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
                          <h4>Contact information</h4>
                        </div>
                        <!-- title frame end -->
                      </div>
                      <!-- section title end -->
                    </div>
                    <!-- col end -->
                    <!-- col -->
                    <div class="col-lg-4">
                      <!-- contact card -->
                      <div class="art-a art-card">
                        <div class="art-table p-15-15">
                          <ul>
                            <li>
                              <h6>Country:</h6><span>Bangladesh</span>
                            </li>
                            <li>
                              <h6>City:</h6><span>Kushtia</span>
                            </li>

                            <li>
                              <h6>Streat:</h6><span>77, sugar mill road</span>
                            </li>
                          </ul>
                        </div>
                      </div>
                      <!-- contact card end -->
                    </div>
                    <!-- col end -->
                    <!-- col -->
                    <div class="col-lg-4">
                      <!-- contact card -->
                      <div class="art-a art-card">
                        <div class="art-table p-15-15">
                          <ul>
                            <li>
                              <h6>Email:</h6><span>mursalinir@gmail.com</span>
                            </li>
                            <li>
                              <h6>Line:</h6><span>mursalinir</span>
                            </li>
                            <li>
                              <h6>Skype:</h6><span>mursalin.islam1</span>
                            </li>
                          </ul>
                        </div>
                      </div>
                      <!-- contact card end -->
                    </div>
                    <!-- col end -->
                    <!-- col -->
                    <div class="col-lg-4">
                      <!-- contact card -->
                      <div class="art-a art-card">
                        <div class="art-table p-15-15">
                          <ul>
                            <li>
                              <h6>Mobile:</h6><span>+880 1571707773</span>
                            </li>
                            <li>
                              <h6>WhatsApp:</h6> <a href="https://wa.me/qr/3S3VA6NNL3JBD1" target="_blank"><img
                                  src="img/whatsapp.jpg" alt="WhatsApp" width="50" height="48"></a>
                            </li>
                          </ul>
                        </div>
                      </div>
                      <!-- contact card end -->
                    </div>
                    <!-- col end -->
                    <!-- col -->
                    <div class="col-lg-12">
                      <!-- section title -->
                      <div class="art-section-title">
                        <!-- title frame -->
                        <div class="art-title-frame">
                          <!-- title -->
                          <h4>Get in touch</h4>
                        </div>
                        <!-- title frame end -->
                      </div>
                      <!-- section title end -->
                      <!-- contact form frame -->
                      <div class="art-a art-card">
                        <!-- contact form -->
                        <form id="form" class="art-contact-form" onsubmit="sendemail(); reset(); return false;">
                          <!-- form field -->
                          <div class="art-form-field">
                            <!-- name input -->
                            <input id="name" name="name" class="art-input" type="text" placeholder="Name" required>
                            <!-- label -->
                            <label for="name"><i class="fas fa-user"></i></label>
                          </div>
                          <!-- form field end -->
                          <!-- form field -->
                          <div class="art-form-field">
                            <!-- email input -->
                            <input id="email" name="email" class="art-input" type="email" placeholder="Email" required>
                            <!-- label -->
                            <label for="email"><i class="fas fa-at"></i></label>
                          </div>
                          <!-- form field end -->
                          <!-- form field -->
                          <div class="art-form-field">
                            <!-- message textarea -->
                            <textarea id="message" name="text" class="art-input" placeholder="Message"
                              required></textarea>
                            <!-- label -->
                            <label for="message"><i class="far fa-envelope"></i></label>
                          </div>
                          <!-- form field end -->
                          <!-- button -->
                          <div class="art-submit-frame">
                            <button class="art-btn art-btn-md art-submit" type="submit"><span>Send
                                message</span></button>
                            <!-- success -->
                            <div class="art-success">Success <i class="fas fa-check"></i></div>
                          </div>
                        </form>
                        <!-- contact form end -->
                      </div>
                      <!-- contact form frame end -->
                    </div>
                    <!-- col end -->
                  </div>
                  <!-- row end -->
                </div>
              </section>
              <!-- contact end -->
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