<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Valen-Flix | Our Story</title>
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@700&family=Roboto:wght@400;700&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --v-red: #E50914;
            --v-pink: #ff4d6d;
            --v-dark: #0f0505;
        }

        body {
            background-color: var(--v-dark);
            color: white;
            font-family: 'Roboto', sans-serif;
            margin: 0;
            padding: 0;
            overflow-x: hidden;
            scroll-behavior: smooth;
        }

        /* --- NAVIGATION --- */
        nav {
            position: fixed;
            top: 0; width: 100%;
            display: flex; align-items: center;
            padding: 20px 8%;
            background: linear-gradient(to bottom, rgba(15,5,5,0.9) 0%, transparent 100%);
            z-index: 1000;
            box-sizing: border-box;
        }

        .logo {
            font-family: 'Dancing Script', cursive;
            color: var(--v-pink);
            font-size: 32px;
            text-decoration: none;
            text-shadow: 0 0 10px rgba(255, 77, 109, 0.3);
        }

        /* --- CINEMATIC HERO SECTION --- */
        .hero {
            display: flex;
            align-items: center;
            justify-content: space-between;
            min-height: 85vh;
            padding: 80px 8% 40px 8%;
            background: radial-gradient(circle at top right, #2a0505, var(--v-dark));
            gap: 50px;
            box-sizing: border-box;
        }

        .hero-content {
            flex: 1;
            z-index: 10;
            max-width: 500px;
        }

        .hero-title {
            font-family: 'Dancing Script', cursive;
            font-size: clamp(3rem, 8vw, 4.5rem);
            color: var(--v-pink);
            margin: 10px 0;
            line-height: 1.1;
        }

        .hero-meta {
            display: flex; gap: 15px; align-items: center; margin-bottom: 20px;
            font-weight: bold; color: #46d369;
        }

        /* --- THE VIDEO FRAME --- */
        .video-frame {
            flex: 1.2;
            position: relative;
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 5;
        }

        #bg-video {
            width: 100%;
            max-width: 600px;
            height: 450px;
            border-radius: 20px;
            object-fit: cover;
            box-shadow: 0 20px 50px rgba(0,0,0,0.8), 0 0 20px rgba(255, 77, 109, 0.2);
            border: 1px solid rgba(255, 255, 255, 0.1);
            opacity: 0.3; /* Dim until started */
            transition: opacity 1s ease, transform 0.5s ease;
            background: #000;
        }

        /* Glow effect behind video */
        .video-frame::after {
            content: "";
            position: absolute;
            width: 70%; height: 70%;
            background: var(--v-pink);
            filter: blur(100px);
            opacity: 0.1;
            z-index: -1;
        }

        .btn-play {
            background: var(--v-red);
            color: white;
            border: none;
            padding: 15px 40px;
            font-size: 1.2rem;
            font-weight: bold;
            border-radius: 4px;
            cursor: pointer;
            margin-top: 20px;
            transition: 0.3s;
        }

        .btn-play:hover { transform: scale(1.05); background: #ff1f1f; }

        /* --- MEMORIES ROW --- */
        .row { padding: 60px 8% 20px 8%; }
        .row-title {
            font-family: 'Dancing Script', cursive;
            font-size: 2.2rem;
            margin-bottom: 20px;
            color: #ffcccc;
        }

        .card-container {
    display: flex;          /* This puts them in a row */
    gap: 20px;
    overflow-x: auto;       /* This allows side-scrolling */
    padding: 20px 0;
    width: 100%;
    min-height: 200px;      /* This forces the row to stay open */
}

.card {
    position: relative;     /* Needed for the E1, E2 tags */
    width: 300px;           /* YOU MUST HAVE THIS */
    height: 170px;          /* YOU MUST HAVE THIS */
    background-color: #222; /* If image fails, you see a dark gray box */
    background-size: cover;
    background-position: center;
    border-radius: 10px;
    border: 1px solid #444; 
    flex-shrink: 0;         /* Stops the cards from squishing */
    transition: transform 0.3s ease;
}

.card:hover {
    transform: scale(1.1);
    border-color: #ff4d6d;
    z-index: 10;
}

.ep-tag {
    position: absolute;
    bottom: 10px;
    left: 10px;
    background: rgba(0, 0, 0, 0.7);
    color: white;
    padding: 4px 8px;
    font-size: 11px;
    font-weight: bold;
    border-radius: 4px;
    font-family: 'Roboto', sans-serif;
}

        /* --- FANCY QUESTION SECTION --- */
.ask-section {
    text-align: center;     /* Centers the text */
    padding: 100px 5%;
    width: 100%;            /* Ensures it spans the whole screen */
    box-sizing: border-box;
}

.ask-title {
    font-family: 'Dancing Script', cursive;
    font-size: 4rem;        /* Make it big and fancy */
    color: var(--v-pink);
    margin-bottom: 30px;
    width: 100%;
}

.btn-group {
    display: flex;
    justify-content: center; /* Centers the buttons horizontally */
    align-items: center;     /* Aligns buttons vertically */
    gap: 30px;               /* Space between Yes and No */
    margin-top: 40px;
    position: relative;      /* Keeps the "No" button nearby at start */
}

#yesBtn {
    background: white;
    color: black;
    padding: 15px 50px;
    font-size: 1.5rem;
    border-radius: 5px;
    border: none;
    font-weight: bold;
    cursor: pointer;
    transition: 0.3s;
}

