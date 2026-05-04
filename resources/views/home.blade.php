<!DOCTYPE html>
<html lang="en">
<head>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Krysalis | AI-Powered Website Systems</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&family=Playfair+Display:wght@600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/krysalis.css') }}">
</head>

<body>

<nav class="navbar" id="navbar">
    <a href="#home" class="logo">
        <span class="logo-mark">✦</span>Krysalis
    </a>

    <div class="nav-links" id="navLinks">
        <a href="#home">Home</a>
        <a href="#solutions">Solutions</a>
        <a href="#industries">Industries</a>
        <a href="#pricing">Pricing</a>
        <a href="#cta" class="nav-btn">Book Call</a>
    </div>

    <button class="mobile-menu" id="mobileMenu">☰</button>
</nav>
<main class="page-stack">
<header class="hero section" id="home">
    <div class="hero-content reveal">
        <div class="eyebrow">AI-powered digital systems for service businesses</div>

        <h1>
            Turn Your Website Into a
            <span class="gold-text">24/7 Customer System</span>
        </h1>

        <p>
            AI-powered websites that handle bookings, inquiries, and follow-ups automatically.
        </p>

        <div class="hero-buttons">
           <a href="https://calendly.com/clarisseamurao04/new-meetingfree-website-strategy-call" target="_blank" class="btn btn-gold">
    Book Strategy Call
</a>
            <a href="#demo" class="btn btn-outline">See Demo</a>
        </div>
    </div>

    <div class="hero-mockup reveal">
        <div class="mockup-shell">
            <div class="mockup-top">
                <span></span>
                <span></span>
                <span></span>
            </div>

            <div class="ai-panel">
                <div class="ai-title">Krysalis AI Assistant</div>

                <div class="chat-bubble">
                    Customer: Can I book an appointment for tomorrow?
                </div>

                <div class="chat-bubble typing">
                    <span id="typingText"></span>
                </div>

                <div class="chat-bubble user">
                    Customer: Book me at 3:30 PM.
                </div>

                <div class="live-row">
                    <div class="live-card">
                        <span>Lead Conversion</span>
                        <strong id="leadMetric">+38%</strong>
                    </div>

                    <div class="live-card">
                        <span>Bookings</span>
                        <strong id="bookingMetric">12</strong>
                    </div>
                </div>
            </div>
        </div>

        <div class="floating-card calendar-card">
            <span>Booking Calendar</span>
            <strong>3:30 PM</strong>
            <small>Confirmed</small>
        </div>

        <div class="floating-card metrics-card">
            <span>Automation</span>
            <strong>Live</strong>
            <small>AI follow-up active</small>
        </div>
    </div>
</header>
<section class="outcomes section" id="outcomes">
    <div class="section-heading reveal">
        <span class="eyebrow">What You Get</span>
        <h2>Turn Your Website Into a Customer Capture System</h2>
        <p>Krysalis helps service businesses turn visitors into inquiries, bookings, and follow-ups automatically.</p>
    </div>

    <div class="card-grid reveal">
        <div class="dark-card">
            <div class="icon">✦</div>
            <h3>More Bookings</h3>
            <p>Guide visitors toward appointments instead of letting them leave without action.</p>
        </div>

        <div class="dark-card">
            <div class="icon">◈</div>
            <h3>24/7 Responses</h3>
            <p>Answer questions even when you are busy, closed, or unavailable.</p>
        </div>

        <div class="dark-card">
            <div class="icon">◇</div>
            <h3>Fewer Missed Leads</h3>
            <p>Capture names, emails, phone numbers, meeting preferences, and project needs.</p>
        </div>

        <div class="dark-card">
            <div class="icon">↗</div>
            <h3>Higher Conversion</h3>
            <p>Move visitors from curiosity to scheduled calls with a clear automated flow.</p>
        </div>
    </div>
</section>

<section class="before-after section">
    <div class="section-heading reveal">
        <span class="eyebrow">Before vs After</span>
        <h2>Stop Letting Website Visitors Disappear</h2>
    </div>

    <div class="comparison-grid reveal">
        <div class="comparison-card bad">
            <h3>Before Krysalis</h3>
            <ul>
                <li>Missed messages</li>
                <li>Slow manual replies</li>
                <li>No booking flow</li>
                <li>Visitors leave without contact</li>
            </ul>
        </div>

        <div class="comparison-card good">
            <h3>After Krysalis</h3>
            <ul>
                <li>Instant AI replies</li>
                <li>Appointment lead capture</li>
                <li>Automated follow-up system</li>
                <li>More qualified strategy calls</li>
            </ul>
        </div>
    </div>
</section>

