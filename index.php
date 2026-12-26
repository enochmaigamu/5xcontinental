<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>5X Continental Ltd | Multi-Sector Solutions & ICT Innovation</title>
<meta name="description" content="5X Continental Ltd is a multi-sector company in Nigeria delivering technology-driven solutions in ICT, Healthcare, Education, Transportation, and Agriculture.">
<meta name="keywords" content="5X Continental, ICT Nigeria, software development, healthcare systems, education tech, transportation logistics, agriculture tech, digital invoicing, Kaduna">
<meta name="author" content="5X Continental Ltd">
<meta name="robots" content="index, follow">
<meta property="og:title" content="5X Continental Ltd - Multi-Sector Solutions">
<meta property="og:description" content="Diversified, technology-driven solutions across ICT, healthcare, education, transportation, and agriculture.">
<meta property="og:type" content="website">
<meta property="og:url" content="https://5x.kuj.com.ng">
<link rel="canonical" href="https://5x.kuj.com.ng">

<!-- Bootstrap & Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
<!-- AOS Animations -->
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
<!-- Google Fonts -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

<style>
  :root {
    --primary-dark: #0b1e36;
    --primary: #14375e;
    --primary-light: #1e4f7a;
    --accent: #f5a623;
    --accent-light: #fcd68b;
    --accent-hover: #e0951a;
    --bg-body: #f9fafc;
    --surface: #ffffff;
    --text-main: #1e2a3a;
    --text-muted: #5a6b7e;
    --border-light: #e9edf4;
    --shadow-sm: 0 8px 24px rgba(10, 30, 60, 0.06);
    --shadow-md: 0 20px 48px -12px rgba(10, 30, 60, 0.2);
    --shadow-lg: 0 30px 64px -16px rgba(10, 30, 60, 0.25);
    --radius-card: 1.5rem;
    --radius-sm: 0.9rem;
    --transition: 0.3s cubic-bezier(0.22, 1, 0.36, 1);
    
    --section-about: #eef4fb;
    --section-services: #fef7ed;
    --section-projects: #eaf3ee;
    --section-values: #f9f0f3;
    --section-ceo: #f2f5e6;
    --section-contact: #fceef2;
  }

  * { margin: 0; padding: 0; box-sizing: border-box; }

  body {
    font-family: 'Inter', system-ui, -apple-system, sans-serif;
    background: var(--bg-body);
    color: var(--text-main);
    line-height: 1.7;
    scroll-behavior: smooth;
    overflow-x: hidden;
  }

  h1, h2, h3, h4, h5, h6 {
    font-weight: 700;
    letter-spacing: -0.02em;
    color: var(--primary-dark);
  }

  /* ---------- NAVBAR ---------- */
  .navbar {
    background: var(--primary-dark) !important;
    padding: 1rem 0;
    border-bottom: 3px solid var(--accent);
    transition: var(--transition);
    box-shadow: 0 4px 30px rgba(0, 0, 0, 0.1);
  }
  .navbar-brand {
    font-weight: 800;
    font-size: 1.8rem;
    color: #fff !important;
    display: flex;
    align-items: center;
    gap: 0.6rem;
    letter-spacing: -0.03em;
  }
  .navbar-brand i {
    color: var(--accent);
    font-size: 2rem;
  }
  .navbar .nav-link {
    color: rgba(255, 255, 255, 0.85) !important;
    font-weight: 500;
    font-size: 0.92rem;
    padding: 0.6rem 1rem !important;
    border-radius: 2rem;
    transition: var(--transition);
    display: flex;
    align-items: center;
    gap: 0.4rem;
  }
  .navbar .nav-link i {
    font-size: 1rem;
    color: var(--accent-light);
    transition: var(--transition);
  }
  .navbar .nav-link:hover {
    background: rgba(255, 255, 255, 0.08);
    color: #fff !important;
    transform: translateY(-2px);
  }
  .navbar .nav-link:hover i {
    color: var(--accent);
  }
  .navbar-toggler {
    border: 1px solid rgba(255, 255, 255, 0.3);
    padding: 0.5rem 0.8rem;
    background: rgba(255, 255, 255, 0.05);
    border-radius: 0.5rem;
  }
  .navbar-toggler-icon {
    filter: invert(1);
  }

  /* ---------- HERO ---------- */
  .hero {
    background: linear-gradient(115deg, rgba(11, 30, 54, 0.94) 0%, rgba(20, 55, 94, 0.9) 100%),
                url('https://images.unsplash.com/photo-1498050108023-c5249f4df085?ixlib=rb-4.0.3&auto=format&fit=crop&w=1470&q=80') no-repeat center center/cover;
    color: white;
    padding: 10rem 0 9rem;
    position: relative;
    text-align: center;
    border-bottom: 4px solid var(--accent);
  }
  .hero h1 {
    font-size: 3.8rem;
    font-weight: 800;
    text-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
    letter-spacing: -0.04em;
    margin-bottom: 1.2rem;
  }
  .hero p.lead {
    font-size: 1.5rem;
    max-width: 820px;
    margin: 0 auto 2rem;
    text-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
    font-weight: 400;
    color: rgba(255, 255, 255, 0.9);
  }
  .hero .tech-badges {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 0.8rem;
    margin-top: 2rem;
  }
  .hero .tech-badges span {
    background: rgba(255, 255, 255, 0.08);
    backdrop-filter: blur(8px);
    padding: 0.6rem 1.4rem;
    border-radius: 2rem;
    border: 1px solid rgba(245, 166, 35, 0.4);
    font-size: 0.95rem;
    font-weight: 500;
    color: #fff;
    display: flex;
    align-items: center;
    gap: 0.5rem;
    transition: var(--transition);
  }
  .hero .tech-badges span:hover {
    background: rgba(245, 166, 35, 0.2);
    border-color: var(--accent);
    transform: translateY(-3px);
  }
  .hero .tech-badges i {
    color: var(--accent);
    font-size: 1.1rem;
  }

  /* ---------- SECTION TITLES ---------- */
  .section-title {
    font-weight: 800;
    font-size: 2.5rem;
    color: var(--primary-dark);
    position: relative;
    display: inline-block;
    margin-bottom: 3rem;
    letter-spacing: -0.03em;
  }
  .section-title i {
    color: var(--accent);
    margin-right: 0.8rem;
    font-size: 2.2rem;
    vertical-align: middle;
  }
  .section-title::after {
    content: '';
    position: absolute;
    bottom: -14px;
    left: 0;
    width: 80px;
    height: 5px;
    background: var(--accent);
    border-radius: 4px;
  }
  .section-title.text-center::after {
    left: 50%;
    transform: translateX(-50%);
  }

  /* ---------- CARDS ---------- */
  .card {
    border: none;
    border-radius: var(--radius-card);
    background: var(--surface);
    box-shadow: var(--shadow-sm);
    transition: var(--transition);
    padding: 2rem 1.8rem;
    height: 100%;
    border: 1px solid var(--border-light);
  }
  .card:hover {
    transform: translateY(-8px);
    box-shadow: var(--shadow-md);
    border-color: transparent;
  }
  .card h5 {
    font-weight: 700;
    color: var(--primary-dark);
    display: flex;
    align-items: center;
    gap: 0.8rem;
    margin-bottom: 1.2rem;
    font-size: 1.35rem;
  }
  .card h5 i {
    color: var(--accent);
    font-size: 1.8rem;
  }
  .card ul {
    padding-left: 1.2rem;
    margin-bottom: 0;
  }
  .card ul li {
    margin-bottom: 0.5rem;
    color: var(--text-muted);
    font-size: 0.95rem;
    line-height: 1.6;
  }
  .card ul li::marker {
    color: var(--accent);
    font-weight: bold;
  }

  /* Project card specific */
  .project-card {
    padding: 2rem 2.2rem;
  }
  .project-card h5 {
    font-size: 1.4rem;
    margin-bottom: 0.4rem;
  }
  .project-card .subtitle {
    font-size: 0.9rem;
    color: var(--primary-light);
    font-weight: 600;
    margin-bottom: 1.2rem;
    display: inline-block;
    font-style: italic;
    background: rgba(30, 79, 122, 0.06);
    padding: 0.4rem 1rem;
    border-radius: 2rem;
    border-left: 4px solid var(--accent);
  }
  .project-card p {
    margin-bottom: 0.8rem;
    font-size: 0.95rem;
    color: #2e4057;
    line-height: 1.7;
  }
  .project-card strong {
    color: var(--primary-dark);
    font-weight: 700;
  }

  /* ---------- TESTIMONIALS ---------- */
  .testimonial {
    background: var(--surface);
    border-left: 6px solid var(--accent);
    padding: 2rem 2rem 1.6rem;
    border-radius: var(--radius-sm);
    box-shadow: var(--shadow-sm);
    margin-bottom: 1.5rem;
    transition: var(--transition);
    height: 100%;
    border: 1px solid var(--border-light);
    border-left-width: 6px;
    border-left-color: var(--accent);
  }
  .testimonial:hover {
    border-left-width: 8px;
    background: #fffdf9;
    box-shadow: var(--shadow-md);
    transform: translateY(-4px);
  }
  .testimonial p {
    font-style: italic;
    font-size: 1.05rem;
    color: #2c3e50;
    margin-bottom: 1rem;
    line-height: 1.7;
  }
  .testimonial h6 {
    font-weight: 700;
    color: var(--primary-dark);
    margin: 0;
    font-size: 1rem;
    display: flex;
    align-items: center;
    gap: 0.5rem;
  }
  .testimonial h6::before {
    content: '-';
    color: var(--accent);
    font-weight: 700;
    font-size: 1.2rem;
  }

  /* ---------- BUTTONS & FORMS ---------- */
  .btn-primary {
    background: var(--primary-dark);
    border: none;
    padding: 0.9rem 2.2rem;
    font-weight: 600;
    border-radius: 3rem;
    transition: var(--transition);
    box-shadow: 0 8px 24px rgba(11, 30, 54, 0.25);
    display: inline-flex;
    align-items: center;
    gap: 0.6rem;
    font-size: 1rem;
    color: #fff;
  }
  .btn-primary:hover {
    background: var(--primary-light);
    box-shadow: 0 12px 32px rgba(11, 30, 54, 0.35);
    transform: translateY(-3px);
    color: #fff;
  }
  .form-control {
    border-radius: 0.9rem;
    border: 1.5px solid var(--border-light);
    padding: 0.9rem 1.3rem;
    font-size: 0.95rem;
    background: #ffffff;
    transition: var(--transition);
    color: var(--text-main);
  }
  .form-control:focus {
    border-color: var(--accent);
    box-shadow: 0 0 0 4px rgba(245, 166, 35, 0.12);
    outline: none;
  }

  /* ---------- SOCIAL ICONS ---------- */
  .social-icon {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 48px;
    height: 48px;
    background: rgba(11, 30, 54, 0.04);
    border-radius: 50%;
    margin: 0 0.4rem;
    color: var(--primary-dark);
    font-size: 1.4rem;
    transition: var(--transition);
    text-decoration: none;
    border: 1px solid transparent;
  }
  .social-icon:hover {
    background: var(--accent);
    color: #fff;
    transform: translateY(-5px) scale(1.05);
    box-shadow: 0 12px 24px rgba(245, 166, 35, 0.3);
    border-color: var(--accent);
  }

  /* ---------- FLOATING BUTTONS ---------- */
  #backToTop {
    position: fixed;
    bottom: 30px;
    right: 30px;
    background: var(--accent);
    color: #fff;
    border: none;
    border-radius: 50%;
    width: 54px;
    height: 54px;
    font-size: 1.8rem;
    display: none;
    align-items: center;
    justify-content: center;
    z-index: 99;
    cursor: pointer;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.25);
    transition: var(--transition);
    opacity: 0.9;
  }
  #backToTop:hover {
    background: var(--primary-dark);
    transform: scale(1.08);
    opacity: 1;
  }
  #whatsappBtn {
    position: fixed;
    bottom: 100px;
    right: 30px;
    background: #25D366;
    color: white;
    border-radius: 50%;
    width: 62px;
    height: 62px;
    font-size: 2.1rem;
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 100;
    cursor: pointer;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
    transition: var(--transition);
    text-decoration: none;
  }
  #whatsappBtn:hover {
    transform: scale(1.1);
    box-shadow: 0 14px 36px rgba(37, 211, 102, 0.5);
    color: #fff;
  }

  /* ---------- FOOTER ---------- */
  footer {
    background: var(--primary-dark);
    color: rgba(255, 255, 255, 0.8);
    padding: 3rem 0;
    border-top: 4px solid var(--accent);
    font-size: 0.95rem;
    text-align: center;
  }
  footer i {
    color: var(--accent);
  }

  /* ---------- MISC ADJUSTMENTS ---------- */
  .bg-soft-about { background: var(--section-about); }
  .bg-soft-services { background: var(--section-services); }
  .bg-soft-projects { background: var(--section-projects); }
  .bg-soft-values { background: var(--section-values); }
  .bg-soft-ceo { background: var(--section-ceo); }
  .bg-soft-contact { background: var(--section-contact); }

  .form-message {
    padding: 1rem 1.4rem;
    border-radius: 0.9rem;
    margin-bottom: 1.5rem;
    font-weight: 500;
    font-size: 0.95rem;
  }
  .form-success {
    background: #e3f5ea;
    color: #0c5a2e;
    border-left: 6px solid #2e9e5b;
  }
  .form-error {
    background: #fce8e8;
    color: #a1232b;
    border-left: 6px solid #d6454d;
  }

  .ceo-card ul {
    list-style: none;
    padding-left: 0;
  }
  .ceo-card ul li {
    padding: 0.6rem 0 0.6rem 2rem;
    position: relative;
    border-bottom: 1px dashed rgba(0, 0, 0, 0.06);
    font-size: 0.95rem;
  }
  .ceo-card ul li:last-child {
    border-bottom: none;
  }
  .ceo-card ul li::before {
    content: '?';
    color: var(--accent);
    font-weight: 700;
    position: absolute;
    left: 0;
    font-size: 1.1rem;
  }

  /* ---------- SERVICE DETAIL CARDS ---------- */
  .service-detail {
    padding: 2.2rem 2rem;
  }
  .service-detail h5 {
    font-size: 1.5rem;
    margin-bottom: 0.6rem;
    color: var(--primary-dark);
  }
  .service-detail .service-intro {
    font-size: 0.98rem;
    color: var(--text-muted);
    margin-bottom: 1.2rem;
    font-style: italic;
    border-left: 4px solid var(--accent);
    padding-left: 1rem;
    line-height: 1.7;
  }
  .service-detail h6 {
    font-size: 0.95rem;
    font-weight: 700;
    color: var(--primary-light);
    text-transform: uppercase;
    letter-spacing: 0.05em;
    margin-top: 1.4rem;
    margin-bottom: 0.6rem;
  }
  .service-detail ul {
    padding-left: 1.2rem;
  }
  .service-detail ul li {
    font-size: 0.93rem;
    margin-bottom: 0.4rem;
    color: var(--text-muted);
  }
  .service-detail .outcome {
    background: rgba(30, 79, 122, 0.05);
    border-radius: 0.9rem;
    padding: 1rem 1.3rem;
    font-size: 0.92rem;
    color: #1e3a5f;
    margin-top: 1.4rem;
    border-left: 4px solid var(--primary-light);
  }
  .service-detail .outcome strong {
    color: var(--primary-dark);
  }

  /* ---------- VALUE DETAIL CARDS ---------- */
  .value-detail {
    padding: 2.2rem 2rem;
  }
  .value-detail h5 {
    font-size: 1.4rem;
    margin-bottom: 0.8rem;
  }
  .value-detail p {
    font-size: 0.98rem;
    color: var(--text-muted);
    line-height: 1.7;
  }

  /* ---------- RESPONSIVE ---------- */
  @media (max-width: 991px) {
    .hero h1 { font-size: 3rem; }
    .hero p.lead { font-size: 1.25rem; }
    .section-title { font-size: 2.1rem; }
  }
  @media (max-width: 768px) {
    .hero { padding: 7rem 0 6rem; }
    .hero h1 { font-size: 2.4rem; }
    .hero p.lead { font-size: 1.1rem; }
    .section-title { font-size: 1.9rem; }
    .navbar-brand { font-size: 1.4rem; }
    .card { padding: 1.6rem; }
    .service-detail { padding: 1.6rem; }
    .hero .tech-badges span { font-size: 0.85rem; padding: 0.5rem 1rem; }
  }