#yesBtn:hover {
    background: var(--v-pink);
    color: white;
    transform: scale(1.1);
}

#noBtn {
    background: transparent;
    border: 1px solid #666;
    color: #999;
    padding: 10px 30px;
    border-radius: 5px;
    cursor: pointer;
}
        /* --- HEART PARTICLES --- */
        .heart-particle {
            position: fixed; color: var(--v-pink); pointer-events: none;
            z-index: 999; animation: floatHearts 6s linear infinite;
        }
        @keyframes floatHearts {
            0% { transform: translateY(110vh); opacity: 1; }
            100% { transform: translateY(-10vh); opacity: 0; }
        }

        /* --- RESPONSIVE (MOBILE) --- */
        @media (max-width: 900px) {
            .hero { flex-direction: column; text-align: center; padding-top: 120px; }
            #bg-video { height: 300px; }
            .hero-content { max-width: 100%; }
        }
    </style>
</head>
<body>

    <nav><a href="#" class="logo">Happy Valentine's Day</a></nav>

    <header class="hero">
        <div class="hero-content">
            <p style="color: var(--v-pink); letter-spacing: 2px; font-weight: bold; margin: 0;">HAPPY VALENTINE'S DAY</p>
            <h1 class="hero-title">My Main Character</h1>
            <div class="hero-meta">
                <span>❤️ 100% Match</span>
                <span style="color: white; opacity: 0.6; font-weight: normal;">2026</span>
                <span style="color: gold;">★★★★★</span>
            </div>
            <p style="font-size: 1.1rem; color: #ccc; line-height: 1.6;">
            Every second with you is my favorite scene. Sit back and enjoy our best memories together.
            </p>
            <button class="btn-play" id="startBtn" onclick="startDate()">▶ Start Our Forever</button>
        </div>

        <div class="video-frame">
            <video id="bg-video" loop playsinline preload="auto">
                
                <source src="vday.mp4" type="video/mp4">
            </video>
        </div>
    </header>

    <section class="row">
    <h2 class="row-title">Memories Worth Binging</h2>
    <div class="card-container">
    <!-- Card 1 -->
    <div class="card" style="background-image: url('city.JPG');">
        <span class="ep-tag">E1: FAV PHOTO</span>
    </div>

    <!-- Card 2 -->
    <div class="card" style="background-image: url('game.JPG');">
        <span class="ep-tag">E2: GAME NIGHT</span>
    </div>

    <!-- Card 3 -->
    <div class="card" style="background-image: url('kiss.JPG');">
        <span class="ep-tag">E3: SWEET MOMENTS</span>
    </div>

    <!-- Card 4 -->
    <div class="card" style="background-image: url('mirror.JPG');">
        <span class="ep-tag">E4: THE MIRROR SELFIE</span>
    </div>

    <!-- Card 5 -->
    <div class="card" style="background-image: url('baby.JPG');">
        <span class="ep-tag">E5: CUTTIE PHOO" LAY</span>
    </div>
</div>
</section>

<section class="ask-section">
    <h2 class="ask-title">Will you be my Valentine?</h2>
    <div class="btn-group">
        <button id="yesBtn" onclick="celebrate()">YES</button>
        <button id="noBtn" onmouseover="moveNo()">No</button>
    </div>
</section>

    <footer style="padding: 40px; text-align: center; color: #444; font-size: 13px;">
        Valentine's Day Original &copy; 2026 | Created with ❤️ for You
    </footer>

    <script>
        function startDate() {
            const video = document.getElementById('bg-video');
            const btn = document.getElementById('startBtn');
            
            video.play();
            video.muted = false; // Unmute
            video.style.opacity = "1";
            btn.innerHTML = "❤️ Watching Our Story";
            
            // Start heart particles
            setInterval(createHeart, 300);
        }

        function createHeart() {
            const heart = document.createElement('div');
            heart.classList.add('heart-particle');
            heart.innerHTML = '❤️';
            heart.style.left = Math.random() * 100 + 'vw';
            heart.style.fontSize = (Math.random() * 15 + 10) + 'px';
            document.body.appendChild(heart);
            setTimeout(() => { heart.remove(); }, 6000);
        }

        function moveNo() {
            const btn = document.getElementById('noBtn');
            const x = Math.random() * (window.innerWidth - btn.offsetWidth);
            const y = Math.random() * (window.innerHeight - btn.offsetHeight);
            btn.style.position = 'fixed';
            btn.style.left = x + 'px';
            btn.style.top = y + 'px';
        }

        function celebrate() {
    // 1. The pop-up message
    alert("Season 3 Officially Renewed! ❤️ I love you forever!");

    // 2. This updates the text on the page with both lines
    const title = document.querySelector('.ask-title');
    
    title.innerHTML = "I love you forever! ❤️ <br> " + 
                     "<span style='font-size: 1.6rem; color: #ff4d6d; display: block; margin-top: 15px; font-family: Roboto, sans-serif; letter-spacing: 2px;'>" +
                     "SEE YOU ON FEB 20TH • OUR 3 YEAR ANNIVERSARY" +
                     "</span>";

    // 3. Hide the buttons so she can see the full message
    document.getElementById('yesBtn').style.display = 'none';
    document.getElementById('noBtn').style.display = 'none';
}
    </script>
</body>
</html>