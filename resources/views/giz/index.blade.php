@extends('giz.layouts.app')
@section('content')
    <!--==================== MAIN-TWO ====================-->
    <section class="main-two">
      <div class="main-slider-two">
        <div class="main-slide-two">
          <div class="main-slide-date">9th - 12th December 2025</div>
          <div
            class="main-slider-bg"
            style="background-image: url({{ asset('landing/assets/img/bg-slider-home2.svg') }})"
          ></div>
          <img
            class="img-slide"
            src="{{ asset('landing/assets/img/home-2-slide-1.png') }}"
            alt="img"
          />
          <div class="container">
            <div class="main-slide-item">
              <div class="date-slide">
                9th - 12th December 2025 / Abuja Continental, Abuja
              </div>
              <h2><span>German-Nigerian </span>Hydrogen Symposium 2025</h2>
              <div class="slide-tag">Advancing H2-Policy Implementation for industrial decarbonisation and diversification</div>
              <div class="slide-btn-cover">
                <a href="{{ route('giz_register') }}" class="btn btn-yellow">Register now</a>
                <a href="#about" class="btn btn-border">About Summit </a>
              </div>
            </div>
          </div>
        </div>

      </div>
      <div class="main-arrow-cover">
        <div class="container">
          <div class="main-slide-arrow"></div>
        </div>
      </div>
    </section>
    <!--=================== MAIN-TWO END ===================-->

    <!--==================== S-ABOUT ====================-->
    <section id="about" class="s-about-home-two">
      <div class="container">
        <div class="row">
          <div class="col-12 col-md-6 about-info">
            <h2 class="title-line-left">About The Summit</h2>
            <div class="about-slogan-home-two">
              The German-Nigerian Green Hydrogen Symposium 2025, themed “Advancing
              H₂ Policy Implementation for Industrial Decarbonisation and
              Diversification,” brings together policymakers, industry leaders,
              investors, academia, and development partners from both countries
              to deliberate on the role of hydrogen in driving a just energy
              transition, industrial growth, and environmental sustainability.
              It serves as a strategic dialogue and networking platform to
              accelerate hydrogen policy implementation, identify regulatory
              pathways, and unlock opportunities across the hydrogen value chain
              — from production to utilization.
            </div>
            <div class="about-info-text">
              <p></p>
            </div>
            <ul class="soc-link">
              <li>
                <a target="_blank" href="#"
                  ><i class="fab fa-facebook-f"></i
                ></a>
              </li>
              <li>
                <a target="_blank" href="#"
                  ><i class="fab fa-instagram"></i
                ></a>
              </li>
              <li>
                <a target="_blank" href="#"
                  ><i class="fab fa-youtube"></i
                ></a>
              </li>
            </ul>
            <a href="#contact" class="btn btn-yellow">Contact Us</a>
          </div>
          <div class="col-12 col-md-6 about-img">
            <a
              data-fancybox
              href="https://www.giz.de/sites/default/files/media/video/2025-07/giz-header-startseite-neu-1080p.webm"
            >
              <img
                class="rx-lazy"
                src="{{ asset('landing/assets/img/about.jpg') }}"
                data-src="{{ asset('landing/assets/img/about.jpg') }}"
                alt="img"
              />
            </a>
          </div>
        </div>
      </div>
    </section>

    <!--================== S-ABOUT END ==================-->

    <!--================== OUR-SPEAKERS ==================-->

    <section id="speakers" class="our-speakers speakers-home-two">
      <div
        class="bg-img"
        style="background-image: url({{ asset('landing/assets/img/bg-team-home-2.svg') }})"
      ></div>
      <span class="title-position title-position-left">Speakers</span>
      <span class="title-position title-position-right">Experts</span>
      <div class="container">
        <h2 class="title-line">Our Speakers</h2>
        <p class="slogan">
          They possess the secret knowledge and interesting experience of
          creating a digital product.
        </p>

        
        <div class="speakers-carousel-container">
          <div class="speakers-carousel" id="speakersCarousel">
            @foreach ($speakerz as $speaker)
              <!-- Speaker 1 -->
              <div class="speaker-carousel-item">
                <a href="{{ route('giz_speaker', $speaker->id) }}">
                <div class="speaker-carousel-img">
                  <img
                      class="rx-lazy"
                      src="{{ asset($speaker->image) }}"
                      data-src="{{ asset($speaker->image) }}"
                      alt="{{ $speaker->name }}"
                  />
                </div>
                <div class="speaker-carousel-content">
                  <h3>{{ $speaker->name }}</h3>
                  <div class="prof">
                    {{ $speaker->designation }}
                  </div>
                </div>
                </a>
              </div>
            @endforeach
          </div>

          <div class="carousel-nav">
            <div class="carousel-btn" id="prevBtn">
              <i class="fas fa-chevron-left"></i>
            </div>

            <!-- <div class="carousel-dots" id="carouselDots">
            </div> -->

            <div class="carousel-btn" id="nextBtn">
              <i class="fas fa-chevron-right"></i>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!--================ OUR-SPEAKERS END ================-->

    <!--==================== S-COUNTER ====================-->
    <section class="s-counter counter-animate counter-active s-bg">
      <div
        class="mask"
        style="background-image: url({{ asset('landing/assets/img/counter-bg.png') }});"
      ></div>
      <div class="container">
        <div class="row counter-cover">
          <div class="col-6 col-sm-3 counter-item">
            <div class="counter-number"><span data-number="40">0</span>+</div>
            <h5>speakers</h5>
          </div>
          <div class="col-6 col-sm-3 counter-item">
            <div class="counter-number"><span data-number="150">0</span>+</div>
            <h5>Industry Leaders</h5>
          </div>
          <div class="col-6 col-sm-3 counter-item">
            <div class="counter-number"><span data-number="250">0</span>+</div>
            <h5>Attendees</h5>
          </div>
          <div class="col-6 col-sm-3 counter-item">
            <div class="counter-number"><span data-number="10">0</span>+</div>
            <h5>Plenary Sessions</h5>
          </div>
        </div>
      </div>
    </section>
    <!--================== S-COUNTER END ==================-->

    <!--================= EVENT-AGENDA =================-->

    <section id="agenda" class="s-schedule-event schedule-event-home-agenda">
      <span class="title-position title-position-left">Agenda</span>
      <div class="container">
        <h2 class="title-line">Summit Agenda</h2>
        <p class="slogan">2 Days of Innovative Excellence</p>

        <!-- Day Tabs -->
        <div class="day-tabs">
          <div class="day-tab active" data-day="master">
            <span class="day-name">Master Class</span>
            <span class="day-date">9 December, 2025</span>
          </div>
          <div class="day-tab" data-day="day1">
            <span class="day-name">Day 1</span>
            <span class="day-date">10 December, 2025</span>
          </div>
          <div class="day-tab" data-day="day2">
            <span class="day-name">Day 2</span>
            <span class="day-date">11 December, 2025</span>
          </div>
          <div class="day-tab" data-day="day2">
            <span class="day-name">Day 3</span>
            <span class="day-date">12 December, 2025</span>
          </div>
        </div>

        <!-- Master Class Schedule -->
        <ul class="schedule-cover active-day" id="master">
          @foreach ($agendaz[1] as $agenda)
          <li class="">
            <div class="schedule-header">
              <div class="speaker-img">
                <img src="{{ asset($agenda->image) }}" alt="Speaker" />
              </div>
              <div class="schedule-time">
                {{ \Carbon\Carbon::createFromFormat('H:i', $agenda->start_time)->format('h:i A') }}
                @if ($agenda->end_time)
                    -
                    {{ \Carbon\Carbon::createFromFormat('H:i', $agenda->end_time)->format('h:i A') }}
                @endif
              </div>
              <div class="schedule-title">{{ $agenda->session_name }}</div>
              <i class="fa fa-chevron-left" aria-hidden="true"></i>
            </div>
            <div class="schedule-content">
              <h3 class="title">{{ $agenda->session_name }}</h3>
              <p>
                {{ $agenda->session_description }}
              </p>
              <div class="schedule-one__btn-box">
                @php
                    $start = \Carbon\Carbon::createFromFormat(
                        'H:i',
                        $agenda->start_time,
                    )
                        ->setDate(2025, 11, 6)
                        ->format('Ymd\THis');
                    $end = $agenda->end_time
                        ? \Carbon\Carbon::createFromFormat('H:i', $agenda->end_time)
                            ->setDate(2025, 11, 6)
                            ->format('Ymd\THis')
                        : \Carbon\Carbon::createFromFormat('H:i', $agenda->start_time)
                            ->addHour()
                            ->setDate(2025, 11, 6)
                            ->format('Ymd\THis');
                    $googleUrl =
                        'https://www.google.com/calendar/render?action=TEMPLATE&text=' .
                        urlencode($agenda->session_name) .
                        '&dates=' .
                        $start .
                        '/' .
                        $end .
                        '&details=' .
                        urlencode($agenda->session_description) .
                        '&location=' .
                        urlencode(
                            'TBS Banquet Hall, Tafawa Balewa Square, Lagos, Nigeria',
                        ) .
                        '&sf=true&output=xml';
                @endphp

                <a class="schedule-one__btn thm-btn" href="{{ $googleUrl }}"
                    target="_blank" rel="noopener noreferrer"> <i
                        class="fas fa-calendar ms-2"></i> &nbsp;
                    {{ __('agenda.add_to_calendar') }} 
                </a>

              </div>
              <div class="speaker-info">
                <span class="speaker-name">{{ $agenda->speaker_name }}</span>
                <span class="speaker-role">Moderator</span>
              </div>
            </div>
          </li>
          @endforeach
        </ul>

        <!-- Day 1 Schedule -->
        <ul class="schedule-cover" id="day1">
          @foreach ($agendaz[1] as $agenda)
          <li class="">
            <div class="schedule-header">
              <div class="speaker-img">
                <img src="{{ asset($agenda->image) }}" alt="Speaker" />
              </div>
              <div class="schedule-time">
                {{ \Carbon\Carbon::createFromFormat('H:i', $agenda->start_time)->format('h:i A') }}
                @if ($agenda->end_time)
                    -
                    {{ \Carbon\Carbon::createFromFormat('H:i', $agenda->end_time)->format('h:i A') }}
                @endif
              </div>
              <div class="schedule-title">{{ $agenda->session_name }}</div>
              <i class="fa fa-chevron-left" aria-hidden="true"></i>
            </div>
            <div class="schedule-content">
              <h3 class="title">{{ $agenda->session_name }}</h3>
              <p>
                {{ $agenda->session_description }}
              </p>
              <div class="schedule-one__btn-box">
                @php
                    $start = \Carbon\Carbon::createFromFormat(
                        'H:i',
                        $agenda->start_time,
                    )
                        ->setDate(2025, 11, 6)
                        ->format('Ymd\THis');
                    $end = $agenda->end_time
                        ? \Carbon\Carbon::createFromFormat('H:i', $agenda->end_time)
                            ->setDate(2025, 11, 6)
                            ->format('Ymd\THis')
                        : \Carbon\Carbon::createFromFormat('H:i', $agenda->start_time)
                            ->addHour()
                            ->setDate(2025, 11, 6)
                            ->format('Ymd\THis');
                    $googleUrl =
                        'https://www.google.com/calendar/render?action=TEMPLATE&text=' .
                        urlencode($agenda->session_name) .
                        '&dates=' .
                        $start .
                        '/' .
                        $end .
                        '&details=' .
                        urlencode($agenda->session_description) .
                        '&location=' .
                        urlencode(
                            'TBS Banquet Hall, Tafawa Balewa Square, Lagos, Nigeria',
                        ) .
                        '&sf=true&output=xml';
                @endphp

                <a class="schedule-one__btn thm-btn" href="{{ $googleUrl }}"
                    target="_blank" rel="noopener noreferrer"> <i
                        class="fas fa-calendar ms-2"></i> &nbsp;
                    {{ __('agenda.add_to_calendar') }} 
                </a>

              </div>
              <div class="speaker-info">
                <span class="speaker-name">{{ $agenda->speaker_name }}</span>
                <span class="speaker-role">Moderator</span>
              </div>
            </div>
          </li>
          @endforeach
        </ul>

        <!-- Day 2 Schedule -->
        <ul class="schedule-cover" id="day2">
          @foreach ($agendaz[2] as $agenda)
          <li>
            <div class="schedule-header">
              <div class="speaker-img">
                <img
                  src="{{ asset($agenda->image) }}"
                  alt="Speaker Image"
                />
              </div>
              <div class="schedule-time">
                {{ \Carbon\Carbon::createFromFormat('H:i', $agenda->start_time)->format('h:i A') }}
                @if ($agenda->end_time)
                    -
                    {{ \Carbon\Carbon::createFromFormat('H:i', $agenda->end_time)->format('h:i A') }}
                @endif
              </div>
              <div class="schedule-title">{{ $agenda->session_name }}</div>
              <i class="fa fa-chevron-left" aria-hidden="true"></i>
            </div>
            <div class="schedule-content">
              <h3 class="title">{{ $agenda->session_name }}</h3>
              <p>
                {{ $agenda->session_description }}
              </p>
              <div class="schedule-one__btn-box">
                @php
                    $start = \Carbon\Carbon::createFromFormat(
                        'H:i',
                        $agenda->start_time,
                    )
                        ->setDate(2025, 11, 6)
                        ->format('Ymd\THis');
                    $end = $agenda->end_time
                        ? \Carbon\Carbon::createFromFormat('H:i', $agenda->end_time)
                            ->setDate(2025, 11, 6)
                            ->format('Ymd\THis')
                        : \Carbon\Carbon::createFromFormat('H:i', $agenda->start_time)
                            ->addHour()
                            ->setDate(2025, 11, 6)
                            ->format('Ymd\THis');
                    $googleUrl =
                        'https://www.google.com/calendar/render?action=TEMPLATE&text=' .
                        urlencode($agenda->session_name) .
                        '&dates=' .
                        $start .
                        '/' .
                        $end .
                        '&details=' .
                        urlencode($agenda->session_description) .
                        '&location=' .
                        urlencode(
                            'TBS Banquet Hall, Tafawa Balewa Square, Lagos, Nigeria',
                        ) .
                        '&sf=true&output=xml';
                @endphp

                <a class="schedule-one__btn thm-btn" href="{{ $googleUrl }}"
                    target="_blank" rel="noopener noreferrer"> <i
                        class="fas fa-calendar ms-2"></i> &nbsp;
                    {{ __('agenda.add_to_calendar') }} 
                </a>

              </div>
              <div class="speaker-info">
                <span class="speaker-name">{{ $agenda->speaker_name }}</span>
                <span class="speaker-role">Moderator</span>
              </div>
            </div>
          </li>
          @endforeach

        </ul>

        <!-- Day 3 Schedule -->
        <ul class="schedule-cover" id="day2">
          @foreach ($agendaz[2] as $agenda)
          <li>
            <div class="schedule-header">
              <div class="speaker-img">
                <img
                  src="{{ asset($agenda->image) }}"
                  alt="Speaker Image"
                />
              </div>
              <div class="schedule-time">
                {{ \Carbon\Carbon::createFromFormat('H:i', $agenda->start_time)->format('h:i A') }}
                @if ($agenda->end_time)
                    -
                    {{ \Carbon\Carbon::createFromFormat('H:i', $agenda->end_time)->format('h:i A') }}
                @endif
              </div>
              <div class="schedule-title">{{ $agenda->session_name }}</div>
              <i class="fa fa-chevron-left" aria-hidden="true"></i>
            </div>
            <div class="schedule-content">
              <h3 class="title">{{ $agenda->session_name }}</h3>
              <p>
                {{ $agenda->session_description }}
              </p>
              <div class="schedule-one__btn-box">
                @php
                    $start = \Carbon\Carbon::createFromFormat(
                        'H:i',
                        $agenda->start_time,
                    )
                        ->setDate(2025, 11, 6)
                        ->format('Ymd\THis');
                    $end = $agenda->end_time
                        ? \Carbon\Carbon::createFromFormat('H:i', $agenda->end_time)
                            ->setDate(2025, 11, 6)
                            ->format('Ymd\THis')
                        : \Carbon\Carbon::createFromFormat('H:i', $agenda->start_time)
                            ->addHour()
                            ->setDate(2025, 11, 6)
                            ->format('Ymd\THis');
                    $googleUrl =
                        'https://www.google.com/calendar/render?action=TEMPLATE&text=' .
                        urlencode($agenda->session_name) .
                        '&dates=' .
                        $start .
                        '/' .
                        $end .
                        '&details=' .
                        urlencode($agenda->session_description) .
                        '&location=' .
                        urlencode(
                            'TBS Banquet Hall, Tafawa Balewa Square, Lagos, Nigeria',
                        ) .
                        '&sf=true&output=xml';
                @endphp

                <a class="schedule-one__btn thm-btn" href="{{ $googleUrl }}"
                    target="_blank" rel="noopener noreferrer"> <i
                        class="fas fa-calendar ms-2"></i> &nbsp;
                    {{ __('agenda.add_to_calendar') }} 
                </a>

              </div>
              <div class="speaker-info">
                <span class="speaker-name">{{ $agenda->speaker_name }}</span>
                <span class="speaker-role">Moderator</span>
              </div>
            </div>
          </li>
          @endforeach

        </ul>
      </div>

      <center>
        <a style="margin-top:30px" href="{{ route('giz_agenda') }}" class="btn btn-yellow">View Full Agenda</a>
      </center>
    </section>
    <!--=============== EVENT-AGENDA END ===============-->

    <!--===================== S-PRICING =====================-->
    <section id="who" class="s-pricing">
      <span class="title-position title-position-right">Attend</span>
      <div class="container">
        <h2 class="title-line">Who Should Attend?</h2>
        <p class="slogan">
          The German-Nigerian Hydrogen Symposium 2025 is designed for stakeholders committed to shaping a sustainable, low-carbon industrial future across Africa and Europe.
        </p>
        <div class="attend-cover">
          <div class="attend-item">
            <div class="attend-item-inner">
              <div class="attend-item-front">
                <div class="attend-icon">
                  <svg viewBox="0 0 24 24">
                    <path
                      d="M12,4A4,4 0 0,1 16,8A4,4 0 0,1 12,12A4,4 0 0,1 8,8A4,4 0 0,1 12,4M12,14C16.42,14 20,15.79 20,18V20H4V18C4,15.79 7.58,14 12,14Z"
                    />
                  </svg>
                </div>
                <h4 class="attend-header">Government and Policy Leaders</h4>
                <div class="attend-slogan">Driving Strategic National Transformation</div>
                <div class="hover-indicator">Hover for details</div>
              </div>
              <div class="attend-item-back">
                <h4>Government and Policy Leaders</h4>
                <p>
                  Government officials, regulators, and policy influencers responsible for 
                  shaping national and regional hydrogen strategies will find this symposium 
                  critical. It provides a high-level avenue to explore evolving regulatory 
                  frameworks, policy roadmaps, and models of international cooperation 
                  supporting hydrogen deployment.
                </p>
              </div>
            </div>
          </div>

          <div class="attend-item">
            <div class="attend-item-inner">
              <div class="attend-item-front">
                <div class="attend-icon">
                  <svg viewBox="0 0 24 24">
                    <path
                      d="M12,4A4,4 0 0,1 16,8A4,4 0 0,1 12,12A4,4 0 0,1 8,8A4,4 0 0,1 12,4M12,14C16.42,14 20,15.79 20,18V20H4V18C4,15.79 7.58,14 12,14Z"
                    />
                  </svg>
                </div>
                <h4 class="attend-header">Industry & Technical Experts</h4>
                <div class="attend-slogan">Accelerating Industrial Innovation and Hydrogen Adoption</div>
                <div class="hover-indicator">Hover for details</div>
              </div>
              <div class="attend-item-back">
                <h4>Industry & Technical Experts</h4>
                <p>
                  Executives, engineers, technical specialists, and corporate leaders 
                  across the hydrogen, energy, manufacturing, and infrastructure sectors 
                  will benefit from practical, solution-driven discussions. The symposium 
                  offers real-world insights into hydrogen production, storage, transportation, 
                  and integration into industrial processes.
                </p>
              </div>
            </div>
          </div>

          <div class="attend-item">
            <div class="attend-item-inner">
              <div class="attend-item-front">
                <div class="attend-icon">
                  <svg viewBox="0 0 24 24">
                    <path
                      d="M12,4A4,4 0 0,1 16,8A4,4 0 0,1 12,12A4,4 0 0,1 8,8A4,4 0 0,1 12,4M12,14C16.42,14 20,15.79 20,18V20H4V18C4,15.79 7.58,14 12,14Z"
                    />
                  </svg>
                </div>
                <h4 class="attend-header">Investors & Financial Institutions</h4>
                <div class="attend-slogan">Unlocking High-Potential, Bankable Opportunities</div>
                <div class="hover-indicator">Hover for details</div>
              </div>
              <div class="attend-item-back">
                <h4>Investors & Financial Institutions</h4>
                <p>
                  For investors and financing stakeholders, the symposium provides 
                  direct access to promising hydrogen projects, market intelligence, 
                  and strategic investment frameworks. Participants will deepen their 
                  understanding of risk management approaches, financing mechanisms, policy 
                  incentives, and return models shaping the hydrogen industry.
                </p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!--================== S-PRICING END ==================-->

    <!--===================== S-VENUE =====================-->
    <section class="s-venue">
      <div class="container">
        <div class="row">
          <div class="col-12 col-sm-4">
            <h2 class="title-line-left">Venue</h2>
            <ul>
              <li>
                <i class="fas fa-map-marker-alt"></i>Abuja Continental,
                Abuja, Nigeria
              </li>
              <li>
                <i class="fas fa-calendar"></i>
                9th - 12th Dec. 2025
              </li>
              <li>
                <i class="fas fa-clock"></i>
                8:00am
              </li>
            </ul>
          </div>
          <div class="col-12 col-sm-8">
            <img
              class="rx-lazy"
              src="{{ asset('landing/assets/img/Abuja_City_Gate.png') }}"
              data-src="{{ asset('landing/assets/img/Abuja_City_Gate.png') }}"
              alt="img"
            />
          </div>
        </div>
      </div>
    </section>
    <!--=================== S-VENUE END ===================-->

    <!--==================== S-PARTNERS ====================-->
    <section id="partners" class="s-partners partners-home-two">
      <div class="container">
        <div class="partners-header">
          <h2 class="title-line">Our Valued Partners</h2>
          <p class="partners-subtitle">Trusted by industry leaders worldwide</p>
        </div>

        <div class="partners-carousel-container">
          <div class="partners-carousel">

            @foreach ($sponsorz as $sponsor)
            <div class="partner-slide">
              <div class="partner-logo">
                <img
                  class="rx-lazy"
                  src="{{ asset($sponsor->image) }}"
                  data-src="{{ asset($sponsor->image) }}"
                  alt="{{ asset($sponsor->title) }}"
                />
              </div>
              <h4 class="partner-name">{{ $sponsor->title }}</h4>
            </div>
            @endforeach
          </div>

          <div class="carousel-controls">
            <button class="carousel-prev" aria-label="Previous partners">
              <i class="fas fa-chevron-left"></i>
            </button>
            <button class="carousel-next" aria-label="Next partners">
              <i class="fas fa-chevron-right"></i>
            </button>
          </div>

          <div class="carousel-indicators"></div>
        </div>
      </div>
    </section>
    <!--================== S-PARTNERS END ==================-->

    <!--================== CTA ==================-->
    <section class="s-latest-news">
      <div class="container">
        <div class="row justify-content-center text-center">
          <div class="col-12 col-md-10 col-lg-8">
            <h2 class="title-line-center animate-fade-in-up">
              Join The German-Nigerian Hydrogen Symposium 2025
            </h2>
            <p
              class="summit-description animate-fade-in-up"
              style="animation-delay: 0.2s"
            >
              Be part of the most transformative gathering of innovators,
              thought leaders, and change-makers shaping the future together.
            </p>
            <center>
              <a href="{{ route('giz_register') }}" class="btn btn-yellow btn-register animate-fade-in-up" style="animation-delay: 0.4s">Register now</a>
            </center>
          </div>
        </div>
      </div>
    </section>
    <!--================== CTA END==================-->
@endsection