</style>
</head>
<body>

<!-- ========== NAVBAR ========== -->
<nav class="navbar navbar-expand-lg sticky-top">
  <div class="container">
    <a class="navbar-brand" href="#"><i class="bi bi-cpu"></i> 5X Continental</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu" aria-controls="navMenu" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navMenu">
      <ul class="navbar-nav ms-auto gap-1">
        <li class="nav-item"><a class="nav-link" href="#about"><i class="bi bi-info-circle-fill"></i> About</a></li>
        <li class="nav-item"><a class="nav-link" href="#services"><i class="bi bi-gear-fill"></i> Services</a></li>
        <li class="nav-item"><a class="nav-link" href="#projects"><i class="bi bi-collection-fill"></i> Projects</a></li>
        <li class="nav-item"><a class="nav-link" href="#values"><i class="bi bi-stars"></i> Values</a></li>
                <li class="nav-item"><a class="nav-link" href="#testimonials"><i class="bi bi-chat-quote-fill"></i> Reviews</a></li>
        <li class="nav-item"><a class="nav-link" href="#contact"><i class="bi bi-telephone-fill"></i> Contact</a></li>
      </ul>
    </div>
  </div>
</nav>

<!-- ========== HERO ========== -->
<section class="hero">
  <div class="container" data-aos="fade-down">
    <h1>Diversified. Technology-Driven. Sustainable.</h1>
    <p class="lead">Delivering innovative solutions across ICT, Healthcare, Education, Transportation & Agriculture.</p>
    <div class="tech-badges">
      <span><i class="bi bi-code-slash"></i> Custom Software</span>
      <span><i class="bi bi-database"></i> Database Systems</span>
      <span><i class="bi bi-phone"></i> Web Apps</span>
      <span><i class="bi bi-shield-lock"></i> Cybersecurity</span>
      <span><i class="bi bi-graph-up-arrow"></i> Data Analytics</span>
    </div>
  </div>
