<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">


    <script src="https://cdnjs.cloudflare.com/ajax/libs/p5.js/1.6.0/p5.min.js"></script>
    <style>
        html,
        body {
            margin: 0;
            padding: 0;
            overflow: hidden;
        }

        canvas {
            display: block;
        }

        .gap {
            position: absolute;
            width: 350px;
            height: 50px;
            top: 50%;
            left: 50%;
            margin-left: -160px;
            margin-top: -25px;

        }

        h1 {
            display: inline-flex;
            margin-right: 20px;
            color: whitesmoke;

        }

        .w {
            animation-name: w;
            animation-duration: 2s;
            color: orange;
            font-size: 40px;

        }

        @keyframes w {
            0% {
                transform: translateX(400px) translateY(300px);
            }
        }

        .e {
            animation-name: e;
            animation-duration: 2s;
            color: orange;
            font-size: 40px;

        }

        @keyframes e {
            0% {
                transform: translateX(-400px) translateY(300px);
            }
        }

        .l {
            animation-name: l;
            animation-duration: 2s;
            color: orange;
            font-size: 40px;

        }

        @keyframes l {
            0% {
                transform: translateX(700px) translateY(-200px);
            }
        }

        .c {
            animation-name: c;
            animation-duration: 2s;
            color: orange;
            font-size: 40px;

        }

        @keyframes c {
            0% {
                transform: translateX(-400px) translateY(300px);
            }
        }

        .o {
            animation-name: o;
            animation-duration: 2s;
            color: orange;
            font-size: 40px;

        }

        @keyframes o {
            0% {
                transform: translateX(-800px) translateY(300px);
            }
        }

        .m {
            animation-name: m;
            animation-duration: 2s;
            color: orange;
            font-size: 40px;

        }

        @keyframes m {
            0% {
                transform: translateX(-650px) translateY(-500px);
            }
        }

        .e {
            animation-name: e;
            animation-duration: 2s;
            color: orange;
            font-size: 40px;
        }

        @keyframes e {
            0% {
                transform: translateX(-500px) translateY(500px);
            }
        }
    </style>

    <script>
        // firstly create a full window canvas
        function setup() {
            createCanvas(windowWidth, windowHeight);
            background("#FEE8D0");
            stroke(30);
            strokeWeight(2);

            // Initialize cats array
            cats = [];
            for (let i = 0; i < 5; i++) {
                for (let j = 0; j < 5; j++) {
                    let posture = postures[Math.floor(random(2))];
                    cats.push({
                        x: 100 + i * 250,
                        y: 100 + j * 250,
                        posture: posture,
                        eyeShape: shapes[Math.floor(random(2))],
                        color: catColors[Math.floor(random(catColors.length))],
                        blinkTimer: random(60, 180),
                    });
                }
            }
        }

        function draw() {
            background("#FEE8D0");
            stroke(30);
            strokeWeight(2);

            // Update and draw each cat
            cats.forEach((cat) => {
                // Update cat animations
                cat.blinkTimer--;
                if (cat.blinkTimer <= 0) {
                    cat.blinkTimer = random(60, 180);
                }

                // Draw the cat with current animation state
                drawCat(cat);
            });
        }

        function windowResized() {
            resizeCanvas(windowWidth, windowHeight);
        }

        // Global variables
        let headX = 200;
        let headY = 200;
        let headWidth = 100;
        let sittingBodyWidth = 110;
        let layingBodyWidth = 150;
        let HeadBorderRadius = 20;
        let bodyBorderRadius = 20;
        let earSize = 25;
        let eyeSize = 10;
        let arcSize = 20;

        let shapes = ["round", "line"];
        let postures = ["laying", "sitting"];
        let catColors = ["#ECD4B0", "#EE9A36", "#BDBDBB", "#C27138"];
        let cats = []; // Array to store cat objects

        function drawEars(earSize) {
            ellipse(-earSize, -0.25 * headWidth, earSize, earSize * 1.5);
            ellipse(earSize, -0.25 * headWidth, earSize, earSize * 1.5);

            // Draw inner ears
            fill("#FFB6C1"); // Light pink for inner ears
            let innerEarSize = earSize * 0.7; // 60% of outer ear size
            ellipse(-earSize, -0.25 * headWidth, innerEarSize, innerEarSize * 1.5);
            ellipse(earSize, -0.25 * headWidth, innerEarSize, innerEarSize * 1.5);
        }

        function drawEyesAndMouth(eyeShape, eyeSize, isBlinking) {
            fill(20);

            let left = -eyeSize - 10;
            let right = eyeSize + 10;
            let h = -5;
            let eyeHeight = 3;
            let eyeBorderRadius = 10;

            if (isBlinking) {
                // Draw closed eyes
                line(left - eyeSize / 2, h, left + eyeSize / 2, h);
                line(right - eyeSize / 2, h, right + eyeSize / 2, h);
            } else {
                if (eyeShape === "round") {
                    circle(left, h, eyeSize);
                    circle(right, h, eyeSize);
                } else {
                    rect(left, h, eyeSize * 1.5, eyeHeight, eyeBorderRadius);
                    rect(right, h, eyeSize * 1.5, eyeHeight, eyeBorderRadius);
                }
            }

            let mouthX = (left + right) / 2;
            let mouthY = 5;
            let mouthSize = 5;

            circle(mouthX, mouthY, mouthSize);
            noFill();
            arc(mouthX - 10, mouthY, arcSize, arcSize, 0, HALF_PI);
            arc(mouthX + 10, mouthY, arcSize, arcSize, HALF_PI, PI);
        }

        function drawHead(x, y, w, hRadius) {
            rect(x, y, w, 0.6 * w, hRadius);
        }

        function drawBodyAndTail(posture) {
            if (posture === "laying") {
                rectMode(CORNER);
                rect(layingBodyWidth + 15, 0.3 * headWidth - 5, 10, 100, 10);
                arc(
                    headWidth,
                    0.3 * headWidth,
                    layingBodyWidth,
                    layingBodyWidth,
                    PI,
                    TWO_PI,
                    CHORD
                );
            } else {
                rectMode(CORNER);
                rect(
                    -0.3 * headWidth + sittingBodyWidth - 10,
                    0.2 * headWidth + sittingBodyWidth * 0.9 - 10,
                    100,
                    10,
                    10
                );
                rect(
                    -0.3 * headWidth,
                    0.2 * headWidth,
                    sittingBodyWidth,
                    0.9 * sittingBodyWidth,
                    0,
                    60,
                    10,
                    10
                );
            }
        }

        function drawCat(cat) {
            push();
            translate(cat.x, cat.y);

            // Draw base color
            fill(cat.color);
            drawBodyAndTail(cat.posture);

            ellipseMode(CENTER);
            drawEars(earSize);
            rectMode(CENTER);
            fill(cat.color);
            drawHead(0, 0, headWidth, HeadBorderRadius);

            // Draw eyes and mouth last so they're always on top
            drawEyesAndMouth(cat.eyeShape, eyeSize, cat.blinkTimer < 10);
            pop();
        }

    </script>
</head>
<title>welcome</title>

<body>
    <nav style="background-color: orange; padding: 16px; border-radius: 5px;">
        <div style="display: flex; justify-content: flex-end; gap: 12px;">
            @if (Route::has('login'))
                @auth
                    <a href="{{ url('/dashboard') }}"
                        style="background: #fff; color: orange; padding: 8px 16px; border-radius: 5px; text-decoration: none; font-weight: bold;">Dashboard</a>
                @else
                    <a href="{{ route('login') }}"
                        style="background: #fff; color: orange; padding: 8px 16px; border-radius: 5px; text-decoration: none; font-weight: bold;">Login</a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}"
                            style="background: #fff; color: orange; padding: 8px 16px; border-radius: 5px; text-decoration: none; font-weight: bold;">Register</a>
                    @endif
                @endauth
            @endif
        </div>
    </nav>
    <div class="gap" style="width: 1000px; left: 315px;">
        <center>
            <h1 class="w">W</h1>
            <h1 class="e">E</h1>
            <h1 class="l">L</h1>
            <h1 class="c">C</h1>
            <h1 class="o">O</h1>
            <h1 class="m">M</h1>
            <h1 class="e">E</h1>
        </center>
    </div>
</body>

</html>