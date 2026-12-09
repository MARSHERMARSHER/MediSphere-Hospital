<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>MediSphere Hospital | Nairobi</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            color: #243447;
            background: #ffffff;
            line-height: 1.6;
        }

        :root {
            --navy: #12304a;
            --blue: #1677a8;
            --teal: #22a69a;
            --light: #f3f8fa;
            --muted: #657585;
        }

        a {
            text-decoration: none;
        }

        .container {
            width: min(1150px, 90%);
            margin: auto;
        }

        /* HEADER */

        header {
            background: white;
            box-shadow: 0 2px 15px rgba(0,0,0,0.05);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .navbar {
            min-height: 82px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 25px;
        }

        .logo {
            font-family: 'Manrope', sans-serif;
            font-size: 25px;
            font-weight: 800;
            color: var(--navy);
        }

        .logo span {
            color: var(--teal);
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 27px;
        }

        .nav-links a {
            color: #405365;
            font-size: 14px;
            font-weight: 600;
        }

        .nav-links a:hover {
            color: var(--teal);
        }

        .nav-button {
            background: var(--blue);
            color: white !important;
            padding: 12px 19px;
            border-radius: 6px;
        }

        /* HERO */

        .hero {
            min-height: 570px;
            display: flex;
            align-items: center;
            background:
                linear-gradient(90deg, rgba(12,37,57,.88), rgba(12,37,57,.35)),
                url('https://images.unsplash.com/photo-1586773860418-d37222d8fce3?auto=format&fit=crop&w=1800&q=85')
                center/cover no-repeat;
        }

        .hero-content {
            max-width: 680px;
            padding: 100px 0;
            color: white;
        }

        .hero-label {
            color: #9ce6dc;
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
            font-size: 13px;
            margin-bottom: 18px;
        }

        .hero h1 {
            font-family: 'Manrope', sans-serif;
            font-size: clamp(38px, 5vw, 61px);
            line-height: 1.15;
            margin-bottom: 22px;
        }

        .hero p {
            max-width: 570px;
            font-size: 17px;
            color: #e5edf2;
            margin-bottom: 32px;
        }

        .button {
            display: inline-block;
            background: var(--teal);
            color: white;
            padding: 14px 25px;
            border-radius: 5px;
            font-weight: 700;
            margin-right: 10px;
        }

        .button-outline {
            border: 1px solid white;
            color: white;
            padding: 13px 24px;
            border-radius: 5px;
            display: inline-block;
            font-weight: 600;
        }

        /* SECTION GENERAL */

        section {
            padding: 85px 0;
        }

        .section-heading {
            text-align: center;
            max-width: 700px;
            margin: 0 auto 45px;
        }

        .section-heading small {
            color: var(--teal);
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 2px;
        }

        .section-heading h2 {
            font-family: 'Manrope', sans-serif;
            font-size: 35px;
            color: var(--navy);
            margin: 10px 0;
        }

        .section-heading p {
            color: var(--muted);
        }

        /* ABOUT */

        .about {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 55px;
            align-items: center;
        }

        .about-image img {
            width: 100%;
            height: 390px;
            object-fit: cover;
            border-radius: 9px;
        }

        .about-text small {
            color: var(--teal);
            font-weight: 800;
            letter-spacing: 2px;
        }

        .about-text h2 {
            font-family: 'Manrope', sans-serif;
            font-size: 34px;
            line-height: 1.25;
            color: var(--navy);
            margin: 13px 0 20px;
        }

        .about-text p {
            color: var(--muted);
            margin-bottom: 16px;
        }

        .text-link {
            color: var(--blue);
            font-weight: 700;
        }

        /* SERVICES */

        .services-section {
            background: var(--light);
        }

        .services-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 22px;
        }

        .service-card {
            background: white;
            padding: 28px;
            border-radius: 8px;
            border: 1px solid #e8eef1;
            transition: .25s;
        }

        .service-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 30px rgba(20,50,70,.09);
        }

        .service-icon {
            width: 48px;
            height: 48px;
            display: grid;
            place-items: center;
            background: #e8f6f5;
            color: var(--teal);
            border-radius: 9px;
            font-size: 24px;
            margin-bottom: 18px;
        }

        .service-card h3 {
            color: var(--navy);
            margin-bottom: 9px;
            font-size: 18px;
        }

        .service-card p {
            color: var(--muted);
            font-size: 14px;
        }

        /* DOCTORS */

        .doctors {
            text-align: center;
            background: white;
        }

        .doctors-box {
            background: var(--light);
            padding: 45px 25px;
            border-radius: 10px;
        }

        .doctors-box h3 {
            color: var(--navy);
            font-size: 23px;
            margin-bottom: 10px;
        }

        .doctors-box p {
            color: var(--muted);
            margin-bottom: 22px;
        }

        /* APPOINTMENT */

        .appointment {
            background: var(--navy);
            color: white;
            text-align: center;
        }

        .appointment h2 {
            font-family: 'Manrope', sans-serif;
            font-size: 34px;
            margin-bottom: 12px;
        }

        .appointment p {
            color: #d0dce5;
            margin-bottom: 25px;
        }

        /* CONTACT */

        .contact-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 25px;
            text-align: center;
        }

        .contact-card {
            padding: 25px;
            background: var(--light);
            border-radius: 8px;
        }

        .contact-card h3 {
            color: var(--navy);
            margin-bottom: 8px;
        }

        .contact-card p {
            color: var(--muted);
            font-size: 14px;
        }

        /* FOOTER */

        footer {
            background: #0b2337;
            color: white;
            padding: 35px 0;
            text-align: center;
        }

        footer p {
            color: #c3d0da;
            font-size: 14px;
        }

        /* MOBILE */

        @media(max-width: 850px) {
            .nav-links {
                gap: 12px;
                flex-wrap: wrap;
                justify-content: flex-end;
            }

            .nav-links a {
                font-size: 12px;
            }

            .about {
                grid-template-columns: 1fr;
            }

            .services-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media(max-width: 600px) {
            .navbar {
                padding: 15px 0;
                align-items: flex-start;
                flex-direction: column;
            }

            .nav-links {
                justify-content: flex-start;
            }

            .hero {
                min-height: 500px;
            }

            .services-grid,
            .contact-grid {
                grid-template-columns: 1fr;
            }

            section {
                padding: 60px 0;
            }

            .hero-content {
                padding: 70px 0;
            }
        }
    </style>
</head>

<body>

<header>
    <div class="container navbar">
        <a href="/" class="logo">Medi<span>Sphere</span></a>

        <nav class="nav-links">
            <a href="/">Home</a>
            <a href="#about">About Us</a>
            <a href="#services">Services</a>
            <a href="#doctors">Our Doctors</a>
            <a href="#contact">Contact</a>
            <a href="{{ url('/appointments/create') }}" class="nav-button">Book Appointment</a>
        </nav>
    </div>
</header>

<!-- HERO SECTION -->

<section class="hero">
    <div class="container">
        <div class="hero-content">
            <div class="hero-label">Welcome to MediSphere Hospital</div>

            <h1>Healthcare that puts people first.</h1>

            <p>
                Your health matters. At MediSphere, we aim to make accessing
                healthcare straightforward, supportive and centred around you.
            </p>

            <a href="{{ url('/appointments/create') }}" class="button">
                Book an Appointment
            </a>

            <a href="#services" class="button-outline">
                Explore Our Services
            </a>
        </div>
    </div>
</section>

<!-- ABOUT SECTION -->

<section id="about">
    <div class="container about">

        <div class="about-image">
            <img src="https://images.unsplash.com/photo-1576091160399-112ba8d25d1d?auto=format&fit=crop&w=1000&q=85"
                 alt="Healthcare professionals at work">
        </div>

        <div class="about-text">
            <small>ABOUT MEDISPHERE</small>

            <h2>A hospital built around the people we care for.</h2>

            <p>
                MediSphere is a general private hospital based in Nairobi, Kenya.
                We are building a healthcare environment where patients can
                access a range of medical services in one place.
            </p>

            <p>
                From everyday consultations to specialised medical departments,
                our goal is to make every patient's experience clear,
                respectful and comfortable.
            </p>

            <a href="#contact" class="text-link">Get in touch →</a>
        </div>

    </div>
</section>

<!-- SERVICES SECTION -->

<section id="services" class="services-section">

    <div class="container">

        <div class="section-heading">
            <small>OUR SERVICES</small>
            <h2>Healthcare services for your needs</h2>
            <p>
                Explore the medical departments planned for MediSphere Hospital.
            </p>
        </div>

        <div class="services-grid">

            <div class="service-card">
                <div class="service-icon">✚</div>
                <h3>General Consultation</h3>
                <p>Medical consultations for common health concerns and general health assessments.</p>
            </div>

            <div class="service-card">
                <div class="service-icon">♡</div>
                <h3>Maternity & Antenatal Care</h3>
                <p>Care and support for women during pregnancy and maternity.</p>
            </div>

            <div class="service-card">
                <div class="service-icon">♧</div>
                <h3>Paediatrics</h3>
                <p>Healthcare services focused on the health and wellbeing of children.</p>
            </div>

            <div class="service-card">
                <div class="service-icon">⚕</div>
                <h3>Laboratory Services</h3>
                <p>Laboratory investigations to support medical assessment and diagnosis.</p>
            </div>

            <div class="service-card">
                <div class="service-icon">✚</div>
                <h3>Pharmacy</h3>
                <p>Access to prescribed medicines and guidance on their proper use.</p>
            </div>

            <div class="service-card">
                <div class="service-icon">☻</div>
                <h3>Dental Care</h3>
                <p>Dental assessments and services supporting oral health.</p>
            </div>

            <div class="service-card">
                <div class="service-icon">◎</div>
                <h3>Radiology & Imaging</h3>
                <p>Medical imaging services to assist healthcare professionals with diagnosis.</p>
            </div>

            <div class="service-card">
                <div class="service-icon">✚</div>
                <h3>Emergency Care</h3>
                <p>Emergency medical care for patients who need urgent attention.</p>
            </div>

            <div class="service-card">
                <div class="service-icon">⌂</div>
                <h3>Inpatient & Outpatient</h3>
                <p>Healthcare services for patients receiving hospital-based or clinic-based care.</p>
            </div>

        </div>
    </div>
</section>

<!-- DOCTORS SECTION -->

<section id="doctors" class="doctors">

    <div class="container">

        <div class="section-heading">
            <small>OUR MEDICAL TEAM</small>
            <h2>Meet our doctors</h2>
            <p>
                Learn more about the medical professionals at MediSphere.
            </p>
        </div>

        <div class="doctors-box">
            <h3>Our medical team</h3>

            <p>
                Doctor profiles and professional information will be available here.
            </p>

            <a href="{{ url('/doctors') }}" class="button">
                View Our Doctors
            </a>
        </div>

    </div>
</section>

<!-- APPOINTMENT SECTION -->

<section class="appointment">

    <div class="container">
        <h2>Your health deserves attention.</h2>

        <p>
            Take the next step and arrange an appointment with MediSphere Hospital.
        </p>

        <a href="{{ url('/appointments/create') }}" class="button">
            Book an Appointment
        </a>
    </div>

</section>

<!-- CONTACT SECTION -->

<section id="contact">

    <div class="container">

        <div class="section-heading">
            <small>CONTACT US</small>
            <h2>We're here to help</h2>
            <p>
                Contact MediSphere Hospital for enquiries and further information.
            </p>
        </div>

        <div class="contact-grid">

            <div class="contact-card">
                <h3>Location</h3>
                <p>Nairobi, Kenya</p>
            </div>

            <div class="contact-card">
                <h3>Telephone</h3>
                <p>Contact details to be added</p>
            </div>

            <div class="contact-card">
                <h3>Email</h3>
                <p>Email address to be added</p>
            </div>

        </div>

    </div>

</section>

<!-- FOOTER -->

<footer>
    <div class="container">
        <a href="/" class="logo" style="color:white;">Medi<span>Sphere</span></a>

        <p style="margin-top:12px;">
            MediSphere Hospital | Nairobi, Kenya
        </p>

        <p style="margin-top:8px;">
            © {{ date('Y') }} MediSphere Hospital. All rights reserved.
        </p>
    </div>
</footer>

</body>
</html>