</section>

<!-- ========== ABOUT ========== -->
<section id="about" class="py-5 bg-soft-about">
  <div class="container">
    <div class="text-center mb-5">
      <h2 class="section-title text-center"><i class="bi bi-info-circle"></i> About Us</h2>
    </div>
    <div class="card border-0 shadow-sm" data-aos="fade-up">
      <div class="row g-4 align-items-center">
        <div class="col-lg-7">
          <h5><i class="bi bi-building"></i> Corporate Overview</h5>
          <ul class="list-unstyled mt-3">
            <li class="mb-2"><strong>Company Name:</strong> 5X Continental Ltd</li>
            <li class="mb-2"><strong>RC Number:</strong> 1832835</li>
            <li class="mb-2"><strong>Date of Incorporation:</strong> 21st August, 2021</li>
            <li class="mb-2"><strong>Company Type:</strong> Limited Liability Company</li>
            <li class="mb-2"><strong>Email:</strong> info@kuj.com.ng</li>
            <li class="mb-2"><strong>Website:</strong> 5x.kuj.com.ng</li>
          </ul>
        </div>
        <div class="col-lg-5">
          <div class="p-4 rounded-4" style="background: rgba(20, 55, 94, 0.04); border-left: 6px solid var(--accent);">
            <p class="mb-0" style="font-size: 1.05rem; color: #1e3a5f; line-height: 1.8;">
              <i class="bi bi-quote fs-3 me-2" style="color: var(--accent);"></i>
              5X Continental Ltd is a duly incorporated Nigerian company established to provide diversified, technology-driven, and sustainable solutions across key sectors of the economy. Since its registration in 2021, the company has operated as a multi-sector enterprise delivering services in ICT, transportation, agriculture, education, and healthcare. Our approach combines innovation, operational efficiency, and professional excellence to create measurable impact for businesses, institutions, and government-aligned organizations.
            </p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ========== SERVICES ========== -->
