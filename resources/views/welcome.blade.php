<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>BalikTag</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>


    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@600;700;800&display=swap" rel="stylesheet">

    <style>
        body {
            margin: 0;
            scroll-behavior: smooth;
            font-family: 'Inter', sans-serif;
        }

        /* Branding & Headings */
        .brand-font,
        .hero-title {
            font-family: 'Playfair Display', serif;
            letter-spacing: -0.02em;
        }

        /* UI text */
        .ui-text {
            font-family: 'Inter', sans-serif;
        }

        .navbar a {
            font-family: 'Inter', sans-serif;
        }

        /* =========================
           NAVBAR TRANSITION
        ========================== */
        .navbar {
            transition: all 0.4s ease;
        }

        .navbar.scrolled {
            background: rgba(13, 24, 55, 0.9);
            backdrop-filter: blur(10px);
            box-shadow: 0 6px 24px rgba(0,0,0,0.08);
        }

        /* =========================
           BOUNCING QR ICONS
        ========================== */
        @keyframes floatBounce {
            0% { transform: translateY(0); }
            50% { transform: translateY(-12px); }
            100% { transform: translateY(0); }
        }

        .floating-icon {
            animation: floatBounce 4s ease-in-out infinite;
        }

        .floating-icon.delay {
            animation-delay: 1.5s;
        }

        /* Mobile navbar solid slide-in from LEFT */
        @media (max-width: 991px) {
            .navbar-collapse {
                background: #0f172a; /* solid dark (no transparency) */
                position: fixed;
                top: 0;
                left: 0;
                height: 100vh;
                width: 75%;
                padding: 6rem 2rem 2rem;
                transform: translateX(-100%);
                transition: transform 0.35s ease-in-out;
                z-index: 1050;
            }

            .navbar-collapse.show {
                transform: translateX(0);
            }

            /* Vertical menu feel */
            .navbar-collapse a {
                font-size: 1.1rem;
                display: block;
                padding: 0.75rem 0;
            }
        }

        @media (max-width: 991px) {
            .navbar-collapse {
                height: 100vh;
                padding-top: 1.5rem;
            }

            .sidebar-brand {
                padding-bottom: 1.5rem;
                margin-bottom: 1rem;
                border-bottom: 1px solid rgba(255,255,255,0.12);
            }

            .sidebar-brand .navbar-brand {
                font-size: 1.3rem;
            }

            .sidebar-brand i {
                width: 22px;
                height: 22px;
            }
        }
    </style>
