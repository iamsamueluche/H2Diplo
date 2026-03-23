<!--===================== FOOTER =====================-->
    <footer id="contact">
      <div class="container">
        <div class="row">
          <!-- First Column: GIZ Logo, Description, Social Media -->
          <div class="col-12 col-md-6 col-lg-4">
            <a href="#" class="logo-footer">
              <img src="{{ asset('landing/assets/img/footer.png') }}" alt="Footer Logo" />
            </a>
            <div class="footer-text">
              The German-Nigerian Green Hydrogen Symposium 2025, themed "Advancing
              H₂ Policy Implementation for Industrial Decarbonisation and
              Diversification," brings transition, industrial growth, and
              environmental sustainability.
            </div>
            <ul class="soc-link">
              <!-- <li>
                <a target="_blank" href="https://www.facebook.com/rovadex"
                  ><i class="fab fa-facebook-f"></i
                ></a>
              </li> -->
              <li>
                <a target="_blank" href="https://www.linkedin.com/company/global-decarbonization-diplomacy/"
                  ><i class="fab fa-linkedin"></i
                ></a>
              </li>
              <li>
                <a target="_blank" href="#"
                  ><i class="fab fa-twitter"></i
                ></a>
              </li>
              <li>
                <a target="_blank" href="#"
                  ><i class="fab fa-instagram"></i
                ></a>
              </li>
              <li>
                <a target="_blank" href="https://www.youtube.com/user/GIZonlineTV"
                  ><i class="fab fa-youtube"></i
                ></a>
              </li>
            </ul>
          </div>

          <!-- Second Column: Contact Info -->
          <div class="col-6 col-md-6 col-lg-2">
            <h6>Contacts</h6>
            <ul class="footer-contacts">
              <li>
                <i class="fas fa-map-marker-alt"></i>
                <a href="contacts.html"
                  >No 2 Clement Isong Street Asokoro <br />Abuja Nigeria</a
                >
              </li>
              <li>
                <i class="fa fa-phone" aria-hidden="true"></i>
                <a href="tel:+49 228 44 60-0">09066455143</a>
                <a href="tel:+49 6196 79-0">08026117708</a>
                <a href="tel:+49 6196 79-0">09168110782</a>
              </li>
              <li>
                <i class="fa fa-envelope" aria-hidden="true"></i>
                <a href="mailto:info@giz.com">chiamaka.ezennaya@giz.de</a>
              </li>
            </ul>
          </div>

          <!-- Third Column: Event Producer -->
          <div class="col-12 col-md-6 col-lg-3">
            <h6>Event Produced by:</h6>
            <a
              href="https://brevityanderson.com"
              target="_blank"
              class="producer-logo"
            >
              <img src="{{ asset('landing/assets/img/brevity.png') }}" alt="Brevity Anderson Logo" />
            </a>
          </div>

          <!-- Fourth Column: Google Map -->
          <div class="col-12 col-md-6 col-lg-3">
            <h6>Location</h6>
            <div class="map-container">
              <iframe
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3939.9987196595225!2d7.484241099999999!3d9.063879799999999!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x104e0b5fcf7624d5%3A0x2b03f1d1ef382d7f!2sAbuja%20Continental%20Hotel!5e0!3m2!1sen!2sng!4v1763131033367!5m2!1sen!2sng"
                width="600"
                height="400"
                style="border: 0"
                allowfullscreen=""
                loading="lazy"
                referrerpolicy="no-referrer-when-downgrade"
              ></iframe>
            </div>
          </div>
        </div>
      </div>
      <div class="footer-bottom">
        <div class="container">
          <div class="row">
            <div class="col-12 col-md-4">
              <div class="copyright">
                © 2025.
                <a target="_blank" href="https://h2diplo.de/">H2 diplo</a>. All Rights Reserved.
              </div>
            </div>
            <div class="col-8">
              <ul class="footer-menu">
                <li><a href="{{ url('/') }}">Home</a></li>
                <li><a href="{{ url('/') }}#about">About</a></li>
                <li><a href="{{ url('/') }}#agenda">Agenda</a></li>
                <li><a href="{{ url('/') }}#speakers">Speakers</a></li>
                <li><a href="{{ route('giz_register') }}">Register</a></li>
                <li><a href="{{ url('/') }}#footer">Contacts</a></li>
              </ul>
            </div>
          </div>
        </div>
      </div>
    </footer>
    <!--=================== FOOTER END ===================-->