<section id="services" class="py-5 bg-soft-services">
  <div class="container">
    <div class="text-center mb-5">
      <h2 class="section-title text-center"><i class="bi bi-gear-fill"></i> Our Services</h2>
      <p class="text-muted mx-auto" style="max-width: 880px;">
        We deliver professional consulting and ICT solutions across multiple industries, with deep specialization in
        <strong>Healthcare</strong>, <strong>Education</strong>, <strong>Transportation</strong>, <strong>Agriculture</strong>, and <strong>Core ICT</strong>.
        While we serve clients in other sectors, our expertise and focus are strongest in these key areas. Below is a detailed breakdown of how we apply technology to solve real problems in each industry.
      </p>
    </div>

    <div class="row g-4">

      <!-- ICT -->
      <div class="col-lg-12" data-aos="fade-up">
        <div class="card service-detail">
          <h5><i class="bi bi-laptop-fill"></i> Information &amp; Communication Technology (ICT)</h5>
          <p class="service-intro">
            Our core specialty. We design, build, and deploy software systems that automate operations, protect data, and unlock growth for organisations of every size.
          </p>
          <div class="row">
            <div class="col-md-6">
              <h6><i class="bi bi-check2-circle me-1"></i> What we provide</h6>
              <ul>
                <li>Custom software development tailored to your workflows</li>
                <li>Smart system design and deployment (on-site or cloud)</li>
                <li>Digital invoicing &amp; receipting systems with QR verification</li>
                <li>Business process automation and workflow digitisation</li>
                <li>IT consultancy, systems audit, and technology roadmap</li>
                <li>Secure data management and database administration</li>
                <li>Training, retraining, and staff capacity building</li>
                <li>General office practice (typesetting, proofreading, research, online registration)</li>
              </ul>
            </div>
            <div class="col-md-6">
              <h6><i class="bi bi-lightbulb me-1"></i> How we deliver</h6>
              <ul>
                <li>Requirements gathering with stakeholders</li>
                <li>System architecture and database design</li>
                <li>Full-stack development (PHP/Laravel, Node.js, MySQL)</li>
                <li>Security hardening, authentication, and role-based access</li>
                <li>Testing, deployment, and post-launch support</li>
                <li>User training and documentation</li>
              </ul>
            </div>
          </div>
          <div class="outcome">
            <strong>Outcome:</strong> Organisations gain faster operations, transparent records, reduced manual errors, and a secure digital foundation for growth.
          </div>
        </div>
      </div>

      <!-- Healthcare -->
      <div class="col-lg-6" data-aos="fade-up">
        <div class="card service-detail">
          <h5><i class="bi bi-hospital-fill"></i> Healthcare</h5>
          <p class="service-intro">
            We digitise healthcare delivery - from patient records to billing - so hospitals, clinics, and pharmacies can focus on care while technology handles the rest.
          </p>
          <h6><i class="bi bi-check2-circle me-1"></i> What we provide</h6>
          <ul>
            <li>Smart healthcare management systems</li>
            <li>Digital patient record and electronic health records (EHR)</li>
            <li>Appointment scheduling and queue management</li>
            <li>Billing, receipting, and payment automation</li>
            <li>Pharmacy inventory and prescription tracking</li>
            <li>Laboratory result management and reporting dashboards</li>
            <li>Healthcare consultancy and systems integration support</li>
          </ul>
          <h6><i class="bi bi-lightbulb me-1"></i> How we deliver</h6>
          <ul>
            <li>Workflow analysis with clinical and admin staff</li>
            <li>Secure database modelling with encryption</li>
            <li>Role-based access for doctors, nurses, and admins</li>
            <li>Real-time dashboards for management reporting</li>
            <li>On-site training and phased rollout</li>
          </ul>
          <div class="outcome">
            <strong>Outcome:</strong> Reduced waiting times, accurate records, secure patient data, and improved coordination between departments.
          </div>
        </div>
      </div>

      <!-- Education -->
      <div class="col-lg-6" data-aos="fade-up">
        <div class="card service-detail">
          <h5><i class="bi bi-book"></i> Education</h5>
          <p class="service-intro">
            We bring schools, colleges, and training institutions into the digital age with systems that streamline administration and enrich learning.
          </p>
          <h6><i class="bi bi-check2-circle me-1"></i> What we provide</h6>
          <ul>
            <li>Digital learning solutions and e-learning platforms</li>
            <li>Student information and records management systems</li>
            <li>Course enrollment, attendance, and academic records</li>
            <li>Fee tracking, invoicing, and payment integration</li>
            <li>ICT integration in schools and computer lab setup</li>
            <li>Training and skill development programmes for staff</li>
          </ul>
          <h6><i class="bi bi-lightbulb me-1"></i> How we deliver</h6>
          <ul>
            <li>Needs assessment with school administrators</li>
            <li>Centralised database design for students and staff</li>
            <li>Web-based portals for students, parents, and teachers</li>
            <li>Reporting and analytics for performance monitoring</li>
            <li>Deployment, training, and ongoing support</li>
          </ul>
          <div class="outcome">
            <strong>Outcome:</strong> Faster registration, secure academic records, reduced administrative workload, and better student performance tracking.
          </div>
        </div>
      </div>

      <!-- Transportation -->
      <div class="col-lg-6" data-aos="fade-up">
        <div class="card service-detail">
          <h5><i class="bi bi-truck"></i> Transportation</h5>
          <p class="service-intro">
            We help transport and logistics operators gain visibility, control costs, and coordinate fleets with smart digital tools.
          </p>
          <h6><i class="bi bi-check2-circle me-1"></i> What we provide</h6>
          <ul>
            <li>Logistics coordination and dispatch systems</li>
            <li>Fleet management support and tracking dashboards</li>
            <li>Institutional transportation scheduling</li>
            <li>Route optimisation and operational planning tools</li>
            <li>Digital booking, ticketing, and receipting</li>
            <li>Real-time reporting on trips and fuel usage</li>
          </ul>
          <h6><i class="bi bi-lightbulb me-1"></i> How we deliver</h6>
          <ul>
            <li>Operational audit of existing transport workflows</li>
            <li>Design of dispatch and tracking modules</li>
            <li>Integration with GPS and mobile devices where needed</li>
            <li>Dashboards for fleet managers and executives</li>
            <li>Staff training and phased deployment</li>
          </ul>
          <div class="outcome">
            <strong>Outcome:</strong> Lower operational costs, fewer delays, better route planning, and full visibility over fleet and logistics activities.
          </div>
        </div>
      </div>

      <!-- Agriculture -->
      <div class="col-lg-6" data-aos="fade-up">
        <div class="card service-detail">
          <h5><i class="bi bi-emoji-sunglasses"></i> Agriculture</h5>
          <p class="service-intro">
            We apply technology to agribusiness - from farm management to supply chain - to help farmers and agribusinesses increase yield and reduce waste.
          </p>
          <h6><i class="bi bi-check2-circle me-1"></i> What we provide</h6>
          <ul>
            <li>Farm management consultancy and digital tools</li>
            <li>Agribusiness advisory and record keeping systems</li>
            <li>Agricultural technology integration (data capture, sensors)</li>
            <li>Supply chain coordination and inventory tracking</li>
            <li>Market linkage and distribution management</li>
            <li>Reporting dashboards for farm performance</li>
          </ul>
          <h6><i class="bi bi-lightbulb me-1"></i> How we deliver</h6>
          <ul>
            <li>On-site assessment of farm and supply chain operations</li>
            <li>Design of simple, field-friendly digital tools</li>
            <li>Data capture for crops, inputs, and yields</li>
            <li>Coordination platforms for suppliers and buyers</li>
            <li>Training for field staff and management</li>
          </ul>
          <div class="outcome">
            <strong>Outcome:</strong> Better yield tracking, reduced post-harvest losses, improved supply chain coordination, and data-driven farm decisions.
          </div>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- ========== PROJECTS ========== -->
