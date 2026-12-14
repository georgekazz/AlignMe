{{-- Brand panel shown beside the sign-in and registration forms on wide screens. --}}
<aside class="auth-aside hidden lg:flex">
    <a href="{{ url('/') }}" class="am-brand am-brand-light" aria-label="Alignment home">
        <span class="am-logo"><img src="{{ asset('img/favicon.png') }}" alt=""></span>
        <span>Alignment</span>
    </a>

    <div class="max-w-md">
        <h2 class="text-4xl font-extrabold leading-tight">Alignment<br><span class="text-yellow-300">together.</span></h2>
        <p class="mt-4 text-indigo-50">Find matching concepts between two SKOS, OWL or RDF vocabularies, in any language,
            and review them with your team before you publish them as SKOS mappings.</p>

        <ol class="mt-10 space-y-5">
            <li class="auth-step"><span>1</span>
                <div><strong>Upload two vocabularies</strong><p>RDF/XML, Turtle, N-Triples or JSON-LD.</p></div></li>
            <li class="auth-step"><span>2</span>
                <div><strong>Get suggested matches</strong><p>Spelling, meaning and hierarchy, with the reasons for each match.</p></div></li>
            <li class="auth-step"><span>3</span>
                <div><strong>Review and export</strong><p>Vote on links together and export the accepted ones.</p></div></li>
        </ol>
    </div>

    <p class="text-sm text-indigo-100">&copy; {{ date('Y') }} Alignment</p>
</aside>
