<header class="transparent" style="padding-top:20px;">
  <div class="container">
    <div class="row">
      <div class="col-md-12">
        <div class="de-flex">
          <div class="de-flex-col">
            <!-- logo begin -->
            <div id="logo">
              <a href="{{ url('') }}">
                <img class="logo-main" src="{{ asset("/landing/images/logo.png") }}" alt="">
                <img class="logo-scroll" src="{{ asset("/landing/images/logo.png") }}" alt="">
                <img class="logo-mobile" src="{{ asset("/landing/images/logo.png") }}" alt="">
              </a>
            </div>
            <!-- logo close -->
          </div>

          <div class="de-flex-col">
            <div class="de-flex-col header-col-mid">
              <ul id="mainmenu">
                <li><a class="menu-item active" href="{{ url("#section-hero") }}">Home</a>

                </li>
                <li><a class="menu-item" href="{{ url("#section-about") }}">About</a></li>
                <li><a class="menu-item" href="{{ url("#section-why-attend") }}">Why Attend</a></li>
                <li><a class="menu-item" href="{{ url("#section-speakers") }}">Speakers</a></li>
                <li><a class="menu-item" href="{{ url("#section-agenda") }}">Agenda</a></li>

                <!-- <li><a class="menu-item" href="{{ url("#section-venue") }}">Venue</a></li> -->
                <li><a class="menu-item" href="{{ url("#section-faq") }}">FAQ</a></li>

              </ul>
            </div>
          </div>

          <div class="de-flex-col">
            <a class="btn-main me-2 fx-slide " href="{{ route('digital_register') }}"><span>Register Now</span></a>
             <a class="btn-main btn-line mx-2 fx-slide " href="{{ route('sponsor_register') }}">
                                <span>Become A Sponsor</span>
                            </a>

            <div class="menu_side_area">
              <span id="menu-btn"></span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</header>

