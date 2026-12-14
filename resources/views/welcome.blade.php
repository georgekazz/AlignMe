<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Alignment - Semantic Matching Tool</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    @include('partials.app')
    <style>
        .hero-bg {
            background: linear-gradient(135deg, #6e8efb, #a777e3);
        }
        .btn-custom {
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .btn-custom:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.2);
        }
    </style>
</head>
<body class="hero-bg min-h-screen flex flex-col text-white">

    <!-- Header / Navigation -->
    <header class="w-full max-w-6xl mx-auto p-4 sm:p-6 flex items-center justify-between gap-3 z-10">
        <a href="{{ url('/') }}" class="flex items-center gap-2 text-xl font-extrabold text-white">
            <span class="w-9 h-9 rounded-xl bg-white/20 flex items-center justify-center"><img src="{{ asset('img/favicon.png') }}" alt="" class="w-5 h-5"></span>
            Alignment
        </a>
        <nav class="flex items-center gap-1 sm:gap-3 whitespace-nowrap text-sm sm:text-base" id="guestNav">
            <a href="{{ url('/login') }}" class="px-3 sm:px-4 py-2 rounded-full font-semibold text-white hover:bg-white/10">Sign in</a>
            <a href="{{ url('/register') }}" class="bg-white text-indigo-700 px-4 sm:px-5 py-2 rounded-full font-semibold shadow-md hover:bg-indigo-50">Create account</a>
        </nav>
        <a href="{{ url('/dashboard') }}" id="userNav" class="hidden bg-white text-indigo-700 px-5 py-2 rounded-full font-semibold shadow-md hover:bg-indigo-50">Open dashboard</a>
    </header>

    <!-- Hero Wrapper -->
    <main class="flex-1 flex flex-col justify-center items-center text-center px-4 pb-12">
        <div class="animate__animated animate__fadeInDown max-w-3xl">
            <h1 class="text-4xl md:text-6xl font-extrabold mb-5 leading-tight">Welcome to<br><span class="text-yellow-300">Alignment</span></h1>
            <p class="text-lg md:text-xl mb-8 text-indigo-50">Alignment finds matching concepts between two SKOS, OWL or RDF vocabularies, in any language,
                and lets your team review the matches before you publish them as SKOS mappings.</p>
            <div class="flex flex-wrap justify-center gap-3">
                <a href="{{ url('/register') }}" class="bg-yellow-400 text-indigo-900 px-7 py-3 rounded-full font-bold shadow-lg hover:bg-yellow-300 transition">Get started, it's free</a>
                <a href="{{ url('/login') }}" class="px-7 py-3 rounded-full font-semibold border border-white/60 hover:bg-white/10 transition">I have an account</a>
            </div>
        </div>

        <!-- How it works -->
        <ol class="mt-16 max-w-5xl w-full grid md:grid-cols-3 gap-6 text-left animate__animated animate__fadeInUp">
            <li class="bg-white/10 border border-white/20 rounded-2xl p-6">
                <span class="text-yellow-300 font-bold text-sm">STEP 1</span>
                <h3 class="text-xl font-bold mt-1 mb-2">Upload two vocabularies</h3>
                <p class="text-indigo-50 text-sm">RDF/XML, Turtle, N-Triples or JSON-LD. Browse them as a list, a tree or an interactive graph.</p>
            </li>
            <li class="bg-white/10 border border-white/20 rounded-2xl p-6">
                <span class="text-yellow-300 font-bold text-sm">STEP 2</span>
                <h3 class="text-xl font-bold mt-1 mb-2">Get suggested matches</h3>
                <p class="text-indigo-50 text-sm">Spelling, meaning (a multilingual language model) and hierarchy are combined, and every match says why it was suggested.</p>
            </li>
            <li class="bg-white/10 border border-white/20 rounded-2xl p-6">
                <span class="text-yellow-300 font-bold text-sm">STEP 3</span>
                <h3 class="text-xl font-bold mt-1 mb-2">Review and export</h3>
                <p class="text-indigo-50 text-sm">Share a project, vote on links with your team and export the accepted ones as SKOS mappings.</p>
            </li>
        </ol>
    </main>

    <!-- Footer -->
    <footer class="mt-auto mb-4 text-indigo-100 text-sm animate__animated animate__fadeInUp text-center">
        &copy; <span id="current-year"></span> Alignment
    </footer>

    <script>
        document.getElementById("current-year").textContent = new Date().getFullYear();
        if (AlignMe.getToken()) {  // already signed in
            document.getElementById("guestNav").classList.add("hidden");
            document.getElementById("userNav").classList.remove("hidden");
        }
    </script>
</body>
</html>