<section class="proof section">
    <div class="section-heading reveal">
        <span class="eyebrow">Live Impact</span>
        <h2>Built Around Business Outcomes</h2>
        <p>These are example performance targets your system is designed to improve.</p>
    </div>

    <div class="proof-grid reveal">
        <div class="proof-card">
            <strong>+42%</strong>
            <span>More booking opportunities</span>
        </div>

        <div class="proof-card">
            <strong>-60%</strong>
            <span>Less manual response time</span>
        </div>

        <div class="proof-card">
            <strong>3x</strong>
            <span>Faster lead qualification</span>
        </div>
    </div>
</section>

<section class="offer section" id="offer">
    <div class="section-heading reveal">
        <span class="eyebrow">Free Strategy Call</span>
        <h2>Know Exactly What Your Website Should Automate</h2>
        <p>Your call is not a generic sales pitch. It is a practical audit of where your website is losing customers.</p>
    </div>

    <div class="offer-box reveal">
        <div>
            <h3>Your Free Strategy Call Includes:</h3>
            <ul>
                <li>Website conversion audit</li>
                <li>Booking and inquiry flow review</li>
                <li>AI assistant use-case recommendation</li>
                <li>Custom automation plan</li>
            </ul>
        </div>

        <a href="YOUR-CALENDLY-LINK-HERE" target="_blank" class="btn btn-gold">
            Book Strategy Call
        </a>
    </div>
</section>

<section class="faq section" id="faq">
    <div class="section-heading reveal">
        <span class="eyebrow">FAQ</span>
        <h2>Common Questions</h2>
    </div>

    <div class="faq-grid">

    <div class="faq-item">
        <button class="faq-question">
            How much does it cost?
            <span class="faq-icon">+</span>
        </button>
        <div class="faq-answer">
            <p>Krysalis packages usually range from $199 to $699+ depending on features, pages, booking systems, and automation.</p>
        </div>
    </div>

    <div class="faq-item">
        <button class="faq-question">
            How long does it take?
            <span class="faq-icon">+</span>
        </button>
        <div class="faq-answer">
            <p>Most builds take 1–3 weeks depending on complexity and integrations.</p>
        </div>
    </div>

    <div class="faq-item">
        <button class="faq-question">
            Do I need technical skills?
            <span class="faq-icon">+</span>
        </button>
        <div class="faq-answer">
            <p>No. Everything is built so you can manage it without coding.</p>
        </div>
    </div>

</div>
<section class="problem section">
    <div class="section-heading reveal">
        <span class="eyebrow">The problem</span>
        <h2>Most Websites Don’t Convert Customers</h2>
        <p>Most websites look presentable, but they fail to capture demand, answer questions, book customers, and follow up.</p>
    </div>

    <div class="card-grid reveal">
        <div class="dark-card">
            <div class="icon">◇</div>
            <h3>No Booking System</h3>
            <p>Visitors leave when scheduling takes too much effort.</p>
        </div>

        <div class="dark-card">
            <div class="icon">✧</div>
            <h3>Missed Inquiries</h3>
            <p>Potential customers ask questions after hours and never convert.</p>
        </div>

        <div class="dark-card">
            <div class="icon">⌁</div>
            <h3>No Automation</h3>
            <p>Your team repeats tasks your website should already handle.</p>
        </div>

        <div class="dark-card">
            <div class="icon">↻</div>
            <h3>No Follow-Ups</h3>
            <p>Interested customers disappear because nobody follows up fast enough.</p>
        </div>
    </div>
</section>

<section class="system-flow section" id="solutions">
    <div class="section-heading reveal">
        <span class="eyebrow">The system</span>
        <h2>From Visitor to Repeat Customer</h2>
    </div>

    <div class="flow reveal">
        <div class="flow-node">Visitor</div>
        <div class="flow-line"></div>
        <div class="flow-node">AI Assistant</div>
        <div class="flow-line"></div>
        <div class="flow-node">Booking</div>
        <div class="flow-line"></div>
        <div class="flow-node">Reminder</div>
        <div class="flow-line"></div>
        <div class="flow-node">Follow-Up</div>
        <div class="flow-line"></div>
        <div class="flow-node">Repeat Customer</div>
    </div>
</section>

<section class="industries section" id="industries">
    <div class="section-heading reveal">
        <span class="eyebrow">Industries</span>
        <h2>Built for Service Businesses</h2>
    </div>

    <div class="industry-grid reveal">
        <div class="industry-card">
            <h3>Restaurants</h3>
            <p>Increase reservations and reduce manual inquiries.</p>
            <a href="{{ url('/demo/restaurants') }}">View Restaurant System →</a>
        </div>

        <div class="industry-card">
            <h3>Salons & Spa</h3>
            <p>Reduce no-shows with booking and reminder automation.</p>
            <a href="{{ url('/demo/salons') }}">View Salon System →</a>
        </div>

        <div class="industry-card">
            <h3>Clinics</h3>
            <p>Improve patient flow with forms, booking, and routing.</p>
            <a href="{{ url('/demo/clinics') }}">View Clinic System →</a>
        </div>
    </div>
