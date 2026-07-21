<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Green Planet Plan (GPP) - In an era of ecological degradation and climate challenges, Green Planet Plan drives transformative action rooted in science, community participation, and measurable impact. We envision a Tanzania where ecosystems thrive, communities prosper, and people live in harmony with nature. Our work embeds environmental stewardship into social, economic, and cultural systems.">
    <meta name="keywords" content="Green Planet Plan, GPP, Environmental Conservation Tanzania, Climate Action Tanzania, Ecosystem Restoration Tanzania, Renewable Energy Tanzania, Youth Engagement Tanzania, Environmental Health Tanzania, Sustainable Development Tanzania, Community Participation Tanzania, Ecological Preservation Tanzania">
    <title>@yield('title', 'Green Planet Plan')</title>

    <!-- Favicon -->
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('Favicons/apple-touch-icon.png') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('Favicons/favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('Favicons/favicon-16x16.png') }}">
    <link rel="manifest" href="{{ asset('site.webmanifest') }}">
    <link rel="icon" type="image/x-icon" href="{{ asset('images/favicon.ico') }}">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" integrity="sha512-Avb2QiuDEEvB4bZJYdft2mNjVShBftLdPG8FJ0V7irTLQ8Uo0qcPxh4Plq7G5tGm0rU+1SPhVotteLpBERwTkw==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Montserrat:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Animate.css -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" integrity="sha512-c42qTSw/wPZ3/5LBzD+Bw5f7bSF2oxou6wEb+I/lqeaKV5FDIfMvvRp772y4jcJLKuGUOpbJMdg/BTl50fJYAw==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <!-- Glide.js CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@glidejs/glide@3.6.0/dist/css/glide.core.min.css" integrity="sha256-iQvKbUYvZJNv0k1pZ4z7Jd8k44Rj+OEhU9Tp2tyuIqM=" crossorigin="anonymous">

    <!-- Local CSS -->
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">

    <!-- Page-specific styles -->
    @stack('styles')
</head>
<body>
    <!-- Preloader -->
    @include('partials.preloader')

    <!-- Navigation -->
    @include('layouts.nav')

    <!-- Main Content -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    @include('layouts.footer')

    <!-- Back to Top Button -->
    <button id="backToTop" class="back-to-top">
        <i class="fas fa-chevron-up"></i>
    </button>

    <!-- Glide.js -->
    <script src="https://cdn.jsdelivr.net/npm/@glidejs/glide@3.6.0/dist/glide.min.js" integrity="sha256-D4r0X8x8vVtH0J5Z/6Cg9c5L3PZ5zTnI7Y8eJ6ICiE=" crossorigin="anonymous"></script>

    <!-- GSAP Animation Library -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.11.4/gsap.min.js" integrity="sha512-f8mwTB+Bs8a5c46DEm7HQLcJuHMBaH/UFlcgyetMqqkvTcYg4g5VXsYR71b3qC82lZytjNYvBj2pf0VekA9/FQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.11.4/ScrollTrigger.min.js" integrity="sha512-A64jm4KJbPSNWYuO0v9YCjlFzx1cVc5Qc5zq7VqEFc2vYEbql7NQjFZtI/jjBN3lVZvV6usl7gLqNx8T9HZbQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

    <!-- Local JavaScript -->
    <script src="{{ asset('js/app.js') }}"></script>

    <!-- Email addresses are decoded client-side to stop bots that scrape raw HTML from harvesting them -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('.protected-email').forEach(function (el) {
                try {
                    var data = JSON.parse(atob(el.getAttribute('data-mail')));
                    if (!el.innerHTML.trim()) {
                        var html = '';
                        if (data.icon) html += '<i class="' + data.icon + '"></i> ';
                        html += (data.text || data.email);
                        el.innerHTML = html;
                    }
                    if (el.tagName === 'A') {
                        var mailto = 'mailto:' + data.email;
                        var params = [];
                        if (data.subject) params.push('subject=' + encodeURIComponent(data.subject));
                        if (data.body) params.push('body=' + encodeURIComponent(data.body));
                        if (params.length) mailto += '?' + params.join('&');
                        el.setAttribute('href', mailto);
                    }
                } catch (e) {}
            });
        });
    </script>

    @stack('scripts')
</body>
</html>
