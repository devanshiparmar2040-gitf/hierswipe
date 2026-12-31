<?php
require_once __DIR__ . '/includes/bootstrap.php';

if ($user = current_user()) {
    redirect_to(post_login_redirect((int)$user['id']));
}

$pageTitle = 'Efficient Recruitment Processes';
include __DIR__ . '/components/head.php';
?>
<div class="hs-landing-page">
  <!-- Sticky Glass Navbar -->
  <header class="hs-landing-nav sticky-top">
    <div class="container d-flex align-items-center justify-content-between py-3">
      <a href="<?= e(url('index.php')) ?>" class="d-flex align-items-center">
        <img src="<?= e(asset('img/logo.svg')) ?>" alt="HireSwipe" height="36">
      </a>
      <div class="d-flex align-items-center gap-2">
        <a href="<?= e(url('auth/login.php')) ?>" class="btn btn-outline-navy btn-sm px-3 py-2">Sign in</a>
        <a href="<?= e(url('auth/register.php')) ?>" class="btn btn-orange btn-sm px-3 py-2">
          Get Started <i class="bi bi-arrow-right ms-1"></i>
        </a>
      </div>
    </div>
  </header>

  <div class="container py-4 py-md-5">
    <!-- Hero Section -->
    <section class="hs-hero mb-5">
      <div class="hs-hero-grid-overlay"></div>
      <div class="row align-items-center g-5 position-relative" style="z-index:2;">
        <div class="col-lg-7">
          <span class="hs-hero-badge mb-3">
            <span class="hs-pulse-dot"></span>
            Efficient recruitment processes
          </span>
          <h1 class="display-4 fw-bold lh-sm mb-3 hs-hero-title">
            Swipe right on your next <span class="hs-text-gradient">great hire</span> or dream job.
          </h1>
          <p class="lead hs-hero-sub mb-4" style="max-width:540px;">
            No noisy job boards or endless CV piles. HireSwipe connects employers and job seekers one clean card at a time — and automatically launches a Jitsi video interview link when both sides match.
          </p>
          <div class="d-flex flex-wrap gap-3">
            <a href="<?= e(url('auth/register.php')) ?>" class="btn btn-orange btn-lg px-4">
              <i class="bi bi-person-plus-fill me-2"></i>Create Free Account
            </a>
            <a href="<?= e(url('auth/login.php')) ?>" class="btn hs-btn-glass btn-lg px-4">
              Sign in <i class="bi bi-arrow-right ms-1"></i>
            </a>
          </div>
          <div class="d-flex flex-wrap gap-4 mt-4 pt-2 small hs-hero-checks">
            <span><i class="bi bi-check-circle-fill text-orange me-1"></i> 14-day free trial</span>
            <span><i class="bi bi-check-circle-fill text-orange me-1"></i> Employer &amp; Seeker in one login</span>
            <span><i class="bi bi-check-circle-fill text-orange me-1"></i> Built-in Jitsi video links</span>
          </div>
        </div>

        <div class="col-lg-5">
          <div class="hs-hero-preview-wrap mx-auto">
            <div class="hs-hero-preview-back"></div>
            <div class="hs-hero-preview-card">
              <div class="hs-hero-match-pill">
                <i class="bi bi-stars text-orange"></i> Instant Match Ready
              </div>
              <div class="d-flex align-items-center justify-content-between mb-3">
                <div class="d-flex align-items-center gap-3">
                  <img src="<?= e(asset('img/default-company.svg')) ?>" alt="" width="50" height="50" class="rounded-3 border">
                  <div>
                    <div class="fw-bold text-navy">PHP Full-Stack Developer</div>
                    <div class="small text-muted">HarbourTech Solutions</div>
                  </div>
                </div>
                <span class="badge badge-soft-orange rounded-pill px-3 py-2">Hybrid</span>
              </div>
              <div class="d-flex flex-wrap gap-2 mb-3">
                <span class="hs-swipe-chip"><i class="bi bi-briefcase"></i> Full time</span>
                <span class="hs-swipe-chip"><i class="bi bi-award"></i> 3+ yrs</span>
                <span class="hs-swipe-chip salary"><i class="bi bi-cash-stack"></i> $105,000</span>
              </div>
              <p class="small text-muted mb-3">Build modern PHP 8 and MySQL web applications with responsive Bootstrap frontends.</p>
              <div class="d-flex justify-content-center gap-4 pt-2 border-top">
                <span class="hs-action-circle reject" style="width:52px;height:52px;font-size:1.25rem;"><i class="bi bi-x-lg"></i></span>
                <span class="hs-action-circle accept" style="width:52px;height:52px;font-size:1.25rem;"><i class="bi bi-heart-fill"></i></span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Feature Cards -->
    <section class="mb-5">
      <div class="text-center mb-4">
        <span class="badge rounded-pill badge-soft-navy px-3 py-2 mb-2">Built for Modern Teams &amp; Talent</span>
        <h2 class="h3 fw-bold text-navy mb-2">Everything you need to hire or get hired faster</h2>
        <p class="text-muted small mx-auto" style="max-width:520px;">One streamlined workspace designed to remove friction from discovery to live video interview.</p>
      </div>
      <div class="row g-4">
        <div class="col-md-4">
          <div class="hs-feature-card h-100">
            <div class="hs-feature-icon bg-navy-soft text-navy mb-3">
              <i class="bi bi-building-check"></i>
            </div>
            <h5 class="fw-bold text-navy mb-2">For Employers</h5>
            <p class="text-muted small mb-0">Complete guided setup, post jobs with map pins, swipe candidates one by one, search &amp; invite talent, and download applicant CVs securely.</p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="hs-feature-card h-100">
            <div class="hs-feature-icon bg-orange-soft text-orange mb-3">
              <i class="bi bi-person-workspace"></i>
            </div>
            <h5 class="fw-bold text-navy mb-2">For Job Seekers</h5>
            <p class="text-muted small mb-0">Build your profile step by step with up to 5 work tickets and PDF CV. Swipe jobs, accept invitations, and track applications cleanly.</p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="hs-feature-card h-100">
            <div class="hs-feature-icon bg-success bg-opacity-10 text-success mb-3">
              <i class="bi bi-camera-video-fill"></i>
            </div>
            <h5 class="fw-bold text-navy mb-2">Instant Matches &amp; Interviews</h5>
            <p class="text-muted small mb-0">When both sides show interest or an invitation is accepted, HireSwipe creates an interview with a unique Jitsi Meet link automatically.</p>
          </div>
        </div>
      </div>
    </section>

    <!-- Bottom CTA Banner -->
    <section class="hs-cta-banner p-4 p-md-5 mb-4 d-flex flex-wrap align-items-center justify-content-between gap-3">
      <div>
        <span class="badge rounded-pill badge-soft-orange mb-2 px-3 py-1">Quick Start</span>
        <h5 class="fw-bold text-navy mb-1">Ready to explore HireSwipe?</h5>
        <p class="small text-muted mb-0">Sign in with a sample account on the login page, or create your own free account with a 14-day trial.</p>
      </div>
      <div class="d-flex flex-wrap gap-2">
        <a href="<?= e(url('auth/login.php')) ?>" class="btn btn-navy px-4">Open Sign In</a>
        <a href="<?= e(url('auth/register.php')) ?>" class="btn btn-orange px-4">Start Free Trial</a>
      </div>
    </section>

    <footer class="text-center text-muted small py-3 border-top">
      &copy; <?= date('Y') ?> HireSwipe &mdash; Modern Recruitment Platform
    </footer>
  </div>
</div>
<?php include __DIR__ . '/components/footer.php'; ?>