</section>

<section class="demo section" id="demo">
    <div class="section-heading reveal">
        <span class="eyebrow">System Demo</span>
        <h2>See How Krysalis Captures Appointment Leads</h2>
        <p>Click through the flow to see how your website turns an interested visitor into a qualified appointment request.</p>
    </div>

    <div class="restaurant-demo reveal">
        <div class="demo-steps">
            <button class="demo-step active" data-step="1">
                <span>01</span>
                Visitor asks
            </button>

            <button class="demo-step" data-step="2">
                <span>02</span>
                AI qualifies
            </button>

            <button class="demo-step" data-step="3">
                <span>03</span>
                Details captured
            </button>

            <button class="demo-step" data-step="4">
                <span>04</span>
                Lead sent to you
            </button>
        </div>

        <div class="demo-screen">
            <div class="restaurant-phone">
                <div class="phone-top">
                    <span></span>
                    <strong>Krysalis Website Assistant</strong>
                </div>

                <div class="demo-panel active" id="demoStep1">
                    <div class="message user-message-demo">
                        Hi, I need a website for my business.
                    </div>

                    <div class="message user-message-demo">
                        How much does it cost?
                    </div>
                </div>

                <div class="demo-panel" id="demoStep2">
                    <div class="message bot-message-demo">
                        Krysalis packages usually range from $199 to $699+ depending on features.
                    </div>

                    <div class="message bot-message-demo">
                        Would you like to schedule a strategy call so we can recommend the right system?
                    </div>
                </div>

                <div class="demo-panel" id="demoStep3">
                    <div class="booking-confirmed">
                        <span>Lead Details Captured</span>
                        <h3>Strategy Call Request</h3>
                        <p>Name · Email · Phone · Preferred Time · Project Need</p>
                        <small>The visitor becomes a qualified lead instead of leaving your site.</small>
                    </div>
                </div>

                <div class="demo-panel" id="demoStep4">
                    <div class="message bot-message-demo">
                        Your request has been received. We will contact you soon to confirm the meeting.
                    </div>

                    <div class="booking-confirmed">
                        <span>Email Notification Sent</span>
                        <h3>New Krysalis Inquiry</h3>
                        <p>Delivered to your inbox for follow-up.</p>
                    </div>
                </div>
            </div>

            <div class="demo-insight">
                <span id="demoInsightLabel">Step 01</span>
                <h3 id="demoInsightTitle">Visitor asks about your service</h3>
                <p id="demoInsightText">
                    Instead of making visitors search or wait for a reply, the assistant starts the conversation immediately.
                </p>

                <div class="demo-metrics">
                    <div>
                        <strong id="demoBookings">1</strong>
                        <small>Lead opportunity</small>
                    </div>

                    <div>
                        <strong id="demoTime">0 min</strong>
                        <small>Manual reply time</small>
                    </div>
                </div>

                <button class="btn btn-gold" id="nextDemoStep">
                    Next Step
                </button>
            </div>
        </div>
    </div>
</section>

<section class="how section">
    <div class="section-heading reveal">
        <span class="eyebrow">How it works</span>
        <h2>Simple Process. Serious Output.</h2>
    </div>

    <div class="steps reveal">
        <div class="step">
            <span>01</span>
            <h3>Analyze</h3>
            <p>We identify where customers drop off.</p>
        </div>

        <div class="step">
            <span>02</span>
            <h3>Build</h3>
            <p>We design a premium conversion-focused website.</p>
        </div>

        <div class="step">
            <span>03</span>
            <h3>Automate</h3>
            <p>We connect booking, chat, reminders, and follow-ups.</p>
        </div>

        <div class="step">
            <span>04</span>
            <h3>Grow</h3>
            <p>We optimize for leads, retention, and revenue.</p>
        </div>
    </div>
</section>