<section id="projects" class="py-5 bg-soft-projects">
  <div class="container">
    <div class="text-center mb-5">
      <h2 class="section-title text-center"><i class="bi bi-collection-fill"></i> Strategic Projects</h2>
      <p class="text-muted mx-auto" style="max-width: 760px;">5X Continental Ltd has successfully delivered digital systems and operational solutions to reputable organizations. Below is a detailed look at our key engagements.</p>
    </div>

    <!-- Project 1 -->
    <div class="card project-card mb-4" data-aos="fade-up">
      <h5><i class="bi bi-building"></i> Ecoblue Waste Management Company Ltd, Kaduna</h5>
      <span class="subtitle"><i class="bi bi-award"></i> Consultant to the Kaduna State Government on Waste Management in Special Work Places</span>
      <p><strong><i class="bi bi-briefcase"></i> Project:</strong> Digital Invoicing and Receipting System</p>
      <p><strong><i class="bi bi-eye"></i> Overview:</strong> Design and deployment of a digital invoicing and receipting platform for waste management billing. Developed to automate revenue collection processes across designated special workplaces and built to enhance transparency, accountability, and efficiency in waste service payments.</p>
      <p><strong><i class="bi bi-bullseye"></i> Objectives:</strong> Eliminate manual invoicing and paper-based receipts; improve revenue tracking and reporting accuracy; enable real-time payment confirmation and receipt generation; reduce revenue leakage and reconciliation errors; support government compliance and audit requirements.</p>
      <p><strong><i class="bi bi-stars"></i> Core Features:</strong> Automated invoice generation (monthly/quarterly billing), unique invoice numbers and receipt ID tracking, real-time payment status updates, QR code verification for receipt authentication, customer database management, search/filter/transaction history tracking, revenue dashboard with analytics and performance reports, role-based access control (Admin, Accounts, Field Officers), downloadable PDF invoices and receipts.</p>
      <p><strong><i class="bi bi-code-square"></i> Technologies:</strong> Backend: PHP / Laravel; Frontend: HTML, CSS, JavaScript; Database: MySQL; Server: XAMPP / Cloud Hosting; Security: Authentication, access control &amp; data validation.</p>
      <p><strong><i class="bi bi-person-gear"></i> Key Role:</strong> System analysis and workflow design; database architecture and revenue logic implementation; backend development for invoice computation; integration of QR code validation system; dashboard UI/UX development; testing, deployment, and administrative training; administrator level control.</p>
      <p><strong><i class="bi bi-graph-up-arrow"></i> Impact:</strong> Improved revenue transparency and accountability; faster invoice processing and payment reconciliation; reduced manual errors and fraud risks; enhanced reporting for government oversight and compliance.</p>
    </div>

    <!-- Project 2 -->
    <div class="card project-card mb-4" data-aos="fade-up">
      <h5><i class="bi bi-building"></i> Teeman International, Kaduna</h5>
      <span class="subtitle"><i class="bi bi-award"></i> Smart Inventory Management System</span>
      <p><strong><i class="bi bi-briefcase"></i> Project:</strong> Smart Inventory Management System</p>
      <p><strong><i class="bi bi-eye"></i> Overview:</strong> Development of a centralized digital inventory system designed to automate stock tracking and reporting, aimed at improving efficiency, accuracy, and transparency in inventory operations.</p>
      <p><strong><i class="bi bi-bullseye"></i> Objectives:</strong> Eliminate manual stock record keeping; reduce stock loss, theft, and discrepancies; enable real-time monitoring of goods; improve decision-making using automated reports.</p>
      <p><strong><i class="bi bi-stars"></i> Core Features:</strong> Product registration and categorization; real-time stock in/out tracking; low-stock alerts and notifications; barcode/QR code integration; automated invoice and receipt generation; multi-user access with role-based permissions; dashboard with analytics and reporting.</p>
      <p><strong><i class="bi bi-code-square"></i> Technologies:</strong> Backend: PHP / Laravel / Node.js; Frontend: HTML, CSS, JavaScript; Database: MySQL; Server: XAMPP / Cloud hosting; Security: User authentication &amp; access control; Access level: Administrator.</p>
      <p><strong><i class="bi bi-person-gear"></i> Key Role:</strong> System design and architecture planning; database structure design; backend development and API integration; frontend interface development; testing and debugging; deployment and user training.</p>
      <p><strong><i class="bi bi-graph-up-arrow"></i> Impact:</strong> Reduced stock errors by 80%; improved inventory processing time; enhanced operational transparency; enabled management to generate real-time reports.</p>
    </div>

    <!-- Project 3 -->
    <div class="card project-card mb-4" data-aos="fade-up">
      <h5><i class="bi bi-building"></i> Best Way Schools, Kaduna</h5>
      <span class="subtitle"><i class="bi bi-award"></i> Student Information Management System</span>
      <p><strong><i class="bi bi-briefcase"></i> Project:</strong> Student Information Management System</p>
      <p><strong><i class="bi bi-eye"></i> Overview:</strong> Design and development of a centralized digital system for managing student records. Built to replace manual documentation and improve administrative efficiency, providing secure access to academic and personal student data.</p>
      <p><strong><i class="bi bi-bullseye"></i> Objectives:</strong> Automate student registration and record management; improve accuracy and reduce paperwork; enable quick retrieval of student information; enhance data security and reporting capabilities.</p>
      <p><strong><i class="bi bi-stars"></i> Core Features:</strong> Student registration and profile management; course enrollment and subject allocation; academic records and result management; attendance tracking; fee/payment tracking module; role-based access (Admin, Lecturer, Staff); report generation (student lists, results, transcripts); search and filter functionality.</p>
      <p><strong><i class="bi bi-code-square"></i> Technologies:</strong> Backend: PHP / Laravel / Node.js; Frontend: HTML, CSS, JavaScript; Database: MySQL; Server: XAMPP / Cloud hosting; Security: Authentication and role-based authorization.</p>
      <p><strong><i class="bi bi-person-gear"></i> Key Role:</strong> Requirement gathering and system analysis; database schema design; backend and frontend development; implementation of authentication system; system testing and debugging; deployment and user orientation.</p>
      <p><strong><i class="bi bi-graph-up-arrow"></i> Impact:</strong> Reduced administrative workload; improved data accuracy and record retrieval speed; strengthened data security; enabled efficient academic performance monitoring; improved student result system; reduced workload on admissions processing.</p>
    </div>

    <!-- Project 4 -->
    <div class="card project-card mb-4" data-aos="fade-up">
      <h5><i class="bi bi-building"></i> EcoPhar Consultancy Ltd</h5>
      <span class="subtitle"><i class="bi bi-award"></i> Real-Time Health Management System</span>
      <p><strong><i class="bi bi-briefcase"></i> Project:</strong> Real-Time Health Management System</p>
      <p><strong><i class="bi bi-eye"></i> Overview:</strong> Development of a digital health management platform for real-time patient data monitoring and hospital operations. Designed to streamline clinical workflows, patient record management, and reporting, supporting fast decision-making through live data updates.</p>
      <p><strong><i class="bi bi-bullseye"></i> Objectives:</strong> Digitize patient medical records; enable real-time access to health information; improve hospital efficiency and coordination; reduce medical record errors and paperwork; strengthen data security and confidentiality.</p>
      <p><strong><i class="bi bi-stars"></i> Core Features:</strong> Patient registration and electronic medical records (EMR); appointment scheduling system; real-time vital signs monitoring integration; doctor and nurse dashboard; prescription and pharmacy management; laboratory test request and result tracking; billing and payment management; role-based access control (Admin, Doctor, Nurse, Lab Technician); automated reporting and analytics.</p>
      <p><strong><i class="bi bi-code-square"></i> Technologies:</strong> Backend: PHP / Laravel / Node.js; Frontend: HTML, CSS, JavaScript; Database: MySQL; API Integration for medical devices; Secure authentication and data encryption.</p>
      <p><strong><i class="bi bi-person-gear"></i> Key Role:</strong> System requirement analysis and architecture design; database modeling and optimization; backend development and API integration; frontend dashboard development; security implementation (authentication &amp; authorization); testing, deployment, and user training.</p>
      <p><strong><i class="bi bi-graph-up-arrow"></i> Impact:</strong> Improved patient record accessibility; reduced waiting time and manual documentation; enhanced coordination between medical departments; increased operational efficiency and service quality.</p>
    </div>

  </div>