</head>
    <body>
        <!-- NAVBAR -->
        <nav class="navbar navbar-expand-lg fixed-top px-4">
            <div class="container-fluid">

                <!-- Desktop Brand -->
                <a class="navbar-brand fw-semibold text-white d-none d-lg-flex align-items-center gap-2 brand-font" href="#">
                    <i data-lucide="qr-code"></i>
                    BalikTag
                </a>

                <!-- Mobile Toggle -->
                <button class="navbar-toggler border-0 text-white"
                    type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#mainNavbar"
                    aria-controls="mainNavbar"
                    aria-expanded="false"
                    aria-label="Toggle navigation">
                    <i data-lucide="menu"></i>
                </button>

                <!-- Collapsible Menu -->
                <div class="collapse navbar-collapse" id="mainNavbar">
                    <div class="ms-auto d-flex flex-column flex-lg-row align-items-lg-center gap-4 mt-4 mt-lg-0">

                        <!-- Mobile Sidebar Brand -->
                        <div class="sidebar-brand d-lg-none">
                            <a class="navbar-brand fw-semibold text-white d-flex align-items-center gap-2 brand-font" href="#">
                                <i data-lucide="qr-code"></i>
                                <span>BalikTag</span>
                            </a>
                        </div>

                        <a href="#about" class="text-white text-decoration-none fw-medium">About</a>
                        <a href="#how-it-works" class="text-white text-decoration-none fw-medium">How It Works</a>
                        <a href="#benefits" class="text-white text-decoration-none fw-medium">Benefits</a>
                        <a href="#register" class="text-white text-decoration-none fw-medium">Register QR</a>
                        <a href="#team" class="text-white text-decoration-none fw-medium">Team</a>

                        <!-- Admin Login -->
                        <a href="{{ url('/admin/login') }}"
                        class="d-flex align-items-center justify-content-center rounded-circle text-white text-decoration-none mt-3 mt-lg-0"
                        style="width:38px;height:38px;background:rgba(255,255,255,0.15);"
                        title="Admin Login">
                            <i data-lucide="lock" style="width:18px;height:18px;"></i>
                        </a>

                    </div>
                </div>
            </div>
        </nav>

        <!-- HERO SECTION -->
        <section
            class="position-relative d-flex align-items-center justify-content-center text-center"
            style="min-height:100vh; background: linear-gradient(135deg, #062b6f, #0b4f6c); color:white; overflow:hidden;">

            <!-- Floating QR Icons -->
            <div class="position-absolute top-0 start-0 opacity-25" style="margin:120px;">
                <img src="https://api.iconify.design/mdi:qrcode.svg" width="64">
            </div>

            <div class="position-absolute bottom-0 end-0 opacity-25" style="margin:140px;">
                <img src="https://api.iconify.design/mdi:qrcode-scan.svg" width="80">
            </div>

            <!-- CONTENT -->
            <div class="container position-relative z-3 px-4">
                <div class="row justify-content-center">
                    <div class="col-lg-10">
                        <!-- Badge -->
                        <div class="d-inline-flex align-items-center gap-2 px-4 py-2 rounded-pill mb-4 ui-text" style="background: rgba(255,255,255,0.12); backdrop-filter: blur(6px); border: 1px solid rgba(255,255,255,0.2); font-size: 0.9rem;">
                            📄 Research Paper 2026
                        </div>

                        <!-- Title -->
                        <h1 class="fw-bold mb-3 hero-title" style="font-size: clamp(3rem, 6vw, 4.5rem);">
                            BalikTag
                        </h1>

                        <!-- Subtitle -->
                        <p class="mb-2 ui-text" style="font-size:1.25rem; opacity:0.9;">
                            The Personalized QR Code in the Retrieval Rate of Misplaced Items
                        </p>

                        <p class="mb-4 ui-text" style="font-size:1rem; opacity:0.75;">
                            A research study conducted at Marcial O. Rañola Memorial School,
                            San Francisco, Guinobatan, Albay
                        </p>

                        <!-- Authors -->
                        <div class="d-flex flex-wrap justify-content-center gap-2 mb-5">
                            <span class="px-3 py-2 rounded-pill ui-text" style="background:rgba(255,255,255,0.15); font-size:0.85rem;">
                                Angelica B. Campos
                            </span>
                            <span class="px-3 py-2 rounded-pill ui-text" style="background:rgba(255,255,255,0.15); font-size:0.85rem;">
                                Chiz Ryan V. Oyardo
                            </span>
                            <span class="px-3 py-2 rounded-pill ui-text" style="background:rgba(255,255,255,0.15); font-size:0.85rem;">
                                Jasmine P. Seguin
                            </span>
                            <span class="px-3 py-2 rounded-pill ui-text" style="background:rgba(255,255,255,0.15); font-size:0.85rem;">
                                Allysa Jane M. Vibar
                            </span>
                        </div>

                        <!-- CTA -->
                        <button onclick="document.getElementById('about').scrollIntoView({behavior:'smooth'})" class="btn btn-lg fw-semibold px-5 py-3 rounded-pill ui-text"style="background:white; color:#062b6f; border:none;">
                            Explore the Research ↓
                        </button>
                    </div>
                </div>
            </div>

            <!-- Bottom Fade -->
            <div class="position-absolute bottom-0 start-0 end-0"style="height:140px;background: linear-gradient(to top, #ffffff, transparent);"></div>
        </section>

        <!-- ABOUT SECTION -->
        <section id="about" class="py-5 position-relative" style="background:#f8fafc;">
            <div class="container py-5">
                <!-- Section Header -->
                <div class="text-center mx-auto mb-5" style="max-width:720px;">
                    <span class="d-inline-block px-4 py-2 rounded-pill mb-3 ui-text" style=" background: rgba(13,110,253,0.1); color:#0d6efd; font-size:0.9rem; font-weight:500;">
                        The Problem
                    </span>

                    <h2 class="fw-bold mb-4 hero-title" style="font-size:clamp(2.5rem,5vw,3.2rem);">
                        Why <span style="color:#0d6efd;">BalikTag</span> Matters
                    </h2>

                    <p class="ui-text" style="font-size:1.1rem; color:#64748b; line-height:1.7;">
                        In every school, there is frequent loss of items, especially by students.
                        From valuable electronics to everyday essentials, the challenge of recovering
                        lost belongings remains a significant concern.
                    </p>
                </div>

                <!-- Problem Cards -->
                <div class="row g-4 justify-content-center mb-5">
                    <!-- Card 1 -->
                    <div class="col-md-6 col-lg-4">
                        <div class="h-100 p-4 rounded-4" style=" background:#ffffff; border:1px solid #e5e7eb; transition:all 0.3s ease;">
                            <div class="mb-4 d-flex align-items-center justify-content-center"
                                style="width:56px; height:56px; border-radius:16px; background:rgba(13,110,253,0.1);">
                                <i data-lucide="alert-circle" style="color:#0d6efd;"></i>
                            </div>
                            <h5 class="fw-semibold mb-3 ui-text">
                                Frequent Item Loss
                            </h5>
                            <p class="ui-text"
                            style="color:#64748b; line-height:1.6;">
                                Students frequently lose electronic devices like smartphones,
                                tablets, and laptops that are essential for learning.
                            </p>
                        </div>
                    </div>

                    <!-- Card 2 -->
                    <div class="col-md-6 col-lg-4">
                        <div class="h-100 p-4 rounded-4" style="background:#ffffff; border:1px solid #e5e7eb; transition:all 0.3s ease;">
                            <div class="mb-4 d-flex align-items-center justify-content-center" style=" width:56px; height:56px; border-radius:16px; background:rgba(13,110,253,0.1);">
                                <i data-lucide="search" style="color:#0d6efd;"></i>
                            </div>
                            <h5 class="fw-semibold mb-3 ui-text">
                                Slow Recovery Process
                            </h5>
                            <p class="ui-text" style="color:#64748b; line-height:1.6;">
                                Traditional lost-and-found centers are often slow and unreliable,
                                leading to frustration and wasted time.
                            </p>
                        </div>
                    </div>

                    <!-- Card 3 -->
                    <div class="col-md-6 col-lg-4">
                        <div class="h-100 p-4 rounded-4" style=" background:#ffffff; border:1px solid #e5e7eb; transition:all 0.3s ease;">
                            <div class="mb-4 d-flex align-items-center justify-content-center" style="width:56px; height:56px; border-radius:16px; background:rgba(13,110,253,0.1);">
                                <i data-lucide="clock" style="color:#0d6efd;"></i>
                            </div>
                            <h5 class="fw-semibold mb-3 ui-text">
                                Inefficient Identification
                            </h5>
                            <p class="ui-text" style="color:#64748b; line-height:1.6;">
                                Without proper identification, matching lost items with their
                                rightful owners becomes a time-consuming challenge.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Research Context -->
                <div class="mx-auto" style="max-width:900px;">
                    <div class="p-4 p-md-5 rounded-4" style="background:rgba(13,110,253,0.05); border:1px solid rgba(13,110,253,0.2);">
                        <div class="row g-4 align-items-center">
                            <div class="col-md-8">
                                <h4 class="fw-bold mb-3 hero-title">
                                    Research Context
                                </h4>
                                <p class="ui-text" style="color:#64748b; line-height:1.7;">
                                    Marcial O. Rañola Memorial School (MORMS) in San Francisco,
                                    Guinobatan, Albay, Philippines, fosters digital literacy
                                    with the use of digital materials and electronic devices
                                    in the classroom.
                                </p>
                                <p class="ui-text" style="color:#64748b; line-height:1.7;">
                                    However, with the daily use of electronic devices, students,
                                    teachers, and staff face the inevitable concern of misplacing
                                    or losing their devices—prompting the need for an innovative solution.
                                </p>
                            </div>
                            <div class="col-md-4 text-center">
                                <div class="d-flex align-items-center justify-content-center mx-auto" style="width:180px; height:180px; border-radius:24px; background:linear-gradient(135deg, rgba(13,110,253,0.2), rgba(20,184,166,0.2));">
                                    <span class="hero-title"
                                        style="font-size:3rem; color:rgba(13,110,253,0.35);">
                                        MORMS
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- HOW IT WORKS SECTION -->
        <section id="how-it-works" class="position-relative py-5" style="background:#f8fafc; overflow:hidden;">
            <!-- Background Blobs -->
            <div style="position:absolute; top:-100px; right:-100px; width:380px; height:380px; background:rgba(13,110,253,0.08); border-radius:50%; filter:blur(120px);"></div>
            <div style="position:absolute; bottom:-120px; left:-120px; width:380px; height:380px; background:rgba(20,184,166,0.08); border-radius:50%; filter:blur(120px);"></div>
            <div class="container position-relative py-5">
                <!-- Section Header -->
                <div class="text-center mx-auto mb-5" style="max-width:720px;">
                    <span class="d-inline-block px-4 py-2 rounded-pill mb-4 ui-text" style="background:rgba(20,184,166,0.12); color:#0d9488; font-size:0.9rem; font-weight:500;">
                        The Solution
                    </span>

                    <h2 class="fw-bold mb-4 hero-title" style="font-size:clamp(2.5rem,5vw,3.2rem);">
                        How <span style="color:#0d6efd;">BalikTag</span> Works
                    </h2>

                    <p class="ui-text" style=" font-size:1.1rem; color:#64748b; line-height:1.7;">
                        A simple yet effective personalized QR code system that streamlines
                        item identification and retrieval.
                    </p>
                </div>

                <!-- Steps Wrapper -->
                <div class="position-relative mx-auto" style="max-width:1200px;">
                    <!-- Connection Line (Desktop Only) -->
                    <div
                        class="d-none d-lg-block"
                        style=" position:absolute; top:50%; left:0; right:0; height:2px; background:linear-gradient(to right, rgba(13,110,253,0.15), rgba(13,110,253,0.35), rgba(20,184,166,0.15)); transform:translateY(-50%); z-index:0;">
                    </div>

                    <div class="row g-4 justify-content-center position-relative">
                        <!-- STEP 01 -->
                        <div class="col-md-6 col-lg">
                            <div class="position-relative h-100 p-4 rounded-4 bg-white" style=" border:1px solid #e5e7eb;transition:all 0.35s ease;" onmouseover="this.style.transform='translateY(-10px)';this.style.boxShadow='0 20px 40px rgba(0,0,0,0.08)';this.style.borderColor='rgba(13,110,253,0.3)'" onmouseout="this.style.transform='none';this.style.boxShadow='none';this.style.borderColor='#e5e7eb'">
                                <div style="position:absolute; top:-14px; left:20px; background:#0d6efd; color:#fff; font-size:0.75rem; font-weight:700; padding:4px 10px; border-radius:999px;">
                                    01
                                </div>
                                <div class="mb-4 d-flex align-items-center justify-content-center" style=" width:64px; height:64px; border-radius:18px; background:linear-gradient(135deg, rgba(13,110,253,0.12), rgba(20,184,166,0.12));">
                                    <i data-lucide="user-plus" style="color:#0d6efd;"></i>
                                </div>
                                <h5 class="fw-semibold mb-2 ui-text">Register</h5>
                                <p class="ui-text" style="color:#64748b; font-size:0.95rem;">
                                    Students register their personal belongings with detailed
                                    information in the BalikTag system.
                                </p>
                            </div>
                        </div>

                        <!-- STEP 02 -->
                        <div class="col-md-6 col-lg">
                            <div class="position-relative h-100 p-4 rounded-4 bg-white"style="border:1px solid #e5e7eb; transition:all 0.35s ease;" onmouseover="this.style.transform='translateY(-10px)';this.style.boxShadow='0 20px 40px rgba(0,0,0,0.08)';this.style.borderColor='rgba(13,110,253,0.3)'" onmouseout="this.style.transform='none';this.style.boxShadow='none';this.style.borderColor='#e5e7eb'">
                                <div style="position:absolute; top:-14px; left:20px; background:#0d6efd; color:#fff; font-size:0.75rem; font-weight:700; padding:4px 10px; border-radius:999px;">
                                    02
                                </div>
                                <div class="mb-4 d-flex align-items-center justify-content-center" style="width:64px;height:64px;border-radius:18px;background:rgba(13,110,253,0.12);">
                                    <i data-lucide="qr-code" style="color:#0d6efd;"></i>
                                </div>
                                <h5 class="fw-semibold mb-2 ui-text">Generate QR</h5>
                                <p class="ui-text" style="color:#64748b;font-size:0.95rem;">
                                    A unique personalized QR code is generated for each registered item.
                                </p>
                            </div>
                        </div>

                        <!-- STEP 03 -->
                        <div class="col-md-6 col-lg">
                            <div class="position-relative h-100 p-4 rounded-4 bg-white" style="border:1px solid #e5e7eb; transition:all 0.35s ease;" onmouseover="this.style.transform='translateY(-10px)';this.style.boxShadow='0 20px 40px rgba(0,0,0,0.08)';this.style.borderColor='rgba(13,110,253,0.3)'" onmouseout="this.style.transform='none';this.style.boxShadow='none';this.style.borderColor='#e5e7eb'">
                                <div style="position:absolute; top:-14px; left:20px; background:#0d6efd; color:#fff; font-size:0.75rem; font-weight:700; padding:4px 10px; border-radius:999px;">
                                    03
                                </div>
                                <div class="mb-4 d-flex align-items-center justify-content-center" style="width:64px;height:64px;border-radius:18px;background:rgba(13,110,253,0.12);">
                                    <i data-lucide="tag" style="color:#0d6efd;"></i>
                                </div>
                                <h5 class="fw-semibold mb-2 ui-text">Tag Items</h5>
                                <p class="ui-text" style="color:#64748b;font-size:0.95rem;">
                                    The QR code sticker is attached to the electronic device or belonging.
                                </p>
                            </div>
                        </div>

                        <!-- STEP 04 -->
                        <div class="col-md-6 col-lg">
                            <div class="position-relative h-100 p-4 rounded-4 bg-white" style="border:1px solid #e5e7eb; transition:all 0.35s ease;" onmouseover="this.style.transform='translateY(-10px)';this.style.boxShadow='0 20px 40px rgba(0,0,0,0.08)';this.style.borderColor='rgba(13,110,253,0.3)'" onmouseout="this.style.transform='none';this.style.boxShadow='none';this.style.borderColor='#e5e7eb'">
                                <div style="position:absolute; top:-14px; left:20px; background:#0d6efd; color:#fff; font-size:0.75rem; font-weight:700; padding:4px 10px; border-radius:999px;">
                                    04
                                </div>
                                <div class="mb-4 d-flex align-items-center justify-content-center" style="width:64px;height:64px;border-radius:18px;background:rgba(13,110,253,0.12);">
                                    <i data-lucide="scan" style="color:#0d6efd;"></i>
                                </div>
                                <h5 class="fw-semibold mb-2 ui-text">Scan to Identify</h5>
                                <p class="ui-text" style="color:#64748b;font-size:0.95rem;">
                                    When an item is found, simply scan the QR code to reveal owner information.
                                </p>
                            </div>
                        </div>

                        <!-- STEP 05 -->
                        <div class="col-md-6 col-lg">
                            <div class="position-relative h-100 p-4 rounded-4 bg-white" style="border:1px solid #e5e7eb; transition:all 0.35s ease;" onmouseover="this.style.transform='translateY(-10px)';this.style.boxShadow='0 20px 40px rgba(0,0,0,0.08)';this.style.borderColor='rgba(13,110,253,0.3)'" onmouseout="this.style.transform='none';this.style.boxShadow='none';this.style.borderColor='#e5e7eb'">
                                <div style="position:absolute; top:-14px; left:20px; background:#0d6efd; color:#fff; font-size:0.75rem; font-weight:700; padding:4px 10px; border-radius:999px;">
                                    05
                                </div>
                                <div class="mb-4 d-flex align-items-center justify-content-center" style="width:64px;height:64px;border-radius:18px;background:rgba(13,110,253,0.12);">
                                    <i data-lucide="check-circle" style="color:#0d6efd;"></i>
                                </div>
                                <h5 class="fw-semibold mb-2 ui-text">Return & Retrieve</h5>
                                <p class="ui-text" style="color:#64748b;font-size:0.95rem;">
                                    The item is quickly returned to its rightful owner through the lost-and-found system.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- BENEFITS SECTION -->
        <section id="benefits" style="min-height:100vh; background:#ffffff; padding:120px 0;">
            <div class="container px-4">
                <!-- Section Header -->
                <div class="text-center mx-auto mb-5" style="max-width:720px;">
                    <span class="d-inline-block px-4 py-2 rounded-pill fw-medium mb-3" style="font-size:0.85rem; background:#eaf3ff; color:#0b4f6c;">
                        Key Benefits
                    </span>
                    <h2 class="fw-bold mb-4 hero-title" style="font-size:clamp(2.2rem, 5vw, 3.2rem); color:#0f172a;">
                        Why Choose <span style="color:#0b4f6c;">BalikTag</span>?
                    </h2>
                    <p style="font-size:1.05rem; color:#64748b;">
                        Our personalized QR code system offers multiple advantages for students,
                        staff, and the entire school community.
                    </p>
                </div>

                <!-- Benefits Grid -->
                <div class="row g-4 justify-content-center">
                    <!-- Benefit 1 -->
                    <div class="col-md-6 col-lg-4">
                        <div class="h-100 p-4 rounded-4 position-relative overflow-hidden" style="border:1px solid #e5e7eb; transition:all .35s ease;" onmouseenter="this.style.transform='translateY(-8px)'; this.style.boxShadow='0 20px 40px rgba(14,165,233,0.15)'" onmouseleave="this.style.transform='none'; this.style.boxShadow='none'">
                            <div class="position-absolute top-0 start-0 w-100 h-100"
                                style="background:linear-gradient(135deg, rgba(250,204,21,0.15), rgba(251,146,60,0.15)); opacity:0; transition:.4s;">
                            </div>
                            <div class="position-relative">
                                <div class="mb-4 d-flex align-items-center justify-content-center rounded-4" style="width:56px;height:56px;background:#f8fafc;">
                                    <i data-lucide="zap" style="width:26px;height:26px;color:#0ea5e9;"></i>
                                </div>
                                <h5 class="fw-semibold mb-3">Quick Retrieval</h5>
                                <p style="color:#64748b;">
                                    Significantly reduces the time needed to identify and return lost
                                    items to their owners.
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Benefit 2 -->
                    <div class="col-md-6 col-lg-4">
                        <div class="h-100 p-4 rounded-4 position-relative overflow-hidden" style="border:1px solid #e5e7eb; transition:.35s;" onmouseenter="this.style.transform='translateY(-8px)'; this.style.boxShadow='0 20px 40px rgba(37,99,235,0.15)'" onmouseleave="this.style.transform='none'; this.style.boxShadow='none'">
                            <div class="position-relative">
                                <div class="mb-4 d-flex align-items-center justify-content-center rounded-4"style="width:56px;height:56px;background:#f8fafc;">
                                    <i data-lucide="shield" style="width:26px;height:26px;color:#2563eb;"></i>
                                </div>
                                <h5 class="fw-semibold mb-3">Secure & Private</h5>
                                <p style="color:#64748b;">
                                    Owner information is safely encoded, protecting privacy while
                                    enabling identification.
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Benefit 3 -->
                    <div class="col-md-6 col-lg-4">
                        <div class="h-100 p-4 rounded-4 position-relative overflow-hidden" style="border:1px solid #e5e7eb; transition:.35s;" onmouseenter="this.style.transform='translateY(-8px)'; this.style.boxShadow='0 20px 40px rgba(16,185,129,0.15)'" onmouseleave="this.style.transform='none'; this.style.boxShadow='none'">
                            <div class="position-relative">
                                <div class="mb-4 d-flex align-items-center justify-content-center rounded-4" style="width:56px;height:56px;background:#f8fafc;">
                                    <i data-lucide="users" style="width:26px;height:26px;color:#10b981;"></i>
                                </div>
                                <h5 class="fw-semibold mb-3">User-Friendly</h5>
                                <p style="color:#64748b;">
                                    Simple interface designed for students, staff, and school
                                    personnel of all technical levels.
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Benefit 4 -->
                    <div class="col-md-6 col-lg-4">
                        <div class="h-100 p-4 rounded-4" style="border:1px solid #e5e7eb; transition:.35s;" onmouseenter="this.style.transform='translateY(-8px)'" onmouseleave="this.style.transform='none'">
                            <div class="mb-4 d-flex align-items-center justify-content-center rounded-4" style="width:56px;height:56px;background:#f8fafc;">
                                <i data-lucide="smartphone" style="width:26px;height:26px;color:#9333ea;"></i>
                            </div>
                            <h5 class="fw-semibold mb-3">Offline Capable</h5>
                            <p style="color:#64748b;">
                                Works with offline QR scanners—no internet connection required
                                for basic functionality.
                            </p>
                        </div>
                    </div>

                    <!-- Benefit 5 -->
                    <div class="col-md-6 col-lg-4">
                        <div class="h-100 p-4 rounded-4" style="border:1px solid #e5e7eb; transition:.35s;" onmouseenter="this.style.transform='translateY(-8px)'" onmouseleave="this.style.transform='none'">
                            <div class="mb-4 d-flex align-items-center justify-content-center rounded-4" style="width:56px;height:56px;background:#f8fafc;">
                                <i data-lucide="clock" style="width:26px;height:26px;color:#0f766e;"></i>
                            </div>
                            <h5 class="fw-semibold mb-3">Time-Saving</h5>
                            <p style="color:#64748b;">
                                Eliminates manual searching and paperwork in the lost-and-found
                                department.
                            </p>
                        </div>
                    </div>

                    <!-- Benefit 6 -->
                    <div class="col-md-6 col-lg-4">
                        <div class="h-100 p-4 rounded-4" style="border:1px solid #e5e7eb; transition:.35s;" onmouseenter="this.style.transform='translateY(-8px)'" onmouseleave="this.style.transform='none'">
                            <div class="mb-4 d-flex align-items-center justify-content-center rounded-4" style="width:56px;height:56px;background:#f8fafc;">
                                <i data-lucide="trending-up" style="width:26px;height:26px;color:#dc2626;"></i>
                            </div>
                            <h5 class="fw-semibold mb-3">Improved Recovery Rate</h5>
                            <p style="color:#64748b;">
                                Increases the likelihood of lost items being returned to their
                                rightful owners.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        
        <!-- WHO BENEFITS SECTION -->
        <section id="who-benefits" style=" min-height:100vh; padding:120px 0; background:#f8fafc;">
            <div class="container px-4">
                <!-- Section Header -->
                <div class="text-center mx-auto mb-5" style="max-width:720px;">
                    <span class="d-inline-block px-4 py-2 rounded-pill fw-medium mb-3" style="font-size:0.85rem; background:#eaf3ff; color:#0b4f6c;">
                        Who Benefits
                    </span>
                    <h2 class="fw-bold mb-4 hero-title" style="font-size:clamp(2.2rem, 5vw, 3.2rem); color:#0f172a;">
                        Significance of the Study
                    </h2>
                    <p style="font-size:1.05rem; color:#64748b;">
                        BalikTag addresses the common issue of misplacing belongings through a
                        personalized QR code system, benefiting multiple stakeholders in the
                        school community.
                    </p>
                </div>

                <!-- Stakeholders Grid -->
                <div class="row g-4 justify-content-center" style="max-width:960px;margin:auto;">
                    <!-- Students -->
                    <div class="col-md-6">
                        <div class="d-flex gap-4 p-4 rounded-4 h-100" style="background:#ffffff; border:1px solid #e5e7eb; transition:all .35s ease;" onmouseenter="this.style.transform='translateY(-6px)'; this.style.boxShadow='0 18px 36px rgba(14,165,233,0.15)'" onmouseleave="this.style.transform='none'; this.style.boxShadow='none'">
                            <div class="flex-shrink-0 d-flex align-items-center justify-content-center rounded-4" style="width:64px; height:64px; background:linear-gradient(135deg,#0b4f6c,#0ea5e9); color:white; font-size:1.6rem;">
                                🎓
                            </div>
                            <div>
                                <h5 class="fw-semibold mb-2">Students</h5>
                                <p style="color:#64748b;">
                                    Reduces stress from losing essential learning devices.
                                    Promotes responsibility and accountability by encouraging
                                    proper tagging of possessions.
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- School Staff -->
                    <div class="col-md-6">
                        <div class="d-flex gap-4 p-4 rounded-4 h-100" style="background:#ffffff; border:1px solid #e5e7eb; transition:all .35s ease;" onmouseenter="this.style.transform='translateY(-6px)'; this.style.boxShadow='0 18px 36px rgba(37,99,235,0.15)'" onmouseleave="this.style.transform='none'; this.style.boxShadow='none'">
                            <div class="flex-shrink-0 d-flex align-items-center justify-content-center rounded-4" style="width:64px; height:64px; background:linear-gradient(135deg,#2563eb,#38bdf8); color:white; font-size:1.6rem;">
                                💼
                            </div>
                            <div>
                                <h5 class="fw-semibold mb-2">School Staff</h5>
                                <p style="color:#64748b;">
                                    Lessens the burden of manually handling lost-and-found items.
                                    Speeds up the process of returning misplaced belongings.
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Parents -->
                    <div class="col-md-6">
                        <div class="d-flex gap-4 p-4 rounded-4 h-100" style="background:#ffffff; border:1px solid #e5e7eb; transition:all .35s ease;" onmouseenter="this.style.transform='translateY(-6px)'; this.style.boxShadow='0 18px 36px rgba(16,185,129,0.15)'" onmouseleave="this.style.transform='none'; this.style.boxShadow='none'">
                            <div class="flex-shrink-0 d-flex align-items-center justify-content-center rounded-4" style="width:64px; height:64px; background:linear-gradient(135deg,#10b981,#34d399); color:white; font-size:1.6rem;">
                                👨‍👩‍👧
                            </div>
                            <div>
                                <h5 class="fw-semibold mb-2">Parents</h5>
                                <p style="color:#64748b;">
                                    Increases the likelihood of recovering their children's lost
                                    items, reducing unnecessary replacement expenses.
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- School Administration -->
                    <div class="col-md-6">
                        <div class="d-flex gap-4 p-4 rounded-4 h-100" style="background:#ffffff; border:1px solid #e5e7eb; transition:all .35s ease;" onmouseenter="this.style.transform='translateY(-6px)'; this.style.boxShadow='0 18px 36px rgba(99,102,241,0.15)'" onmouseleave="this.style.transform='none'; this.style.boxShadow='none'">
                            <div class="flex-shrink-0 d-flex align-items-center justify-content-center rounded-4" style=" width:64px; height:64px; background:linear-gradient(135deg,#6366f1,#818cf8); color:white; font-size:1.6rem;">
                                🏫
                            </div>
                            <div>
                                <h5 class="fw-semibold mb-2">School Administration</h5>
                                <p style="color:#64748b;">
                                    Promotes a secure, well-organized, and innovative school
                                    setting that may serve as a model for other institutions.
                                </p>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </section>

        <!-- REGISTER QR SECTION -->
        <section id="register" class="py-5 position-relative" style="min-height:100vh; background:#f8fafc;">
            <div class="container">
                <!-- Section Header -->
                <div class="text-center mb-5">
                    <span class="d-inline-block px-4 py-2 rounded-pill fw-medium mb-3" style="font-size:0.85rem; background:#eaf3ff; color:#0b4f6c;">
                        Try It Now
                    </span>
                    <h2 class="fw-bold display-6 hero-title">
                        Generate Your <span style="color:#0ea5e9;">BalikTag</span> QR Code
                    </h2>
                    <p class="text-muted">
                        Enter student and item details to generate a personalized QR code.
                    </p>
                </div>

                <div class="row g-4 justify-content-center">
                    <!-- FORM CARD -->
                    <div class="col-lg-6">
                        <div class="p-4 rounded-4 bg-white shadow-sm border">

                            <form method="POST" action="{{ route('qr.generate') }}#register">
                                @csrf

                                <h5 class="fw-semibold mb-4 d-flex align-items-center gap-2">
                                    <i data-lucide="user"></i>
                                    Student Information
                                </h5>

                                <!-- Student Info -->
                                <div class="mb-3">
                                    <label class="form-label">Full Name *</label>
                                    <input type="text" name="name" class="form-control" required>
                                </div>

                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Grade</label>
                                        <input type="text" name="grade" class="form-control">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Section</label>
                                        <input type="text" name="section" class="form-control">
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Contact Number</label>
                                    <input type="text" name="phone" class="form-control">
                                </div>

                                <div class="mb-4">
                                    <label class="form-label">Facebook Profile</label>
                                    <input type="text" name="facebook" class="form-control">
                                </div>

                                <hr class="my-4">

                                <!-- Item Info -->
                                <h5 class="fw-semibold mb-3 d-flex align-items-center gap-2">
                                    <i data-lucide="package"></i>
                                    Item Information
                                </h5>

                                <div class="mb-3">
                                    <label class="form-label">Item Type *</label>
                                    <input type="text" name="item_type" class="form-control" required>
                                </div>

                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Brand</label>
                                        <input type="text" name="brand" class="form-control">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Model</label>
                                        <input type="text" name="model" class="form-control">
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Color</label>
                                        <input type="text" name="color" class="form-control">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Casing / Cover</label>
                                        <input type="text" name="casing" class="form-control">
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Stickers / Marks</label>
                                    <input type="text" name="stickers" class="form-control">
                                </div>

                                <div class="mb-4">
                                    <label class="form-label">Item Description</label>
                                    <textarea name="description" class="form-control" rows="3"></textarea>
                                </div>

                                <button type="submit" class="btn btn-primary w-100 py-2 rounded-3">
                                    <i data-lucide="qr-code" class="me-2"></i>
                                    Generate QR Code
                                </button>

                            </form>
                        </div>
                    </div>

                    <!-- QR DISPLAY -->
                    <div class="col-lg-5">
                        <div class="p-4 rounded-4 bg-white shadow-sm border text-center h-100">
                            <h5 class="fw-semibold mb-2 d-flex justify-content-center align-items-center gap-2">
                                <i data-lucide="qr-code"></i>
                                Your BalikTag QR Code
                            </h5>

                            <p class="text-muted mb-4"> Scan this code to view owner and item details</p>

                            <div class="border border-dashed rounded-4 d-flex flex-column align-items-center justify-content-center mx-auto" style="width:220px;min-height:220px;background:#f1f5f9;">
                                @if(session('qr'))
                                    <div id="qr-wrapper">
                                        {!! session('qr') !!}
                                    </div>

                                    <button onclick="downloadQR()"
                                            class="btn btn-sm btn-outline-primary mt-3 rounded-3">
                                        <i data-lucide="download" class="me-1"></i>
                                        Download QR
                                    </button>
                                @else
                                    <i data-lucide="qr-code"
                                    style="width:64px;height:64px;color:#94a3b8;"></i>
                                @endif
                            </div>
                            <p class="text-muted small mt-3"> Fill the form and click "Generate QR Code"</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- TEAM SECTION -->
        <section id="team" style="min-height:100vh; padding:6rem 0; background:#ffffff;">
            <div class="container">
                <!-- Section Header -->
                <div class="text-center mb-5">
                    <span style="display:inline-block; padding:6px 16px; font-size:14px; font-weight:500; color:#0ea5e9; background:rgba(14,165,233,.1); border-radius:999px; margin-bottom:16px;">
                        The Team
                    </span>

                    <h2 class="fw-bold display-6 hero-title" style="font-weight:700; color:#0f172a; margin-bottom:16px;">
                        Research Authors
                    </h2>

                    <p style="max-width:720px; margin:0 auto; font-size:1.05rem; color:#64748b;">
                        Grade 10 HUMSS Students from Marcial O. Rañola Memorial School conducting Practical Research 2.
                    </p>
                </div>

                <!-- Team Grid -->
                <div class="row g-4 justify-content-center" style="max-width:900px; margin:0 auto;">
                    <!-- Member 1 -->
                    <div class="col-6 col-md-3">
                        <div class="h-100 text-center p-4 rounded-4" style="border:1px solid #e5e7eb; transition:all .35s ease; background:#ffffff;" onmouseenter="this.style.transform='translateY(-8px)';this.style.boxShadow='0 20px 40px rgba(14,165,233,.15)'" onmouseleave="this.style.transform='none';this.style.boxShadow='none'">
                            <div style="width:80px; height:80px; margin:0 auto 16px; border-radius:50%; background:linear-gradient(135deg,#2563eb,#0ea5e9); display:flex; align-items:center; justify-content:center; ransition:.3s;">
                                <span style="font-size:1.5rem;font-weight:700;color:#ffffff;">AC</span>
                            </div>
                            <h5 style="font-weight:600;color:#0f172a;margin-bottom:4px;">
                                Angelica B. Campopos
                            </h5>
                            <p style="font-size:.9rem;color:#64748b;">Researcher</p>
                        </div>
                    </div>

                    <!-- Member 2 -->
                    <div class="col-6 col-md-3">
                        <div class="h-100 text-center p-4 rounded-4" style="border:1px solid #e5e7eb; transition:.35s; background:#ffffff;" onmouseenter="this.style.transform='translateY(-8px)';this.style.boxShadow='0 20px 40px rgba(14,165,233,.15)'" onmouseleave="this.style.transform='none';this.style.boxShadow='none'">
                            <div style="width:80px;height:80px;margin:0 auto 16px;border-radius:50%;background:linear-gradient(135deg,#2563eb,#0ea5e9);display:flex;align-items:center;justify-content:center;">
                                <span style="font-size:1.5rem;font-weight:700;color:#fff;">CO</span>
                            </div>
                            <h5 style="font-weight:600;color:#0f172a;margin-bottom:4px;">
                                Chiz Ryan V. Oyardo
                            </h5>
                            <p style="font-size:.9rem;color:#64748b;">Researcher</p>
                        </div>
                    </div>

                    <!-- Member 3 -->
                    <div class="col-6 col-md-3">
                        <div class="h-100 text-center p-4 rounded-4" style="border:1px solid #e5e7eb; transition:.35s; background:#ffffff;" onmouseenter="this.style.transform='translateY(-8px)';this.style.boxShadow='0 20px 40px rgba(14,165,233,.15)'" onmouseleave="this.style.transform='none';this.style.boxShadow='none'">
                            <div style="width:80px;height:80px;margin:0 auto 16px;border-radius:50%;background:linear-gradient(135deg,#2563eb,#0ea5e9);display:flex;align-items:center;justify-content:center;">
                                <span style="font-size:1.5rem;font-weight:700;color:#fff;">JS</span>
                            </div>
                            <h5 style="font-weight:600;color:#0f172a;margin-bottom:4px;">
                                Jasmine P. Seguin
                            </h5>
                            <p style="font-size:.9rem;color:#64748b;">Researcher</p>
                        </div>
                    </div>

                    <!-- Member 4 -->
                    <div class="col-6 col-md-3">
                        <div class="h-100 text-center p-4 rounded-4" style="border:1px solid #e5e7eb; transition:.35s; background:#ffffff;" onmouseenter="this.style.transform='translateY(-8px)';this.style.boxShadow='0 20px 40px rgba(14,165,233,.15)'" onmouseleave="this.style.transform='none';this.style.boxShadow='none'">
                            <div style="width:80px;height:80px;margin:0 auto 16px;border-radius:50%;background:linear-gradient(135deg,#2563eb,#0ea5e9);display:flex;align-items:center;justify-content:center;">
                                <span style="font-size:1.5rem;font-weight:700;color:#fff;">AV</span>
                            </div>
                            <h5 style="font-weight:600;color:#0f172a;margin-bottom:4px;">
                                Allysa Jane M. Vibar
                            </h5>
                            <p style="font-size:.9rem;color:#64748b;">Researcher</p>
                        </div>
                    </div>
                </div>

                <!-- School Info -->
                <div class="text-center mt-5">
                    <div style="display:inline-block; padding:24px 32px; border-radius:20px; background:#f8fafc; border:1px solid #e5e7eb;">
                        <p style="font-size:.85rem;color:#64748b;margin-bottom:6px;">
                            Presented to the Faculty of Senior High School Department
                        </p>
                        <p style="font-size:1.1rem;font-weight:600;color:#0f172a;margin-bottom:4px;">
                            Marcial O. Rañola Memorial School
                        </p>
                        <p style="font-size:.85rem;color:#64748b;">
                            San Francisco, Guinobatan, Albay • March 2026
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <footer style="background:#0f172a; padding:3rem 0; color:#f8fafc;">
            <div class="container">
                <div class="d-flex flex-column flex-md-row align-items-center justify-content-between gap-4">

                    <!-- Logo -->
                    <div class="d-flex align-items-center gap-3">
                        <div style="
                            width:40px;
                            height:40px;
                            border-radius:10px;
                            background:rgba(248,250,252,.1);
                            display:flex;
                            align-items:center;
                            justify-content:center;">
                            
                            <i data-lucide="qr-code" style="width:20px;height:20px;"></i>
                        </div>

                        <span style="
                            font-size:1.25rem;
                            font-weight:700;
                            letter-spacing:.3px;">
                            BalikTag
                        </span>
                    </div>

                    <!-- Info -->
                    <div class="text-center text-md-end">
                        <p style="
                            font-size:.875rem;
                            color:rgba(248,250,252,.7);
                            margin-bottom:4px;">
                            A Practical Research 2 Study • Humanities and Social Sciences Academic Track
                        </p>
                        <p style="
                            font-size:.875rem;
                            color:rgba(248,250,252,.5);
                            margin:0;">
                            Marcial O. Rañola Memorial School © 2026
                        </p>
                    </div>

                </div>
            </div>
        </footer>


        <!-- Lucide Icons -->
        <script src="https://unpkg.com/lucide@latest"></script>
        <script>
            lucide.createIcons();

            // Navbar scroll transition
            const navbar = document.querySelector('.navbar');
            window.addEventListener('scroll', () => {
                if (window.scrollY > 80) {
                    navbar.classList.add('scrolled');
                } else {
                    navbar.classList.remove('scrolled');
                }
            });

            document.addEventListener("DOMContentLoaded", function () {
                const navLinks = document.querySelectorAll(".navbar-collapse a");
                const navbarCollapse = document.getElementById("mainNavbar");

                navLinks.forEach(link => {
                    link.addEventListener("click", () => {
                        if (navbarCollapse.classList.contains("show")) {
                            const bsCollapse = bootstrap.Collapse.getInstance(navbarCollapse);
                            bsCollapse.hide();
                        }
                    });
                });
            });

            function downloadQR() {
                const svg = document.querySelector("#qr-wrapper svg");
                if (!svg) return;

                const serializer = new XMLSerializer();
                const svgStr = serializer.serializeToString(svg);

                const canvas = document.createElement("canvas");
                const ctx = canvas.getContext("2d");
                const img = new Image();

                img.onload = function () {
                    canvas.width = img.width;
                    canvas.height = img.height;
                    ctx.drawImage(img, 0, 0);

                    const png = canvas.toDataURL("image/png");
                    const a = document.createElement("a");
                    a.href = png;
                    a.download = "baliktag-qr.png";
                    a.click();
                };

                img.src = "data:image/svg+xml;base64," + btoa(svgStr);
            }
        </script>
    </body>
</html>
