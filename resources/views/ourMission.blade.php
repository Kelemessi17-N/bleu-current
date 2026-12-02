<x-app-layout>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Our Mission</title>
    <link rel="stylesheet" href="{{ asset('css/ourMission.css') }}">
</head>
<body>
{{--<nav>Dit word een hele mooie navigatiebalk</nav>--}}

<main>
    <section id="sec1">
        <div id="ourMission">
            <div class="missionText">
                <h1>Our mission</h1>
                <p>
                    At Blue Current, we believe that protecting our oceans is everyone's responsibility.
                    Oceans cover more than 70% of our planet and play an essential role in supporting life on Earth.
                    By raising awareness and encouraging people to take action, we want to help build a cleaner,
                    healthier marine environment for everyone.
                </p>
            </div>
            <div class="media">
                <img src="{{ asset('images/turtleSwimmingVideo.png') }}" alt="An educational video about our mission and why we care as Blue Current">
            </div>
        </div>
    </section>

    <section id="sec2">
        <div id="whyWeCare">
            <div class="media">
                <img src="{{ asset('images/blueOcean.jpg') }}" alt="The blue ocean under a sky with white clouds">
            </div>
            <div class="whyCard">
                <h1>Why it matters</h1>
                <p>
                    Our oceans are essential for life on Earth. They regulate climate, provide food,
                    and support incredible biodiversity. But they're also facing unprecedented threats.
                    At Blue Current, we believe in a cleaner, healthier ocean for future generations.
                </p>
            </div>
        </div>
    </section>

    <section id="sec3">
        <div id="pillars">
            <div id="reduce">
                <img src="{{ asset('images/trash.jpg') }}" alt="A trash can">
                <h1>Reduce plastic pollution</h1>
                <p>Keep plastic out of our oceans and coastal environments.</p>
            </div>

            <div id="restore">
                <img src="{{ asset('images/coral.jpg') }}" alt="A coral piece">
                <h1>Restore marine habitats</h1>
                <p>Bring ocean ecosystems back to life.</p>
            </div>

            <div id="inspire">
                <img src="{{ asset('images/planet.jpg') }}" alt="Earth globe">
                <h1>Inspire action</h1>
                <p>Empower people and communities to make a difference.</p>
            </div>
        </div>
    </section>

    <section id="sec4">
        <div id="joinUs">
            <h1>Be part of our mission</h1>
            <p>Together, we can create cleaner oceans and a healthier planet.</p>
            <a id="donateButton" href="#">Donate Today &rarr;</a>
        </div>
    </section>
</main>

{{--<footer>Dit word een footer</footer>--}}
</body>
</html>

</x-app-layout>
