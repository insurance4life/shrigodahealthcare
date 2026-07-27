<!-- ============================================================
     NAVBAR
============================================================ -->
<nav id="mainNav" class="navbar navbar-expand-lg navbar_mob">
  <div class="container">
    <a class="navbar-brand" href="{{ url('/') }}" aria-label="BeyondSure home">
      <img class="brand-logo" src="{{ asset('/BeyondSure-Logo-2.png') }}" alt="BeyondSure">
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav mx-auto gap-lg-4 gap-2 py-3 py-lg-0">
        <li class="nav-item"><a class="nav-link-custom" href="{{ url('/') }}">Home</a></li>
        <li class="nav-item"><a class="nav-link-custom" href="{{ url('/#services') }}">Services</a></li>
        <li class="nav-item d-none"><a class="nav-link-custom" href="{{ url('/#whyUs') }}">About</a></li>
        <li class="nav-item d-none"><a class="nav-link-custom" href="{{ url('/#blog') }}">Health News</a></li>
        <li class="nav-item"><a class="nav-link-custom" href="{{ url('/#footer') }}">Contact</a></li>
      </ul>
      <div class="d-flex gap-2 mt-3 mt-lg-0 d-none">
        <a href="tel:+18001234567" class="btn-outline-bs"><i class="fas fa-phone-alt"></i> +1 800 123 4567</a>
        <a href="{{ url('/#appointment') }}" class="btn-primary-bs d-none d-lg-inline-flex">Book Appointment</a>
      </div>
    </div>
  </div>
</nav>