<section class="pricing section" id="pricing">
    <div class="section-heading reveal">
        <span class="eyebrow">Pricing</span>
        <h2>Choose Your Growth System</h2>
    </div>

    <div class="pricing-grid reveal">
        <div class="price-card">
            <h3>Starter</h3>
            <p>For businesses that need a premium online presence.</p>
            <h4>$199+</h4>

            <ul>
                <li>Landing page</li>
                <li>Mobile responsive design</li>
                <li>Basic contact form</li>
                <li>SEO foundation</li>
            </ul>

            <a href="#cta" class="btn btn-outline">Start</a>
        </div>

        <div class="price-card featured">
            <div class="badge">Most Popular</div>
            <h3>Growth</h3>
            <p>For businesses ready to automate bookings and inquiries.</p>
            <h4>$399+</h4>

            <ul>
                <li>Multi-page website</li>
                <li>AI FAQ assistant</li>
                <li>Booking system</li>
                <li>Follow-up automation</li>
            </ul>

            <a href="#cta" class="btn btn-gold">Choose Growth</a>
        </div>

        <div class="price-card">
            <h3>Scale</h3>
            <p>For businesses that want a complete digital customer system.</p>
            <h4>$699+</h4>

            <ul>
                <li>Custom web system</li>
                <li>CRM integration</li>
                <li>Advanced dashboard</li>
                <li>Automation strategy</li>
            </ul>

            <a href="#cta" class="btn btn-outline">Scale Now</a>
        </div>
    </div>
</section>

<section class="ai-feature section" id="ai-assistant">
    <div class="section-heading reveal">
        <span class="eyebrow">AI Assistant</span>
        <h2>Your Business Gets a 24/7 Digital Host</h2>
        <p>
            The AI assistant answers common questions, captures booking intent, and guides customers toward reservations — even after hours.
        </p>
    </div>

    <div class="ai-assistant-layout reveal">

        <div class="ai-chat-preview">
            <div class="ai-chat-header">
                <span></span>
                <strong>Krysalis Restaurant Assistant</strong>
            </div>

            <div class="ai-message customer">
                Are you open tonight?
            </div>

            <div class="ai-message bot">
                Yes, we’re open until 10 PM. Would you like to reserve a table?
            </div>

            <div class="ai-message customer">
                Yes, table for 4 at 8 PM.
            </div>

            <div class="ai-message bot">
                Perfect. I can help confirm your reservation for 4 guests at 8 PM.
            </div>

            <div class="ai-reservation-card">
                <span>Reservation Intent Detected</span>
                <h3>Table for 4 · 8:00 PM</h3>
                <p>Ready to send to booking system</p>
            </div>
        </div>

        <div class="ai-feature-list">
            <div class="ai-feature-item">
                <span>01</span>
                <h3>Answers Customer Questions</h3>
                <p>Hours, menu questions, location, parking, reservations, and common restaurant FAQs.</p>
            </div>

            <div class="ai-feature-item">
                <span>02</span>
                <h3>Captures Booking Intent</h3>
                <p>Detects when a customer wants a table and moves them toward reservation instead of losing the conversation.</p>
            </div>

            <div class="ai-feature-item">
                <span>03</span>
                <h3>Reduces Staff Interruptions</h3>
                <p>Handles repetitive questions so your staff can focus on service, kitchen flow, and guests.</p>
            </div>

            <div class="ai-feature-item">
                <span>04</span>
                <h3>Supports Follow-Ups</h3>
                <p>Can guide customers toward reminders, confirmations, and future promotions.</p>
            </div>
        </div>

    </div>
</section>

<section class="final-cta" id="cta">
    <div class="reveal">
        <h2>Stop Losing Customers. Start Automating.</h2>
        <p>Book a strategy call, or request a free website audit if you are not ready to talk yet.</p>

        <div class="cta-actions">
            <a href="https://calendly.com/clarisseamurao04/new-meetingfree-website-strategy-call" target="_blank" class="btn btn-dark">
                Book Strategy Call
            </a>
        </div>

        @if(session('success'))
            <div class="success-message">
                {{ session('success') }}
            </div>
        @endif

        <form method="POST" action="/lead" class="lead-form">
            @csrf

            <input type="text" name="name" placeholder="Your Name" required>
            <input type="email" name="email" placeholder="Email Address" required>
            <input type="text" name="business" placeholder="Business Name">
            <textarea name="message" placeholder="What do you want your website to improve?"></textarea>

            <button type="submit" class="btn btn-dark">
                Get Free Website Audit
            </button>
        </form>
    </div>
</section>
</main>
<div class="chatbot-widget">
    <button class="chat-toggle" id="chatToggle">AI</button>

    <div class="chat-window" id="chatWindow">
        <div class="chat-header">
            <strong>Krysalis Assistant</strong>
            <button id="closeChat">×</button>
        </div>

        <div class="chat-messages" id="chatMessages">
            <div class="message bot-message">
                Hello. Ask me about Krysalis pricing, website services, AI assistants, booking systems, Automations. Would you like to schedule a strategy call?.
            </div>
        </div>

        <form class="chat-form" id="chatForm">
            <input type="text" id="chatInput" placeholder="Ask a question..." autocomplete="off">
            <button type="submit">Send</button>
        </form>
    </div>
</div>

<script src="{{ asset('js/krysalis.js') }}"></script>
</body>
</html>