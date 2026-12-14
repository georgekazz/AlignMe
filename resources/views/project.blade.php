<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Project - Alignment</title>
    <script src="https://cdn.tailwindcss.com"></script>
    @include('partials.app')
    <link rel="stylesheet" href="{{ asset('css/project.css') }}">
</head>

<body class="app-bg min-h-screen">
    @include('partials.nav')

    <!-- Top bar -->
    <header class="project-bar">
        <div class="max-w-7xl mx-auto px-4 py-3 flex flex-wrap items-center gap-3">
            <div class="flex-1 min-w-0">
                <h1 id="projectName" class="font-bold text-indigo-900 text-lg truncate">Loading project…</h1>
                <p id="projectMeta" class="text-xs text-gray-500 truncate"></p>
            </div>

            <label id="shareSwitch" class="switch text-sm text-gray-700 hidden" title="Shared projects can be opened and voted on by every user">
                <input type="checkbox" id="shareToggle"><span class="track"></span><span>Shared</span>
            </label>

            <div class="flex flex-wrap items-center gap-2">
                <select id="exportFormat" class="input w-auto text-sm" title="Alignment export format">
                    <option value="turtle">Turtle (.ttl)</option>
                    <option value="xml">RDF/XML (.rdf)</option>
                    <option value="nt">N-Triples (.nt)</option>
                    <option value="json-ld">JSON-LD</option>
                </select>
                <button id="exportOntologyBtn" class="btn btn-secondary">Export alignment</button>
                <button id="exportLinksBtn" class="btn btn-ghost" title="Download all links as JSON">Links JSON</button>
            </div>
        </div>
    </header>

    <main class="max-w-7xl mx-auto px-4 py-6 space-y-6">

        <p id="readonlyBanner" class="readonly-banner hidden">This project belongs to another user and is shared with
            everyone. You can explore matches, add links and vote; only the owner can bulk-create links or delete
            other people's links.</p>

        <!-- Trees -->
        <section class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <div class="panel tree-panel" data-tree="1">
                <div class="panel-head">
                    <div class="min-w-0">
                        <h2 class="panel-title">File 1</h2>
                        <p class="panel-sub truncate" data-filename>—</p>
                    </div>
                    <div class="flex gap-1">
                        <button class="btn-text" data-expand-all title="Expand every branch">Expand all</button>
                        <button class="btn-text" data-collapse-all title="Collapse every branch">Collapse</button>
                    </div>
                </div>
                <div class="search-row">
                    <input type="search" placeholder="Search File 1 (Enter = next match)" class="input" data-search>
                    <span class="search-count" data-search-count></span>
                </div>
                <div class="tree-scroll">
                    <div class="tree-container" data-tree-container>
                        <p class="muted">Loading…</p>
                    </div>
                </div>
            </div>

            <div class="panel tree-panel" data-tree="2">
                <div class="panel-head">
                    <div class="min-w-0">
                        <h2 class="panel-title">File 2</h2>
                        <p class="panel-sub truncate" data-filename>—</p>
                    </div>
                    <div class="flex gap-1">
                        <button class="btn-text" data-expand-all title="Expand every branch">Expand all</button>
                        <button class="btn-text" data-collapse-all title="Collapse every branch">Collapse</button>
                    </div>
                </div>
                <div class="search-row">
                    <input type="search" placeholder="Search File 2 (Enter = next match)" class="input" data-search>
                    <span class="search-count" data-search-count></span>
                </div>
                <div class="tree-scroll">
                    <div class="tree-container" data-tree-container>
                        <p class="muted">Loading…</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Selected node + matching -->
        <section id="matchPanel" class="panel">
            <div class="flex flex-col md:flex-row md:items-start gap-4">
                <div class="flex-1 min-w-0">
                    <p class="panel-sub">Selected concept</p>
                    <h2 id="node-title" class="text-xl font-bold text-indigo-900 truncate">Click a concept in either
                        tree to start</h2>
                    <p id="node-uri" class="text-xs text-gray-500 break-all mt-1"></p>
                    <details id="node-info" class="mt-2 hidden">
                        <summary class="text-sm text-indigo-700 cursor-pointer select-none">Show properties</summary>
                        <div id="node-details" class="mt-2 text-sm space-y-1"></div>
                    </details>
                </div>

                <form id="matchForm" class="w-full md:w-auto md:min-w-[320px] space-y-3" onsubmit="return false;">
                    <div class="segmented" role="radiogroup" aria-label="Matching algorithm">
                        <label><input type="radio" name="matchingModel" value="lexical"><span>Lexical</span></label>
                        <label><input type="radio" name="matchingModel" value="semantic"><span>Semantic</span></label>
                        <label><input type="radio" name="matchingModel" value="hybrid"
                                checked><span>Hybrid</span></label>
                    </div>
                    <p id="modelHint" class="text-xs text-gray-500">Labels, definitions, meaning and hierarchy combined,
                        with similarity propagation. Recommended.</p>

                    <details class="text-sm">
                        <summary class="cursor-pointer text-indigo-700 select-none">Options</summary>
                        <div class="grid grid-cols-2 gap-3 mt-2">
                            <label class="field">Min. score <span id="thresholdValue">0.40</span>
                                <input type="range" id="minThreshold" min="0.1" max="0.95" step="0.05" value="0.4"
                                    class="w-full">
                            </label>
                            <label class="field">Max results
                                <input type="number" id="topK" min="1" max="200" value="20" class="input">
                            </label>
                            <label class="field">Neighbour match <span id="structValue">0.60</span>
                                <input type="range" id="structThreshold" min="0.3" max="0.9" step="0.05" value="0.6"
                                    class="w-full">
                            </label>
                            <label class="field">Propagation rounds
                                <input type="number" id="propagation" min="0" max="5" value="2" class="input">
                            </label>
                            <label class="col-span-2 flex items-center gap-2 text-sm" id="contextOption">
                                <input type="checkbox" id="useContext"> Include parent/child labels (semantic only)
                            </label>
                        </div>
                    </details>

                    <button id="generateSuggestionsBtn" class="btn btn-primary w-full" disabled>Find matches</button>
                    <button id="alignAllBtn" class="btn btn-secondary w-full" type="button">Align whole project</button>
                </form>
            </div>
        </section>

        <!-- Suggestions -->
        <section id="node-suggestions" class="panel hidden">
            <div class="panel-head">
                <div>
                    <h2 class="panel-title">Matches</h2>
                    <p id="suggestionsMeta" class="panel-sub"></p>
                </div>
                <div class="group relative">
                    <button class="btn-icon" aria-label="How to read scores">?</button>
                    <div class="tooltip hidden group-hover:block group-focus-within:block">
                        90–100% excellent · 70–89% good · 50–69% moderate · below 50% weak.
                        Open a card to see which signals (label, definition, hierarchy) contributed.
                    </div>
                </div>
            </div>
            <div id="suggestions-list" class="space-y-3"></div>
        </section>

        <!-- Create link -->
        <section id="linkPanel" class="panel hidden">
            <h2 class="panel-title mb-3">Create link</h2>
            <div class="grid grid-cols-1 md:grid-cols-[1fr_auto_1fr] gap-3 items-center text-sm mb-4">
                <div class="link-end"><span class="panel-sub">From</span><strong id="linkSource"
                        class="truncate block"></strong></div>
                <button id="swapDirection" class="btn-icon justify-self-center" title="Swap direction">⇄</button>
                <div class="link-end"><span class="panel-sub">To</span><strong id="linkTarget"
                        class="truncate block"></strong></div>
            </div>
            <div class="flex flex-col sm:flex-row gap-3">
                <select id="linkCategory" class="input flex-1">
                    <option value="">Category…</option>
                    <option value="SKOS">SKOS</option>
                    <option value="OWL">OWL</option>
                    <option value="RDFS">RDFS</option>
                </select>
                <select id="linkTypeSelect" class="input flex-1" disabled>
                    <option value="">Relation type…</option>
                </select>
                <button id="createLinkBtn" class="btn btn-primary" disabled>Create link</button>
            </div>
        </section>

        <!-- Existing links -->
        <section class="panel">
            <div class="panel-head">
                <h2 class="panel-title">Links in this project <span id="linksCount"
                        class="panel-sub font-normal"></span></h2>
                <button id="refreshLinks" class="btn-icon" title="Refresh">↻</button>
            </div>
            <div id="links-list" class="space-y-2">
                <p class="muted">Loading…</p>
            </div>
        </section>
    </main>

    <div id="toasts" class="fixed bottom-4 right-4 z-50 space-y-2 max-w-sm"></div>

    <script>
        const { api, getJSON, post, patch, toast, esc, pct, plural, download, filenameFrom } = AlignMe;
        AlignMe.requireAuth();
        const projectId = @json((int) $projectId);

        const state = {
            me: null,
            project: null,
            selected: null,      // { node, treeIndex, el }
            suggestion: null,    // a suggestion from the matcher, or a pair of the global alignment
            swapped: false,
        };
        const trees = {};
        const isOwner = () => !!state.project?.is_owner;

        const labelFor = (uri) => {
            for (const t of Object.values(trees)) {
                const hit = t.byUri.get(uri);
                if (hit) return hit.node.name;
            }
            return AlignMe.shortUri(uri);
        };

        // ---------------------------------------------------------------- trees
        function renderTree(treeIndex, data) {
            const panel = document.querySelector(`.tree-panel[data-tree="${treeIndex}"]`);
            const container = panel.querySelector('[data-tree-container]');
            container.innerHTML = "";
            const t = trees[treeIndex] = { container, nodes: [], byUri: new Map(), search: { matches: [], cursor: -1 } };

            function createNode(node, parentEl, depth) {
                const wrapper = document.createElement("div");
                wrapper.className = "node-wrapper";
                const card = document.createElement("div");
                const isScheme = !!node.scheme;
                card.className = "node-card" + (isScheme ? " scheme-node" : "");
                card.tabIndex = 0;
                card.dataset.uri = node.uri;
                const hasChildren = node.children && node.children.length > 0;
                const marker = node.repeat ? `<span class="repeat-mark" title="Also listed under another parent; its narrower concepts are shown there">↪ ${node.child_count || ""}</span>`
                    : node.cyclic ? '<span class="repeat-mark" title="Circular broader/narrower reference">⟲</span>' : "";
                card.innerHTML = `${hasChildren ? '<svg class="arrow arrow-collapsed" viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M9 6l6 6-6 6"/></svg>' : '<span class="leaf-dot"></span>'}<span class="node-name">${esc(node.name)}</span>${marker}${hasChildren ? `<span class="node-count">${node.children.length}</span>` : ''}`;
                if (hasChildren) card.setAttribute("aria-expanded", depth === 0 ? "true" : "false");
                wrapper.appendChild(card);

                let childrenEl = null;
                if (hasChildren) {
                    childrenEl = document.createElement("div");
                    childrenEl.className = "node-children";
                    childrenEl.hidden = depth > 0;         // first level open by default
                    if (depth === 0) card.querySelector('.arrow').classList.remove('arrow-collapsed');
                    node.children.forEach(c => createNode(c, childrenEl, depth + 1));
                    wrapper.appendChild(childrenEl);
                }
                parentEl.appendChild(wrapper);
                const entry = { node, el: card, childrenEl };
                if (!isScheme) {
                    t.nodes.push(entry);
                    if (!t.byUri.has(node.uri)) t.byUri.set(node.uri, entry);
                }

                const toggle = (open) => {
                    if (!childrenEl) return;
                    childrenEl.hidden = open === undefined ? !childrenEl.hidden : !open;
                    card.querySelector('.arrow').classList.toggle('arrow-collapsed', childrenEl.hidden);
                    card.setAttribute("aria-expanded", String(!childrenEl.hidden));
                };
                card.addEventListener("click", (e) => {
                    if (isScheme || e.target.closest('.arrow')) { e.stopPropagation(); toggle(); return; }
                    selectNode(node, treeIndex, card);
                    if (childrenEl && childrenEl.hidden) toggle(true);
                });
                card.addEventListener("keydown", (e) => {
                    if (e.key === "Enter" || e.key === " ") { e.preventDefault(); card.click(); }
                    if (e.key === "ArrowRight") toggle(true);
                    if (e.key === "ArrowLeft") toggle(false);
                });
            }

            (Array.isArray(data) ? data : [data]).forEach(n => createNode(n, container, 0));
            if (!t.nodes.length) container.innerHTML = "<p class='muted'>No concepts found in this file. It may only define properties or classes without labels.</p>";

            panel.querySelector('[data-expand-all]').onclick = () => setAll(treeIndex, false);
            panel.querySelector('[data-collapse-all]').onclick = () => setAll(treeIndex, true);
            const input = panel.querySelector('[data-search]');
            const count = panel.querySelector('[data-search-count]');
            let timer = null;
            input.oninput = () => { clearTimeout(timer); timer = setTimeout(() => runSearch(treeIndex, input.value, count), 150); };
            input.onkeydown = (e) => { if (e.key === "Enter") { e.preventDefault(); nextMatch(treeIndex, count); } };
        }

        function setAll(treeIndex, collapsed) {
            trees[treeIndex].container.querySelectorAll('.node-children').forEach(el => {
                el.hidden = collapsed;
                const card = el.previousElementSibling;
                card?.querySelector('.arrow')?.classList.toggle('arrow-collapsed', collapsed);
                card?.setAttribute("aria-expanded", String(!collapsed));
            });
        }

        function revealNode(cardEl) {
            let parent = cardEl.closest('.node-children');
            while (parent) {
                parent.hidden = false;
                const card = parent.previousElementSibling;
                card?.querySelector('.arrow')?.classList.remove('arrow-collapsed');
                card?.setAttribute("aria-expanded", "true");
                parent = parent.parentElement.closest('.node-children');
            }
            cardEl.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }

        const norm = (s) => String(s || '').normalize('NFD').replace(/[̀-ͯ]/g, '').toLowerCase().replace(/ς/g, 'σ');
        function runSearch(treeIndex, query, countEl) {
            const t = trees[treeIndex];
            const q = norm(query.trim());
            t.nodes.forEach(n => n.el.classList.remove('search-hit', 'search-current'));
            t.search = { matches: [], cursor: -1 };
            if (!q) { countEl.textContent = ""; return; }
            t.search.matches = t.nodes.filter(n => norm(n.node.name).includes(q) || n.node.uri.toLowerCase().includes(q));
            t.search.matches.forEach(n => n.el.classList.add('search-hit'));
            if (t.search.matches.length) nextMatch(treeIndex, countEl);
            else countEl.textContent = "No matches";
        }

        function nextMatch(treeIndex, countEl) {
            const s = trees[treeIndex].search;
            if (!s.matches.length) return;
            if (s.cursor >= 0) s.matches[s.cursor].el.classList.remove('search-current');
            s.cursor = (s.cursor + 1) % s.matches.length;
            const hit = s.matches[s.cursor];
            hit.el.classList.add('search-current');
            revealNode(hit.el);
            countEl.textContent = `${s.cursor + 1} / ${s.matches.length}`;
        }

        async function selectNode(node, treeIndex, el) {
            document.querySelectorAll('.node-card.selected').forEach(c => c.classList.remove('selected'));
            document.querySelectorAll('.node-card.target').forEach(c => c.classList.remove('target'));
            el.classList.add('selected');
            state.selected = { node, treeIndex, el };
            state.suggestion = null;
            state.swapped = false;

            document.getElementById("node-title").textContent = node.name;
            document.getElementById("node-uri").textContent = node.uri;
            const btn = document.getElementById("generateSuggestionsBtn");
            btn.disabled = false;
            btn.textContent = `Find matches in File ${treeIndex === 1 ? 2 : 1}`;
            document.getElementById("linkPanel").classList.add("hidden");
            document.getElementById("node-suggestions").classList.add("hidden");
            document.getElementById("matchPanel").scrollIntoView({ behavior: 'smooth', block: 'nearest' });

            const info = document.getElementById("node-info");
            const details = document.getElementById("node-details");
            info.classList.remove("hidden");
            details.innerHTML = "<p class='muted'>Loading…</p>";
            try {
                const data = await getJSON(`/node-details/?project_id=${projectId}&uri=${encodeURIComponent(node.uri)}`);
                details.innerHTML = Object.entries(data.details).map(([k, v]) =>
                    `<div><span class="detail-key">${esc(k)}</span> ${(Array.isArray(v) ? v : [v]).map(x => `<span class="detail-value">${esc(x)}</span>`).join(' ')}</div>`
                ).join("") || "<p class='muted'>No properties.</p>";
            } catch (err) {
                details.innerHTML = `<p class='text-red-600'>${esc(err.message)}</p>`;
            }
        }

        // ---------------------------------------------------------------- matching options
        const hints = {
            lexical: "Spelling and word overlap of labels (same language), notation codes, definition keywords and hierarchy. Fast, no language model.",
            semantic: "A multilingual language model compares meanings, plus hierarchy. Best when the files use different languages or synonyms.",
            hybrid: "Spelling, meaning, definitions and hierarchy combined. The most accurate choice for most vocabularies.",
        };
        document.querySelectorAll('input[name="matchingModel"]').forEach(r => r.addEventListener("change", () => {
            document.getElementById("modelHint").textContent = hints[r.value];
            document.getElementById("minThreshold").value = r.value === "lexical" ? 0.4 : 0.5;
            document.getElementById("thresholdValue").textContent = Number(document.getElementById("minThreshold").value).toFixed(2);
            document.getElementById("contextOption").classList.toggle("opacity-50", r.value === "lexical");
            document.getElementById("useContext").disabled = r.value === "lexical";
        }));
        document.getElementById("modelHint").textContent = hints.hybrid;
        document.getElementById("structThreshold").addEventListener("input", (e) => {
            document.getElementById("structValue").textContent = Number(e.target.value).toFixed(2);
        });
        document.getElementById("minThreshold").addEventListener("input", (e) => {
            document.getElementById("thresholdValue").textContent = Number(e.target.value).toFixed(2);
        });
        const clampInt = (v, lo, hi, dflt) => { const n = parseInt(v, 10); return Number.isFinite(n) ? Math.min(hi, Math.max(lo, n)) : dflt; };
        function matchParams() {
            return new URLSearchParams({
                method: document.querySelector('input[name="matchingModel"]:checked').value,
                min_threshold: document.getElementById("minThreshold").value,
                top_k: clampInt(document.getElementById("topK").value, 1, 200, 20),
                use_context: document.getElementById("useContext").checked && !document.getElementById("useContext").disabled,
                structural_threshold: document.getElementById("structThreshold").value,
                propagation_iterations: clampInt(document.getElementById("propagation").value, 0, 5, 2),
            });
        }
        const SLOW_NOTE = "The first run for a project compares every concept of both files (and loads the language model), which can take a little while. Later clicks are instant.";

        // ---------------------------------------------------------------- suggestions for one concept
        document.getElementById("generateSuggestionsBtn").addEventListener("click", async () => {
            if (!state.selected) return toast("Select a concept first", "warn");
            const params = matchParams();
            const model = params.get("method");
            params.set("node_uri", state.selected.node.uri);

            const btn = document.getElementById("generateSuggestionsBtn");
            const section = document.getElementById("node-suggestions");
            const list = document.getElementById("suggestions-list");
            btn.disabled = true; btn.innerHTML = '<span class="spinner"></span> Finding matches…';
            section.classList.remove("hidden");
            document.getElementById("suggestionsMeta").textContent = "";
            list.innerHTML = `<p class="muted"><span class="spinner" style="border-color:#c7d2fe;border-top-color:#4f46e5"></span> ${model === "lexical" ? "Comparing labels…" : SLOW_NOTE}</p>`;

            try {
                renderSuggestions(await getJSON(`/projects/${projectId}/suggestions?${params}`), model);
            } catch (err) {
                list.innerHTML = `<div class="empty"><p class="text-red-600 font-medium">Could not get matches</p><p class="muted">${esc(err.message)}</p></div>`;
            } finally {
                btn.disabled = false;
                btn.textContent = `Find matches in File ${state.selected.treeIndex === 1 ? 2 : 1}`;
            }
        });

        function renderSuggestions(data, model) {
            const list = document.getElementById("suggestions-list");
            const meta = document.getElementById("suggestionsMeta");
            list.innerHTML = "";
            state.suggestion = null;
            const s = data.suggestions || [];
            const notes = [data.summary?.lexical_note, data.summary?.semantic_note].filter(Boolean);
            meta.textContent = `${plural(data.total_matches, "candidate")} · ${data.exact_matches} exact · ${model} matching · ${data.summary.concepts_file1} × ${data.summary.concepts_file2} concepts compared`;
            if (notes.length) list.insertAdjacentHTML("beforeend", `<p class="text-xs text-amber-700">${notes.map(esc).join(" ")}</p>`);

            if (!s.length) {
                list.insertAdjacentHTML("beforeend", `<div class="empty"><p class="font-medium text-gray-700">No matches above ${pct(data.parameters?.min_threshold)}%</p><p class="muted">Lower the minimum score in Options, or try another algorithm.</p></div>`);
                return;
            }
            const exact = s.filter(x => x.is_exact_match), other = s.filter(x => !x.is_exact_match);
            if (exact.length) {
                list.insertAdjacentHTML("beforeend", `<p class="group-label text-green-700">Exact label matches (${exact.length})</p>`);
                exact.forEach(x => list.appendChild(suggestionCard(x, true)));
            }
            if (other.length) {
                list.insertAdjacentHTML("beforeend", `<p class="group-label text-indigo-700 ${exact.length ? "mt-4" : ""}">Similar concepts (${other.length})</p>`);
                other.forEach(x => list.appendChild(suggestionCard(x, false)));
            }
        }

        function scoreClass(p) { return p >= 90 ? "excellent" : p >= 70 ? "good" : p >= 50 ? "moderate" : "weak"; }

        const SIGNAL_NAMES = {
            jaro_winkler: "Spelling", token_set: "Words", dice: "Bigrams", notation: "Code",
            label_embedding: "Label meaning", concept_embedding: "Concept meaning", definition_embedding: "Definition meaning",
            definition_tfidf: "Definition words", parent: "Parents", child: "Children", sibling: "Siblings",
            ancestor_path: "Ancestors", depth: "Depth", subtree: "Subtree",
        };
        const REL_LABEL = { exactMatch: "exact match", closeMatch: "close match", broadMatch: "broader", narrowMatch: "narrower", relatedMatch: "related", uncertain: "uncertain" };

        function suggestionCard(sug, isExact) {
            const p = sug.similarity * 100;
            const breakdown = Object.entries(sug.scores || {})
                .map(([k, v]) => `<div class="score-cell"><span>${SIGNAL_NAMES[k] || k}</span><strong class="${v >= 0.7 ? "text-green-600" : v >= 0.4 ? "text-indigo-600" : "text-gray-400"}">${pct(v)}%</strong></div>`).join("");
            const rel = sug.suggested_relation;
            const conflict = sug.better_source_for_target ? `<p class="text-xs text-amber-700 mt-1">⚠ “${esc(labelFor(sug.better_source_for_target))}” fits this concept better in the overall alignment.</p>` : "";

            const card = document.createElement("div");
            card.className = `suggestion-card score-${scoreClass(p)}`;
            card.tabIndex = 0;
            card.setAttribute("role", "button");
            card.innerHTML = `
                <div class="flex items-start gap-3">
                    <div class="flex-1 min-w-0">
                        <div class="flex flex-wrap items-center gap-2">
                            ${isExact ? '<span class="badge badge-exact">exact label</span>' : ""}
                            ${rel && rel !== "uncertain" ? `<span class="badge badge-rel">${REL_LABEL[rel] || rel}</span>` : ""}
                            ${sug.in_global_alignment ? '<span class="badge badge-align">best 1:1 match</span>' : ""}
                            <h4 class="font-semibold text-gray-800 truncate">${esc(sug.label2)}</h4>
                        </div>
                        ${sug.all_labels?.length > 1 ? `<p class="text-xs text-gray-500 mt-1">Also: ${sug.all_labels.filter(l => l !== sug.label2).slice(0, 3).map(l => `<span class="detail-badge">${esc(l)}</span>`).join(" ")}</p>` : ""}
                        ${sug.definition ? `<p class="text-xs text-gray-600 mt-1 line-clamp-2">${esc(sug.definition)}</p>` : ""}
                        ${sug.reasons?.length ? `<p class="text-xs text-green-700 mt-1">✓ ${sug.reasons.map(esc).join(" · ")}</p>` : ""}
                        ${conflict}
                        <div class="score-bar-container mt-2"><div class="score-bar" style="width:${p}%"></div></div>
                    </div>
                    <div class="text-right shrink-0">
                        <div class="score-pill">${p.toFixed(0)}%</div>
                        <button class="expand-btn" type="button" aria-expanded="false">details</button>
                    </div>
                </div>
                <div class="score-details" hidden>
                    <div class="score-grid">${breakdown}</div>
                    ${sug.unavailable_signals?.length ? `<p class="text-xs text-gray-400 mt-2">Not available for this pair: ${sug.unavailable_signals.map(k => SIGNAL_NAMES[k] || k).join(", ")}</p>` : ""}
                    <p class="text-xs text-gray-500 mt-2 break-all">${esc(sug.node2)}</p>
                </div>`;

            card.querySelector(".expand-btn").addEventListener("click", (e) => {
                e.stopPropagation();
                const d = card.querySelector(".score-details");
                d.hidden = !d.hidden;
                e.currentTarget.textContent = d.hidden ? "details" : "hide";
                e.currentTarget.setAttribute("aria-expanded", String(!d.hidden));
            });
            const select = () => {
                document.querySelectorAll(".suggestion-card.selected").forEach(el => el.classList.remove("selected"));
                card.classList.add("selected");
                state.suggestion = sug;
                state.swapped = false;
                const other = trees[state.selected.treeIndex === 1 ? 2 : 1]?.byUri.get(sug.node2);
                document.querySelectorAll('.node-card.target').forEach(c => c.classList.remove('target'));
                if (other) { other.el.classList.add('target'); revealNode(other.el); }
                showLinkPanel();
                preselectRelation(rel);
            };
            card.addEventListener("click", select);
            card.addEventListener("keydown", (e) => { if (e.key === "Enter" || e.key === " ") { e.preventDefault(); select(); } });
            return card;
        }

        // ---------------------------------------------------------------- whole-project alignment
        document.getElementById("alignAllBtn").addEventListener("click", async () => {
            const params = matchParams();
            params.set("min_threshold", Math.max(0.6, Number(params.get("min_threshold"))));
            const section = document.getElementById("node-suggestions");
            const list = document.getElementById("suggestions-list");
            const meta = document.getElementById("suggestionsMeta");
            const btn = document.getElementById("alignAllBtn");
            btn.disabled = true;
            section.classList.remove("hidden");
            meta.textContent = "";
            list.innerHTML = `<p class="muted"><span class="spinner" style="border-color:#c7d2fe;border-top-color:#4f46e5"></span> Aligning every concept of File 1 with File 2… ${params.get("method") === "lexical" ? "" : SLOW_NOTE}</p>`;
            section.scrollIntoView({ behavior: "smooth", block: "start" });
            try {
                const data = await getJSON(`/projects/${projectId}/alignment?${params}`);
                meta.textContent = `${plural(data.count, "one-to-one pair")} above ${pct(data.min_threshold)}%` +
                    (data.count ? " · " + Object.entries(data.by_relation).map(([k, v]) => `${v} ${REL_LABEL[k] || k}`).join(", ") : "");
                list.innerHTML = "";
                if (!data.pairs.length) { list.innerHTML = `<div class="empty"><p class="muted">Nothing above the threshold. Lower the minimum score in Options.</p></div>`; return; }
                if (isOwner()) {
                    const bar = document.createElement("div");
                    bar.className = "flex flex-wrap gap-2 items-center mb-3";
                    bar.innerHTML = `<button id="acceptExact" class="btn btn-primary">Create links for exact matches ≥ 90%</button>
                                     <span class="muted">Created as SKOS relations; you can delete any of them below.</span>`;
                    list.appendChild(bar);
                    bar.querySelector("#acceptExact").addEventListener("click", async (e) => {
                        const b = e.currentTarget;
                        b.disabled = true;
                        try {
                            const r = await post(`/projects/${projectId}/alignment/accept`, {
                                method: params.get("method"), min_threshold: 0.9, relations: ["exactMatch"],
                                use_context: params.get("use_context") === "true",
                                structural_threshold: Number(params.get("structural_threshold")),
                                propagation_iterations: Number(params.get("propagation_iterations")),
                            });
                            toast(`Created ${plural(r.created, "link")}` + (r.already_linked ? ` (${r.already_linked} already existed)` : ""), "success");
                            loadLinks();
                        } catch (err) { toast(err.message, "error"); b.disabled = false; }
                    });
                }
                data.pairs.forEach(pair => list.appendChild(alignmentRow(pair)));
            } catch (err) {
                list.innerHTML = `<div class="empty"><p class="text-red-600 font-medium">Alignment failed</p><p class="muted">${esc(err.message)}</p></div>`;
            } finally {
                btn.disabled = false;
            }
        });

        function alignmentRow(pair) {
            const row = document.createElement("div");
            row.className = `suggestion-card score-${scoreClass(pair.similarity * 100)} py-2`;
            row.innerHTML = `<div class="flex items-center gap-3 text-sm">
                <strong class="truncate" title="${esc(pair.node1)}">${esc(pair.label1)}</strong>
                <span class="badge badge-rel shrink-0">${REL_LABEL[pair.suggested_relation] || pair.suggested_relation}</span>
                <strong class="truncate" title="${esc(pair.node2)}">${esc(pair.label2)}</strong>
                <span class="ml-auto flex items-center gap-2 shrink-0">
                    ${pair.already_linked ? '<span class="badge badge-linked">linked</span>' : '<button type="button" class="vote-btn" data-link title="Select this pair to create a link">Link…</button>'}
                    <span class="score-pill">${pct(pair.similarity)}%</span>
                </span></div>
                ${pair.reasons?.length ? `<p class="text-xs text-green-700 mt-1">✓ ${pair.reasons.map(esc).join(" · ")}</p>` : ""}`;
            const open = () => {
                const hit = trees[1]?.byUri.get(pair.node1);
                if (hit) {
                    revealNode(hit.el);
                    selectNode(hit.node, 1, hit.el).then(() => {
                        state.suggestion = pair;
                        const target = trees[2]?.byUri.get(pair.node2);
                        if (target) { target.el.classList.add('target'); }
                        showLinkPanel();
                        preselectRelation(pair.suggested_relation);
                        document.getElementById("linkPanel").scrollIntoView({ behavior: "smooth", block: "center" });
                    });
                }
            };
            row.addEventListener("click", open);
            return row;
        }

        // ---------------------------------------------------------------- create a link
        const categorySelect = document.getElementById("linkCategory");
        const typeSelect = document.getElementById("linkTypeSelect");
        let linkTypes = [];

        function linkEnds() {
            const a = { uri: state.selected.node.uri, name: state.selected.node.name };
            const b = { uri: state.suggestion.node2, name: state.suggestion.label2 };
            return state.swapped ? [b, a] : [a, b];
        }
        function showLinkPanel() {
            const [from, to] = linkEnds();
            document.getElementById("linkSource").textContent = from.name;
            document.getElementById("linkSource").title = from.uri;
            document.getElementById("linkTarget").textContent = to.name;
            document.getElementById("linkTarget").title = to.uri;
            document.getElementById("linkPanel").classList.remove("hidden");
            updateCreateBtn();
        }
        document.getElementById("swapDirection").addEventListener("click", () => {
            if (!state.suggestion) return;
            state.swapped = !state.swapped;
            showLinkPanel();
            // broader / narrower are directional: swapping the ends inverts them
            const opt = typeSelect.selectedOptions[0];
            const inverse = { broadMatch: "narrowMatch", narrowMatch: "broadMatch" }[opt?.dataset.rel];
            if (inverse) preselectRelation(inverse);
        });

        function updateCreateBtn() {
            document.getElementById("createLinkBtn").disabled = !(state.suggestion && typeSelect.value);
        }
        function fillTypes() {
            typeSelect.innerHTML = `<option value="">Relation type…</option>`;
            const types = linkTypes.filter(t => t.group === categorySelect.value);
            types.forEach(t => {
                const o = new Option(t.name || t.value || t.inner, t.id);
                o.dataset.rel = (t.uri || "").split(/[#/]/).pop();
                o.title = t.uri || "";
                typeSelect.appendChild(o);
            });
            typeSelect.disabled = !types.length;
            if (categorySelect.value && !types.length) typeSelect.innerHTML = `<option value="">No types in this category</option>`;
            updateCreateBtn();
        }
        categorySelect.addEventListener("change", fillTypes);
        typeSelect.addEventListener("change", updateCreateBtn);

        function preselectRelation(rel) {
            if (!rel || rel === "uncertain") return;
            if (categorySelect.value !== "SKOS") { categorySelect.value = "SKOS"; fillTypes(); }
            const opt = [...typeSelect.options].find(o => o.dataset.rel === rel);
            if (opt) { typeSelect.value = opt.value; updateCreateBtn(); }
        }

        document.getElementById("createLinkBtn").addEventListener("click", async () => {
            if (!state.selected || !state.suggestion) return toast("Pick a concept and a match first", "warn");
            if (!typeSelect.value) return toast("Choose a relation type", "warn");
            const [from, to] = linkEnds();
            const btn = document.getElementById("createLinkBtn");
            btn.disabled = true;
            try {
                await post(`/links/`, {
                    project_id: projectId,
                    source_node: from.uri,
                    target_node: to.uri,
                    link_type_id: Number(typeSelect.value),
                    suggestion_score: Number((state.suggestion.similarity * 100).toFixed(1)),
                });
                toast(`Linked “${from.name}” → “${to.name}”`, "success");
                loadLinks();
            } catch (err) { toast("Could not create link: " + err.message, "error"); }
            finally { btn.disabled = false; }
        });

        // ---------------------------------------------------------------- links of the project
        async function loadLinks() {
            const list = document.getElementById("links-list");
            try {
                const links = await getJSON(`/projects/${projectId}/links`);
                document.getElementById("linksCount").textContent = links.length ? `(${links.length})` : "";
                if (!links.length) { list.innerHTML = `<div class="empty"><p class="muted">No links yet. Select a concept, find matches and create the first link.</p></div>`; return; }
                list.innerHTML = "";
                links.forEach(l => list.appendChild(linkRow(l)));
            } catch (err) { list.innerHTML = `<p class="text-red-600 text-sm">${esc(err.message)}</p>`; }
        }

        function linkRow(l) {
            const typeName = l.link_type?.name || l.link_type?.value || `type #${l.link_type_id}`;
            const canDelete = isOwner() || (state.me && l.user_id === state.me.id);
            const row = document.createElement("div");
            row.className = "link-row";
            row.innerHTML = `
                <div class="min-w-0 flex-1">
                    <div class="text-sm truncate"><strong title="${esc(l.source_node)}">${esc(l.source_label || labelFor(l.source_node))}</strong>
                        <span class="rel" title="${esc(l.link_type?.uri || "")}">${esc(typeName)}</span>
                        <strong title="${esc(l.target_node)}">${esc(l.target_label || labelFor(l.target_node))}</strong></div>
                    <div class="text-xs text-gray-500">${l.suggestion_score != null ? `score ${Number(l.suggestion_score).toFixed(0)}%` : "manual"}${l.created_at ? " · " + AlignMe.fmtDate(l.created_at) : ""}</div>
                </div>
                <div class="flex items-center gap-1 shrink-0">
                    <button class="vote-btn" data-vote="upvote" title="Agree" aria-label="Agree">👍 <span>${l.upvote ?? 0}</span></button>
                    <button class="vote-btn" data-vote="downvote" title="Disagree" aria-label="Disagree">👎 <span>${l.downvote ?? 0}</span></button>
                    ${canDelete ? '<button class="btn-icon text-red-500" data-delete title="Delete link" aria-label="Delete link">✕</button>' : ''}
                </div>`;
            const paint = (mine) => {
                row.querySelector('[data-vote="upvote"]').classList.toggle("active-up", mine === 1);
                row.querySelector('[data-vote="downvote"]').classList.toggle("active-down", mine === -1);
            };
            paint(l.my_vote);
            row.querySelectorAll("[data-vote]").forEach(b => b.addEventListener("click", async () => {
                const wanted = b.dataset.vote === "upvote" ? 1 : -1;
                const type = l.my_vote === wanted ? "remove" : b.dataset.vote;   // clicking your vote again removes it
                try {
                    const r = await post(`/links/${l.id}/vote`, { type });
                    l.my_vote = r.my_vote;
                    row.querySelector('[data-vote="upvote"] span').textContent = r.upvote;
                    row.querySelector('[data-vote="downvote"] span').textContent = r.downvote;
                    paint(l.my_vote);
                } catch (err) { toast(err.message, "error"); }
            }));
            row.querySelector("[data-delete]")?.addEventListener("click", async () => {
                if (!await AlignMe.confirm("Delete link", `Delete “${l.source_label}” ${typeName} “${l.target_label}”?`)) return;
                try { await AlignMe.del(`/links/${l.id}`); toast("Link deleted", "success"); loadLinks(); }
                catch (err) { toast(err.message, "error"); }
            });
            return row;
        }
        document.getElementById("refreshLinks").addEventListener("click", loadLinks);

        // ---------------------------------------------------------------- export & sharing
        document.getElementById("exportOntologyBtn").addEventListener("click", async () => {
            const fmt = document.getElementById("exportFormat").value;
            try {
                const res = await api(`/projects/${projectId}/export?format=${encodeURIComponent(fmt)}`);
                download(await res.blob(), filenameFrom(res, `project_${projectId}_alignment`));
                const skipped = res.headers.get("X-Skipped-Links");
                if (skipped) toast(`${skipped} link(s) have a relation type without a URI and were left out`, "warn");
            } catch (err) { toast("Export failed: " + err.message, "error"); }
        });
        document.getElementById("exportLinksBtn").addEventListener("click", async () => {
            try {
                const res = await api(`/projects/${projectId}/export-links`);
                download(await res.blob(), filenameFrom(res, `project_${projectId}_links.json`));
            } catch (err) { toast("Export failed: " + err.message, "error"); }
        });

        document.getElementById("shareToggle").addEventListener("change", async (e) => {
            const box = e.currentTarget;
            box.disabled = true;
            try {
                state.project = await patch(`/projects/${projectId}`, { public: box.checked });
                toast(state.project.public ? "Project shared: every user can now open it and vote on its links" : "Project is private again", "success");
            } catch (err) { box.checked = !box.checked; toast(err.message, "error"); }
            finally { box.disabled = false; }
        });

        // ---------------------------------------------------------------- start
        async function init() {
            try {
                const [me, project, files, types] = await Promise.all([
                    getJSON(`/me`),
                    getJSON(`/projects/${projectId}`),
                    getJSON(`/project-files/${projectId}`),
                    getJSON(`/link-types`).catch(() => []),
                ]);
                state.me = me; state.project = project; linkTypes = types;
                document.getElementById("projectName").textContent = project.name || `Project ${projectId}`;
                document.title = `${project.name || "Project"} - Alignment`;
                document.getElementById("projectMeta").textContent = files.map(f => f.original_filename).join("  ⇄  ");
                if (project.is_owner) {
                    document.getElementById("shareSwitch").classList.remove("hidden");
                    document.getElementById("shareToggle").checked = !!project.public;
                } else {
                    document.getElementById("readonlyBanner").classList.remove("hidden");
                }
                files.forEach((f, i) => {
                    const panel = document.querySelector(`.tree-panel[data-tree="${i + 1}"]`);
                    panel.querySelector('[data-filename]').textContent = `${f.original_filename} · ${f.triples_count.toLocaleString()} triples`;
                    renderTree(i + 1, f.tree);
                });
            } catch (err) {
                document.querySelectorAll('[data-tree-container]').forEach(c => c.innerHTML = `<p class="text-red-600 text-sm">${esc(err.message)}</p>`);
                document.getElementById("projectName").textContent = err.status === 403 ? "This project is private" : "Could not open the project";
                toast(err.message, "error");
                return;
            }
            loadLinks();
        }
        init();
    </script>
</body>

</html>