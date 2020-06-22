<?php get_header(); ?>
  <main id="main">
    <div class="container">
      <?php if(have_posts()): ?>
        <article class="main-content" data-aos="fade-in">
          <?php while(have_posts()): the_post(); ?>
            <?php the_content(); ?>
          <?php endwhile; ?>
        </article>
      <?php endif; ?>

        <div class="text-over-image-cards">
          <a href="#" class="text-over-image">
            <div class="bg-img" style="background-image:url(../wp-theme-files/images/Museum-Facilities-image.jpg);"></div>
            <div class="caption">
              <h3>MUSEUM FACILITIES</h3>
              <p>History Center, Launch Complex 26, Rocket Garden, & Exhibit Hall</p>
            </div>
          </a>
          <a href="#" class="text-over-image">
            <div class="bg-img" style="background-image:url(../wp-theme-files/images/Agena_B_1995_0047.jpg);"></div>
            <div class="caption">
              <h3>MISSILES & ROCKETS</h3>
              <p>Delta Rocket Program, Navaho Aircraft, Thor Missile & Transporter</p>
            </div>
          </a>
          <a href="#" class="text-over-image">
            <div class="bg-img" style="background-image:url(../wp-theme-files/images/Missile-Components-image.jpg);"></div>
            <div class="caption">
              <h3>MISSILE COMPONENTS</h3>
              <p>Atlas Booster Engine, Gemini Spacecraft Thruster, V2 Rocket Engine</p>
            </div>
          </a>
          <a href="#" class="text-over-image">
            <div class="bg-img" style="background-image:url(../wp-theme-files/images/Payload-Reentry-Vehicles.jpg);"></div>
            <div class="caption">
              <h3>PAYLOAD & REENTRY VEHICLES</h3>
              <p>ASSET Vehicle, Explored 1 Satellite, Gemini Capsule</p>
            </div>
          </a>
          <a href="#" class="text-over-image">
            <div class="bg-img" style="background-image:url(../wp-theme-files/images/Support-Hardware-image.jpg);"></div>
            <div class="caption">
              <h3>SUPPORT HARDWARE</h3>
              <p>Burroughs AOD I Guidance Computer, Telemetry Antenna</p>
            </div>
          </a>
          <a href="#" class="text-over-image">
            <div class="bg-img" style="background-image:url(../wp-theme-files/images/History-Markers-Displays-image.jpg);"></div>
            <div class="caption">
              <h3>HISTORY MARKERS & DISPLAYS</h3>
              <p>Exhibit Restorations, Lighthouse Exhibit, Women in Space</p>
            </div>
          </a>
        </div>

        <div class="row" data-aos="fade-in">
          <div class="col-lg-6">
            <h2>PLAN YOUR VISIT</h2>
            <p>Cape Canaveral is a working military facility, which means visiting the Museum at Launch Complex 26 is permitted by certified tours only.</p>
            <p>However, our <a href="#">Sands Space History Center</a> is located just outside the gate and is open to the public free of charge!</p>

            <a href="#" class="address-with-marker">
              <span class="number-marker">
                <svg class="address-marker">
                  <use xlink:href="#icon-map-marker" />
                </svg>
              </span>
              <address>
                Air Force Space and Missile Museum<br />
                191 Museum Circle<br />
                Patrick AFB, FL 32925-2535
              </address>
            </a>
            <a href="#" class="address-with-marker">
              <span class="number-marker">
                <svg class="address-marker">
                  <use xlink:href="#icon-map-marker" />
                </svg>
              </span>
              <address>
                Sands Space History Center<br />
                100 Space Port Way<br />
                Building 90328<br />
                Cape Canaveral, FL 32920
              </address>
            </a>
          </div>
          <div class="col-lg-6">
            <div class="row image-title-learn-more">
              <div class="col-md-6">
                <img src="../wp-theme-files/images/IMG_0408.jpg" class="img-fluid d-block mx-auto" alt="" />
              </div>
              <div class="col-md-6 add-border">
                <h3>SCHEDULE A MUSEUM TOUR</h3>
                <a href="#" class="btn-main btn-alt">Learn More</a>
              </div>
            </div>

            <div class="row image-title-learn-more">
              <div class="col-md-6">
                <img src="../wp-theme-files/images/IMG_0691.jpg" class="img-fluid d-block mx-auto" alt="" />
              </div>
              <div class="col-md-6 add-border">
                <h3>VISIT OUR HISTORY CENTER</h3>
                <a href="#" class="btn-main btn-alt">Learn More</a>
              </div>
            </div>
          </div>
        </div>

        <section id="upcoming-launch" data-aos="fade-in">
          <div class="row">
            <div class="col-md-6" data-aos="fade-left" data-aos-delay="300">
              <img src="../wp-theme-files/images/sunset-launch.jpg" class="img-fluid d-block mx-auto" alt="" />
            </div>
            <div class="col-md-6 left-border" data-aos="fade-right" data-aos-delay="600">
              <h2>LEARN ABOUT AN UPCOMING LAUNCH</h2>
              <p>Lorem ipsum dolor sit amet, sumo homero euripidis ius ad, sea ad prompta disputationi, ei quo mentitum reprehendunt. Errem soleat sea cu, voluptaria expetendis philosophia ea sed, pro at molestie contentiones. Tota solum cotidieque ne mei, ex nam discere verterem. Ei ius case alienum mediocrem. Eu clita audiam vis. Erant invidunt ex sea, ut elitr aeterno suscipiantur eam.</p>
              <a href="#" class="btn-main btn-alt">Learn More</a>
            </div>
          </div>
        </section>

        <section id="archive-galleries">
          <div class="row">
            <div class="col-lg-6">
              <a href="#" id="gallery-1" class="archive-gallery text-over-image">
                <div class="bg-img" style="background-image:url(../wp-theme-files/images/First-American-In-Space-Image.jpg);"></div>
                <div class="caption">
                  <h3>
                    First Americans in Space 
                    <svg class="arrow-icon">
                      <use xlink:href="#icon-arrow-right" />
                    </svg>
                  </h3>
                </div>
              </a>
            </div>
            <div class="col-lg-6">
              <div class="row">
                <div class="col-md-8">
                  <a href="#" id="gallery-2" class="archive-gallery text-over-image">
                    <div class="bg-img" style="background-image:url(../wp-theme-files/images/Navaho_X-10_0003.jpg);"></div>
                    <div class="caption">
                      <h3>
                        Navaho Missile Launches
                        <svg class="arrow-icon">
                          <use xlink:href="#icon-arrow-right" />
                        </svg>
                      </h3>
                    </div>
                  </a>
                </div>
                <div class="col-md-4">
                  <a href="#" id="gallery-3" class="archive-gallery text-over-image">
                    <div class="bg-img" style="background-image:url(../wp-theme-files/images/Delta_II_890214_0002.jpg);"></div>
                    <div class="caption">
                      <h3>
                        Delta Rocket Program
                        <svg class="arrow-icon">
                          <use xlink:href="#icon-arrow-right" />
                        </svg>
                      </h3>
                    </div>
                  </a>
                </div>
              </div>
              <div class="row">
                <div class="col-md-8">
                  <a href="#" id="gallery-4" class="archive-gallery text-over-image">
                    <div class="bg-img" style="background-image:url(../wp-theme-files/images/Launch-Complex-26-Image.jpg);"></div>
                    <div class="caption">
                      <h3>
                        Launch Complex 26
                        <svg class="arrow-icon">
                          <use xlink:href="#icon-arrow-right" />
                        </svg>
                      </h3>
                    </div>
                  </a>
                </div>
                <div class="col-md-4">
                  <a href="#" id="gallery-5" class="archive-gallery text-over-image">
                    <div class="caption">
                      <h3>
                        <svg class="search-icon">
                          <use xlink:href="#icon-search" />
                        </svg>
                        EXPLORE OUR FULL ARCHIVE
                      </h3>
                    </div>
                  </a>
                </div>
              </div>
            </div>  
          </div>
        </section>

        <section id="reach-out-cards">
          <div class="row">
            <div class="col-md-4" data-aos="fade-in">
              <div class="reach-out-card">
                <div class="reach-out-card__body">
                  <h3>SUPPORT THE MUSEUM</h3>
                  <p>Your donation support the ongoing programs, refurbishment of displays, and general support for maintaining The History of Cape Canaveral AFS and The United States Space Program.</p>
                </div>
                <div class="reach-out-card__footer">
                  <a href="#" class="btn-main btn-alt">Donate Today</a>
                  <a href="#" class="btn-main">Honor a Loved One</a>
                </div>
              </div>
            </div>
            <div class="col-md-4 left-border" data-aos="fade-in" data-aos-delay="300">
              <div class="reach-out-card">
                <div class="reach-out-card__body">
                  <h3>BECOME A VOLUNTEER</h3>
                  <p>Volunteer tour guides add unique insight to the museum visit. Many guides are retired military personnel, past and present space program employees, or amateur space historians, all eager to share their colorful personal experiences.</p>
                </div>
                <div class="reach-out-card__footer">
                  <a href="#" class="btn-main btn-alt">About Our Volunteers</a>
                  <button type="button" class="btn-main" data-toggle="modal" data-target="#volunteers-modal">Sign Up Now</a>
                </div>
              </div>
            </div>
            <div class="col-md-4 left-border" data-aos="fade-in" data-aos-delay="600">
              <div class="reach-out-card">
                <div class="reach-out-card__body">
                  <H3>CONNECT WITH US</H3>
                  <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit donec consectetur semper nunc in molestie. Sed velit lectus, porttitor eu convallis sit amet, semper eget mauris. Integer in pulvinar mauris. Donec facilisis placerat magna sed cursus. </p>
                </div>
                <div class="reach-out-card__footer">
                  <button type="button" class="btn-main btn-alt" data-toggle="modal" data-target="#newsletter-modal">Subscribe to Newsletter</button>
                  <p class="social">
                    Follow Us on Social: 
                    <a href="#" id="facebook" aria-label="Facebook" target="_blank">
                      <svg class="social-icon">
                        <use xlink:href="#icon-facebook" />
                      </svg>
                    </a>
                    <a href="#" id="twitter" aria-label="Twitter" target="_blank">
                      <svg class="social-icon">
                        <use xlink:href="#icon-twitter" />
                      </svg>
                    </a>
                    <a href="#" id="instagram" aria-label="Instagram" target="_blank">
                      <svg class="social-icon">
                        <use xlink:href="#icon-instagram" />
                      </svg>
                    </a>
                    <a href="#" id="youtube" aria-label="YouTube" target="_blank">
                      <svg class="social-icon">
                        <use xlink:href="#icon-youtube" />
                      </svg>
                    </a>
                  </p>
                  <p class="hashtag">#USAFSpaceandMissileMuseum</p>
                </div>
              </div>
            </div>
          </div>
        </section>
      </article>
    </div>
  </main>
<?php get_footer();