</section>

<!-- ========== CORE VALUES ========== -->
<section id="values" class="py-5 bg-soft-values">
  <div class="container">
    <div class="text-center mb-5">
      <h2 class="section-title text-center"><i class="bi bi-stars"></i> Core Values</h2>
      <p class="text-muted mx-auto" style="max-width: 760px;">Our values are the foundation of everything we do. They guide our decisions, shape our culture, and define how we serve our clients and communities.</p>
    </div>
    <div class="row g-4">

      <!-- Integrity (Expanded) -->
      <div class="col-lg-4 col-md-6" data-aos="fade-up">
        <div class="card value-detail h-100">
          <i class="bi bi-shield-fill-check" style="font-size: 2.8rem; color: var(--accent);"></i>
          <h5 class="mt-3">Integrity</h5>
          <p>
            We uphold the highest standards of transparency, honesty, and ethical conduct in every engagement. 
            Our commitment to integrity means we communicate openly with clients, honour our commitments, 
            protect confidential information, and ensure that every solution we deliver is built on trust. 
            We believe that doing the right thing - even when no one is watching - is the only way to build 
            lasting relationships and sustainable success.
          </p>
        </div>
      </div>

      <!-- Excellence (Expanded) -->
      <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="80">
        <div class="card value-detail h-100">
          <i class="bi bi-award-fill" style="font-size: 2.8rem; color: var(--accent);"></i>
          <h5 class="mt-3">Excellence</h5>
          <p>
            We strive for the highest standards in service delivery and performance. Excellence at 5X Continental 
            means going beyond expectations - delivering solutions that are not only functional but also elegant, 
            scalable, and sustainable. We continuously refine our processes, invest in our team's growth, and 
            benchmark against industry best practices. Whether it's a simple invoice system or a complex health 
            management platform, we bring the same level of care, precision, and craftsmanship to every project.
          </p>
        </div>
      </div>

      <!-- Innovation (Expanded) -->
      <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="160">
        <div class="card value-detail h-100">
          <i class="bi bi-lightning-fill" style="font-size: 2.8rem; color: var(--accent);"></i>
          <h5 class="mt-3">Innovation</h5>
          <p>
            We leverage modern technology and creative solutions to solve complex challenges. Innovation is 
            at the heart of our approach - we don't just adopt technology; we apply it thoughtfully to create 
            real-world impact. From automating waste management billing to building real-time health systems, 
            we constantly explore new tools, frameworks, and methodologies to deliver smarter, faster, and more 
            effective solutions for our clients.
          </p>
        </div>
      </div>

      <!-- Accountability (Expanded) -->
      <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="240">
        <div class="card value-detail h-100">
          <i class="bi bi-check-circle-fill" style="font-size: 2.8rem; color: var(--accent);"></i>
          <h5 class="mt-3">Accountability</h5>
          <p>
            We take responsibility for our actions and commitments. Accountability means we own our work - 
            from project planning to delivery and beyond. We set clear expectations, communicate progress 
            transparently, and stand by the quality of our solutions. When challenges arise, we address them 
            directly and work tirelessly to resolve them. Our clients trust us because we follow through on 
            every promise.
          </p>
        </div>
      </div>

      <!-- Customer Satisfaction (Expanded) -->
      <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="320">
        <div class="card value-detail h-100">
          <i class="bi bi-emoji-smile-fill" style="font-size: 2.8rem; color: var(--accent);"></i>
          <h5 class="mt-3">Customer Satisfaction</h5>
          <p>
            We prioritize client needs and deliver measurable value. Customer satisfaction is not just a 
            metric for us - it's a mindset. We listen carefully, ask the right questions, and tailor our 
            solutions to meet real needs. We measure success by the impact our work has on our clients' 
            operations, and we go the extra mile to ensure every engagement ends with a satisfied partner 
            who is eager to work with us again.
          </p>
        </div>
      </div>

      <!-- Sustainability (Expanded) -->
      <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="400">
        <div class="card value-detail h-100">
          <i class="bi bi-tree-fill" style="font-size: 2.8rem; color: var(--accent);"></i>
          <h5 class="mt-3">Sustainability</h5>
          <p>
            We promote environmentally responsible and socially beneficial practices. Sustainability at 
            5X Continental means building solutions that last - systems that are scalable, maintainable, 
            and adaptable to future needs. It also means considering the broader impact of our work on 
            communities and the environment. We are committed to responsible technology that supports 
            long-term growth without compromising the needs of future generations.
          </p>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- ========== TESTIMONIALS ========== -->
