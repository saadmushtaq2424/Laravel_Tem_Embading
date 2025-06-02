@extends('layout.main')

@push('title')
  <title>Home</title>
@endpush

@section('content_area')

<!-- slider section -->
<section class="slider_section position-relative">
  <div class="container-fluid">
    <div class="row">
      <div class="col-md-2 offset-md-2">
        <div class="slider_heading">
          <h2>Bo <span>xer</span></h2>
        </div>
      </div>
      <div class="col-md-8 mx-auto">
        <div id="carouselExampleIndicators" class="carousel slide" data-ride="carousel">
          <ol class="carousel-indicators">
            <li data-target="#carouselExampleIndicators" data-slide-to="0" class="active">01</li>
            <li data-target="#carouselExampleIndicators" data-slide-to="1">02</li>
            <li data-target="#carouselExampleIndicators" data-slide-to="2">03</li>
          </ol>
          <div class="carousel-inner">
            @for($i = 0; $i < 3; $i++)
            <div class="carousel-item {{ $i === 0 ? 'active' : '' }}">
              <div class="box">
                <div class="detail-box">
                  <h1>Boxing <br />Center</h1>
                  <hr />
                  <div class="btn-box">
                    <a href="" class="btn-1">Contact Us</a>
                  </div>
                </div>
              </div>
            </div>
            @endfor
          </div>
          <a class="carousel-control-prev" href="#carouselExampleIndicators" role="button" data-slide="prev">
            <span class="sr-only">Previous</span>
          </a>
          <a class="carousel-control-next" href="#carouselExampleIndicators" role="button" data-slide="next">
            <span class="sr-only">Next</span>
          </a>
        </div>
      </div>
    </div>
  </div>
</section>
<!-- end slider section -->

<!-- about section -->
<section class="about_section layout_padding">
  <div class="container-fluid">
    <div class="row">
      <div class="col-md-10 ml-auto pr-0">
        <div class="about_container">
          <div class="row">
            <div class="col-lg-3 col-md-5">
              <div class="detail-box">
                <div class="heading_container">
                  <h2>About Class</h2>
                </div>
                <p>
                  iusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris iusmod tempor incididunt ut labore et dolore magna aliqua...
                </p>
                <hr />
                <a href="">Read More</a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
<!-- end about section -->

<!-- class section -->
<section class="class_section">
  <div class="container-fluid">
    <div class="row">
      <div class="col-md-10 col-lg-8 mx-auto">
        <div class="class_container">
          <div class="row">
            <div class="col-lg-9 col-md-10">
              <div class="heading_container">
                <h2>Our Classes Videos</h2>
                <p>iusmod tempor incididunt ut labore et dolore magna aliqua...</p>
              </div>
            </div>
          </div>
          <div class="class_box-container">
            <div class="owl-carousel owl_carousel1">
              @foreach([1,2,1,2] as $img)
              <div class="item">
                <div class="box">
                  <div class="img-box">
                    <img src="{{ asset('assets/images/c' . $img . '.jpg') }}" alt="">
                    <div class="detail-box">
                      <button>
                        <img src="{{ asset('assets/images/play-icon.png') }}" alt="">
                      </button>
                      <h2>Boxing</h2>
                    </div>
                  </div>
                  <div class="btn-box">
                    <a href="">See More</a>
                  </div>
                </div>
              </div>
              @endforeach
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
<!-- end class section -->

<!-- blog section -->
<section class="blog_section layout_padding">
  <div class="container-fluid">
    <div class="row">
      <div class="col-md-10 ml-auto">
        <div class="heading_container">
          <h2>Latest Blog</h2>
          <p>iusmod tempor incididunt ut labore et dolore magna aliqua...</p>
        </div>
      </div>
    </div>
    <div class="row">
      @foreach(['b1.jpg' => '17 Feb', 'b2.jpg' => '17 Jun'] as $img => $date)
      <div class="col-md-6 {{ $loop->index === 0 ? 'pl-0' : 'pr-0' }}">
        <div class="box {{ $loop->index === 0 ? 'b1' : 'b2' }}">
          <div class="img-box">
            <img src="{{ asset('assets/images/' . $img) }}" alt="">
          </div>
          <div class="row">
            <div class="col-lg-8 col-md-10 {{ $loop->index === 0 ? 'ml-auto' : 'mr-auto' }}">
              <div class="detail-box">
                <div class="img_date">
                  <h6>{!! str_replace(' ', '<br>', $date) !!}</h6>
                </div>
                <h3>Boxer Joniya Daro</h3>
                <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit...</p>
                <a href="">Read More</a>
              </div>
            </div>
          </div>
        </div>
      </div>
      @endforeach
    </div>
  </div>
</section>
<!-- end blog section -->

<!-- client section -->
<section class="client_section layout_padding-bottom">
  <div class="container-fluid">
    <div class="row">
      <div class="col-md-10 col-lg-8 mx-auto">
        <div class="client_container">
          <div class="heading_container">
            <h2>What Says Our Students</h2>
            <p>iusmod tempor incididunt ut labore et dolore magna aliqua...</p>
          </div>
          <div class="client_box-container">
            <div class="carousel-wrap">
              <div class="owl-carousel">
                @foreach([1 => 'Jone Moe', 2 => 'Lio Uji', 1 => 'Jone Moe', 2 => 'Lio Uji'] as $img => $name)
                <div class="item">
                  <div class="box">
                    <div class="img-box">
                      <img src="{{ asset('assets/images/client' . $img . '.png') }}" alt="" />
                    </div>
                    <div class="detail-box">
                      <h4>{{ $name }}</h4>
                      <p>It is a long established fact that a reader will be distracted by the readable content...</p>
                      <img src="{{ asset('assets/images/quote.png') }}" alt="" />
                    </div>
                  </div>
                </div>
                @endforeach
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
<!-- end client section -->

<!-- info section -->
<div class="info_section">
  <div class="container-fluid">
    <div class="row">
      <div class="col-md-10 ml-auto">
        <div class="row info_main-row">
          <div class="col-md-6 pr-0">
            <!-- contact section -->
            <section class="contact_section">
              <h2>Request A Call Back</h2>
              <form action="">
                <div><input type="text" placeholder="Name" /></div>
                <div><input type="text" placeholder="Phone Number" /></div>
                <div><input type="email" placeholder="Email" /></div>
                <div><input type="text" class="message-box" placeholder="Message" /></div>
                <div class="d-flex"><button>SEND</button></div>
              </form>
              <div class="map_container">
                <div class="map">
                  <div id="googleMap" style="width:100%;height:300px;"></div>
                </div>
              </div>
            </section>
            <!-- end contact section -->
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

@endsection
