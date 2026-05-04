<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Restaurant Demo | Krysalis</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;900&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --black:#050505;
            --card:#111;
            --gold:#c9a449;
            --gold-light:#f8d878;
            --gray:#aaa;
        }

        * {
            margin:0;
            padding:0;
            box-sizing:border-box;
        }

        body {
            font-family:'Inter',sans-serif;
            background:var(--black);
            color:white;
            overflow-x:hidden;
        }

        .section {
            padding:90px 8%;
            max-width:1200px;
            margin:auto;
        }

        h1,h2 {
            font-family:'Playfair Display',serif;
        }

        h1 {
            font-size:3.5rem;
        }

        h2 {
            font-size:2.4rem;
            margin-bottom:20px;
        }

        p {
            color:var(--gray);
            line-height:1.6;
        }

        .btn {
            padding:14px 26px;
            border-radius:999px;
            font-weight:700;
            display:inline-block;
        }

        .btn-gold {
            background:linear-gradient(135deg,var(--gold),var(--gold-light));
            color:#111;
        }

        .btn-outline {
            border:1px solid var(--gold);
            color:var(--gold-light);
        }

        /* HERO */
        .hero {
            text-align:center;
            padding-top:120px;
        }

        .hero p {
            margin:20px auto;
            max-width:600px;
        }

        /* MENU */
        .menu-grid {
            display:grid;
            grid-template-columns:repeat(3,1fr);
            gap:20px;
        }

        .menu-item {
            background:var(--card);
            padding:20px;
            border-radius:18px;
            border:1px solid rgba(255,255,255,.08);
        }

        /* BOOKING */
        .booking-box {
            background:var(--card);
            padding:30px;
            border-radius:20px;
            border:1px solid rgba(255,255,255,.08);
        }

        .booking-box input,
        .booking-box button {
            width:100%;
            margin-top:10px;
            padding:12px;
            border-radius:10px;
            border:none;
        }

        .booking-box input {
            background:#0a0a0a;
            color:white;
        }

        /* AI CHAT */
        .chat-box {
            background:var(--card);
            padding:20px;
            border-radius:20px;
        }

        .message {
            padding:10px;
            border-radius:10px;
            margin-bottom:10px;
        }

        .bot {
            background:#222;
        }

        .user {
            background:rgba(248,216,120,.15);
            margin-left:40px;
        }

        /* REVIEWS */
        .reviews {
            display:grid;
            grid-template-columns:repeat(3,1fr);
            gap:20px;
        }

        .review {
            background:var(--card);
            padding:20px;
            border-radius:18px;
        }

        /* CTA */
        .cta {
            text-align:center;
        }

        /* MOBILE */
        @media(max-width:900px) {
            .menu-grid,
            .reviews {
                grid-template-columns:1fr;
            }
        }
    </style>
</head>

<body>

<!-- HERO -->
<section class="hero section">
    <h1>Fine Dining Experience</h1>
    <p>Book your table instantly and get answers to your questions without waiting.</p>

    <a href="#" class="btn btn-gold">Reserve Table</a>
    <br><br>
    <a href="{{ url('/') }}" class="btn btn-outline">← Back to Krysalis</a>
</section>

<!-- MENU -->
<section class="section">
    <h2>Popular Dishes</h2>

    <div class="menu-grid">
        <div class="menu-item">
            <h3>Grilled Steak</h3>
            <p>Premium cut with signature sauce</p>
        </div>

        <div class="menu-item">
            <h3>Seafood Pasta</h3>
            <p>Fresh seafood with creamy sauce</p>
        </div>

        <div class="menu-item">
            <h3>Classic Burger</h3>
            <p>Juicy beef with gourmet toppings</p>
        </div>
    </div>
</section>

<!-- BOOKING -->
<section class="section">
    <h2>Reserve a Table</h2>

    <div class="booking-box">
        <input placeholder="Name">
        <input placeholder="Guests">
        <input placeholder="Time">
        <button class="btn btn-gold">Request Reservation</button>
    </div>
</section>

<!-- AI ASSISTANT -->
<section class="section">
    <h2>AI Assistant</h2>

    <div class="chat-box">
        <div class="message user">Do you have a table for 4 tonight?</div>
        <div class="message bot">Yes, we have availability at 7 PM and 8:30 PM.</div>
        <div class="message user">Book 8:30 PM.</div>
        <div class="message bot">Reservation request received. We will confirm shortly.</div>
    </div>
</section>

<!-- REVIEWS -->
<section class="section">
    <h2>Customer Reviews</h2>

    <div class="reviews">
        <div class="review">
            <p>“Amazing experience. Booking was instant.”</p>
        </div>

        <div class="review">
            <p>“Loved the food and fast service.”</p>
        </div>

        <div class="review">
            <p>“The AI assistant made it super easy.”</p>
        </div>
    </div>
</section>

<!-- CTA -->
<section class="section cta">
    <h2>Want This For Your Restaurant?</h2>
    <p>We build systems like this for real businesses.</p>

    <a href="https://calendly.com/clarisseamurao04/new-meetingfree-website-strategy-call"
       target="_blank"
       class="btn btn-gold">
        Build This For My Restaurant
    </a>
</section>

</body>
</html>