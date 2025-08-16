@extends('layouts.app')

@section('title','price page title')

@section('description', 'price page services')
@section('breadcums','Price')
@section('breadcums-heading','Price Details')

@section('content')

 <!-- Pricing Section -->
    <section id="pricing" class="pricing section">

      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <span class="description-title">Pricing</span>
        <h2>Pricing</h2>
        <p>Necessitatibus eius consequatur ex aliquid fuga eum quidem sint consectetur velit</p>
      </div><!-- End Section Title -->

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="pricing-toggle-container mb-5" data-aos="zoom-in" data-aos-delay="150">
          <div class="pricing-toggle d-inline-flex align-items-center gap-3 px-3 py-2 rounded-pill">
            <span class="monthly active">Monthly</span>
            <label class="switch m-0">
              <input type="checkbox" aria-label="Toggle pricing">
              <span class="slider"></span>
            </label>
            <span class="yearly">Yearly</span>
          </div>
          <p class="hint mt-3 mb-0 small">Lorem ipsum dolor sit amet, consectetur adipiscing elit sed do eiusmod tempor.</p>
        </div>

        <div class="row gy-4">

          <div class="col-lg-4" data-aos="fade-up" data-aos-delay="200">
            <article class="price-card h-100">
              <div class="card-head">
                <span class="badge-title">Starter</span>
                <h3 class="title">Lorem Dolor Sit</h3>
                <p class="subtitle">Ut enim ad minim veniam quis nostrud exercitation ullamco laboris.</p>
                <div class="price-wrap">
                  <span class="price price-monthly"><sup>$</sup>12<span class="period">/mo</span></span>
                  <span class="price price-yearly"><sup>$</sup>120<span class="period">/yr</span></span>
                </div>
              </div>

              <ul class="feature-list list-unstyled mb-4">
                <li><i class="bi bi-check-circle"></i> Lorem ipsum dolor amet</li>
                <li><i class="bi bi-check-circle"></i> Consectetur adipiscing elit</li>
                <li><i class="bi bi-check-circle"></i> Sed do eiusmod tempor</li>
                <li class="muted"><i class="bi bi-dash-circle"></i> Incididunt ut labore</li>
                <li class="muted"><i class="bi bi-dash-circle"></i> Dolore magna aliqua</li>
              </ul>

              <div class="cta">
                <a href="#" class="btn btn-choose w-100">Get Started</a>
              </div>
            </article><!-- End Pricing Item -->
          </div>

          <div class="col-lg-4" data-aos="fade-up" data-aos-delay="250">
            <article class="price-card featured h-100 position-relative">
              <div class="ribbon"><i class="bi bi-star-fill"></i> Popular</div>

              <div class="card-head">
                <span class="badge-title">Pro</span>
                <h3 class="title">Cras Aenean Quam</h3>
                <p class="subtitle">Duis aute irure dolor in reprehenderit in voluptate velit esse cillum.</p>
                <div class="price-wrap">
                  <span class="price price-monthly"><sup>$</sup>29<span class="period">/mo</span></span>
                  <span class="price price-yearly"><sup>$</sup>290<span class="period">/yr</span></span>
                </div>
              </div>

              <ul class="feature-list list-unstyled mb-4">
                <li><i class="bi bi-check-circle"></i> Excepteur sint occaecat</li>
                <li><i class="bi bi-check-circle"></i> Cupidatat non proident</li>
                <li><i class="bi bi-check-circle"></i> Sunt in culpa qui officia</li>
                <li><i class="bi bi-check-circle"></i> Deserunt mollit anim id</li>
                <li><i class="bi bi-check-circle"></i> Est laborum commodo</li>
              </ul>

              <div class="cta">
                <a href="#" class="btn btn-choose w-100">Choose Pro</a>
              </div>
            </article><!-- End Pricing Item -->
          </div>

          <div class="col-lg-4" data-aos="fade-up" data-aos-delay="300">
            <article class="price-card h-100">
              <div class="card-head">
                <span class="badge-title">Business</span>
                <h3 class="title">Porta Parturient</h3>
                <p class="subtitle">Quis autem vel eum iure reprehenderit qui in ea voluptate velit esse.</p>
                <div class="price-wrap">
                  <span class="price price-monthly"><sup>$</sup>59<span class="period">/mo</span></span>
                  <span class="price price-yearly"><sup>$</sup>590<span class="period">/yr</span></span>
                </div>
              </div>

              <ul class="feature-list list-unstyled mb-4">
                <li><i class="bi bi-check-circle"></i> Quam nihil molestiae</li>
                <li><i class="bi bi-check-circle"></i> Consequatur vel illum</li>
                <li><i class="bi bi-check-circle"></i> Qui dolorem eum fugiat</li>
                <li><i class="bi bi-check-circle"></i> Quis nostrum exercitationem</li>
                <li><i class="bi bi-check-circle"></i> Ullam corporis suscipit</li>
              </ul>

              <div class="cta">
                <a href="#" class="btn btn-choose w-100">Start Business</a>
              </div>
            </article><!-- End Pricing Item -->
          </div>

        </div>

      </div>

    </section><!-- /Pricing Section -->

    <!-- Faq Section -->
    <section id="faq" class="faq section">

      <div class="container">

        <div class="row justify-content-center">

          <div class="col-lg-10" data-aos="fade-up" data-aos-delay="100">

            <div class="faq-container">

              <div class="faq-item faq-active">
                <h3>Non consectetur a erat nam at lectus urna duis?</h3>
                <div class="faq-content">
                  <p>Feugiat pretium nibh ipsum consequat. Tempus iaculis urna id volutpat lacus laoreet non curabitur gravida. Venenatis lectus magna fringilla urna porttitor rhoncus dolor purus non.</p>
                </div>
                <i class="faq-toggle bi bi-chevron-right"></i>
              </div><!-- End Faq item-->

              <div class="faq-item">
                <h3>Feugiat scelerisque varius morbi enim nunc faucibus?</h3>
                <div class="faq-content">
                  <p>Dolor sit amet consectetur adipiscing elit pellentesque habitant morbi. Id interdum velit laoreet id donec ultrices. Fringilla phasellus faucibus scelerisque eleifend donec pretium. Est pellentesque elit ullamcorper dignissim. Mauris ultrices eros in cursus turpis massa tincidunt dui.</p>
                </div>
                <i class="faq-toggle bi bi-chevron-right"></i>
              </div><!-- End Faq item-->

              <div class="faq-item">
                <h3>Dolor sit amet consectetur adipiscing elit pellentesque?</h3>
                <div class="faq-content">
                  <p>Eleifend mi in nulla posuere sollicitudin aliquam ultrices sagittis orci. Faucibus pulvinar elementum integer enim. Sem nulla pharetra diam sit amet nisl suscipit. Rutrum tellus pellentesque eu tincidunt. Lectus urna duis convallis convallis tellus. Urna molestie at elementum eu facilisis sed odio morbi quis</p>
                </div>
                <i class="faq-toggle bi bi-chevron-right"></i>
              </div><!-- End Faq item-->

              <div class="faq-item">
                <h3>Ac odio tempor orci dapibus. Aliquam eleifend mi in nulla?</h3>
                <div class="faq-content">
                  <p>Dolor sit amet consectetur adipiscing elit pellentesque habitant morbi. Id interdum velit laoreet id donec ultrices. Fringilla phasellus faucibus scelerisque eleifend donec pretium. Est pellentesque elit ullamcorper dignissim. Mauris ultrices eros in cursus turpis massa tincidunt dui.</p>
                </div>
                <i class="faq-toggle bi bi-chevron-right"></i>
              </div><!-- End Faq item-->

              <div class="faq-item">
                <h3>Tempus quam pellentesque nec nam aliquam sem et tortor?</h3>
                <div class="faq-content">
                  <p>Molestie a iaculis at erat pellentesque adipiscing commodo. Dignissim suspendisse in est ante in. Nunc vel risus commodo viverra maecenas accumsan. Sit amet nisl suscipit adipiscing bibendum est. Purus gravida quis blandit turpis cursus in</p>
                </div>
                <i class="faq-toggle bi bi-chevron-right"></i>
              </div><!-- End Faq item-->

              <div class="faq-item">
                <h3>Perspiciatis quod quo quos nulla quo illum ullam?</h3>
                <div class="faq-content">
                  <p>Enim ea facilis quaerat voluptas quidem et dolorem. Quis et consequatur non sed in suscipit sequi. Distinctio ipsam dolore et.</p>
                </div>
                <i class="faq-toggle bi bi-chevron-right"></i>
              </div><!-- End Faq item-->

            </div>

          </div><!-- End Faq Column-->

        </div>

      </div>

    </section><!-- /Faq Section -->

@endsection