<section id="testimonials" class="py-5" style="background: #f3f7fb;">
  <div class="container">
    <div class="text-center mb-5">
      <h2 class="section-title text-center"><i class="bi bi-chat-quote-fill"></i> Client Reviews</h2>
      <p class="text-muted mx-auto" style="max-width: 760px;">Here's what our clients say about the impact of our solutions on their operations.</p>
    </div>
    <div class="row g-4">
      <!-- Ecoblue -->
      <div class="col-md-6" data-aos="fade-up">
        <div class="testimonial h-100">
          <p>"5X Continental transformed our waste management billing with a digital invoicing and receipting system that brought much-needed transparency and efficiency. Their team understood our needs, delivered on time, and the QR verification feature has made a real difference in how we track payments. We highly recommend them."</p>
          <h6>Ecoblue Waste Management Company Ltd, Kaduna</h6>
        </div>
      </div>
      <!-- Teeman -->
      <div class="col-md-6" data-aos="fade-up" data-aos-delay="80">
        <div class="testimonial h-100">
          <p>"The smart inventory management system from 5X Continental reduced our stock errors by 80% and gave us real-time visibility into our operations. Their team was professional, responsive, and the training they provided made adoption seamless. We now generate reports instantly and make better decisions."</p>
          <h6>Teeman International, Kaduna</h6>
        </div>
      </div>
      <!-- Best Way Schools -->
      <div class="col-md-6" data-aos="fade-up" data-aos-delay="160">
        <div class="testimonial h-100">
          <p>"Our student information management system has been a game-changer. Registration is faster, records are secure, and academic performance tracking is now effortless. 5X Continental delivered exactly what they promised - a robust, user-friendly system that has significantly reduced our administrative workload."</p>
          <h6>Best Way Schools, Kaduna</h6>
        </div>
      </div>
      <!-- EcoPhar -->
      <div class="col-md-6" data-aos="fade-up" data-aos-delay="240">
        <div class="testimonial h-100">
          <p>"EcoPhar Consultancy's real-time health management system has improved patient record accessibility, reduced waiting times, and enhanced coordination between our departments. 5X Continental's expertise in healthcare technology is evident in every feature they built. We couldn't be happier with the outcome."</p>
          <h6>EcoPhar Consultancy Ltd</h6>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ========== CONTACT ========== -->
<section id="contact" class="py-5 bg-soft-contact">
  <div class="container">
    <div class="text-center mb-5">
      <h2 class="section-title text-center"><i class="bi bi-telephone-fill"></i> Contact Us</h2>
    </div>
    <div class="row g-4">
      <!-- form -->
      <div class="col-lg-6">
        <div class="card h-100 p-4" data-aos="fade-right">
          <h5><i class="bi bi-envelope-fill"></i> Send us a Message</h5>
          <?php if($formMessage): ?>
          <div class="form-message <?php echo $formSuccess ? 'form-success' : 'form-error'; ?>">
            <?php echo $formMessage; ?>
          </div>
          <?php endif; ?>
          <form method="POST" action="">
            <div class="mb-3">
              <input type="text" name="name" class="form-control" placeholder="Your Name" required>
            </div>
            <div class="mb-3">
              <input type="email" name="email" class="form-control" placeholder="Your Email" required>
            </div>
            <div class="mb-3">
              <input type="text" name="subject" class="form-control" placeholder="Subject" required>
            </div>
            <div class="mb-3">
              <textarea name="message" rows="4" class="form-control" placeholder="Your Message" required></textarea>
            </div>
            <button type="submit" name="contact_submit" class="btn btn-primary">
              <i class="bi bi-send"></i> Send Message
            </button>
          </form>
        </div>
      </div>
      <!-- info -->
      <div class="col-lg-6">
        <div class="card h-100 p-4" data-aos="fade-left">
          <h5><i class="bi bi-info-circle"></i> Get in Touch</h5>
          <p class="mt-2"><i class="bi bi-whatsapp me-2" style="color: #25D366;"></i> <strong>WhatsApp:</strong> <a href="https://wa.me/2347048569343" target="_blank" class="text-decoration-none" style="color: var(--primary-light);">+234 704 856 9343</a></p>
          <p><i class="bi bi-envelope-fill me-2" style="color: var(--accent);"></i>
            <a href="mailto:info@5x.tds.name.ng" class="text-decoration-none" style="color: var(--primary-light);">info@5x.tds.name.ng</a>
          </p>
          <p><i class="bi bi-globe me-2" style="color: var(--accent);"></i>
            <a href="https://5x.kuj.com.ng" target="_blank" class="text-decoration-none" style="color: var(--primary-light);">5x.kuj.com.ng</a>
          </p>
          <p><i class="bi bi-geo-alt-fill me-2" style="color: var(--accent);"></i> Kaduna, Nigeria</p>
          <hr class="my-4">
          <div class="d-flex flex-wrap gap-2">
            <a href="#" class="social-icon"><i class="bi bi-facebook"></i></a>
            <a href="#" class="social-icon"><i class="bi bi-twitter-x"></i></a>
            <a href="#" class="social-icon"><i class="bi bi-youtube"></i></a>
            <a href="#" class="social-icon"><i class="bi bi-instagram"></i></a>
            <a href="#" class="social-icon"><i class="bi bi-linkedin"></i></a>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ========== FOOTER ========== -->
<footer>
  <div class="container">
    <p class="mb-0">© <?php echo date('Y'); ?> 5X Continental Ltd | All Rights Reserved | <i class="bi bi-code-slash"></i> ICT, Software &amp; Web Solutions Provider</p>
  </div>
</footer>

<!-- ========== FLOATING BUTTONS ========== -->
<button id="backToTop" aria-label="Back to top"><i class="bi bi-arrow-up"></i></button>
<a id="whatsappBtn" href="https://wa.me/2347048569343" target="_blank" rel="noopener" aria-label="Chat on WhatsApp">
  <i class="bi bi-whatsapp"></i>
</a>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
  AOS.init({ duration: 900, once: true, offset: 80 });

  const backToTop = document.getElementById('backToTop');
  window.addEventListener('scroll', () => {
    if (window.scrollY > 400) {
      backToTop.style.display = 'flex';
    } else {
      backToTop.style.display = 'none';
    }
  });
  backToTop.addEventListener('click', () => {
    window.scrollTo({ top: 0, behavior: 'smooth' });
  });

  // Navbar shadow on scroll
  const navbar = document.querySelector('.navbar');
  window.addEventListener('scroll', () => {
    if (window.scrollY > 50) {
      navbar.style.boxShadow = '0 8px 40px rgba(0,0,0,0.2)';
      navbar.style.padding = '0.6rem 0';
    } else {
      navbar.style.boxShadow = '0 4px 30px rgba(0,0,0,0.1)';
      navbar.style.padding = '1rem 0';
    }
  });
</script>
</body>
</html>


