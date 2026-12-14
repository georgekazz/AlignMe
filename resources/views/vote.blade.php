<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vote on links - Alignment</title>
    <script src="https://cdn.tailwindcss.com"></script>
    @include('partials.app')
    <link rel="stylesheet" href="{{ asset('css/vote.css') }}" />
</head>

<body class="app-bg min-h-screen">
    @include('partials.nav')

    <main class="p-3 sm:p-6">
    <div class="max-w-5xl mx-auto am-card p-4 sm:p-6">

        <div class="flex flex-wrap items-center justify-end gap-3 mb-2">
            <p id="progress" class="text-sm text-gray-500"></p>
        </div>

        <h1 class="text-2xl sm:text-3xl font-bold text-indigo-900 text-center">Vote on links</h1>
        <p class="text-center text-gray-600 text-sm mt-1 mb-6">Do these two concepts really match? Your votes help
            decide which links are kept. You see the links of your own projects and of projects other users
            have shared.</p>

        <!-- Filters -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-2 mb-4">
            <input id="search" type="search" placeholder="Search concept…" class="input">
            <select id="projectFilter" class="input">
                <option value="">All projects</option>
            </select>
            <select id="relationFilter" class="input">
                <option value="">All relation types</option>
            </select>
            <select id="sort" class="input">
                <option value="unvoted">Not voted first</option>
                <option value="score">Highest score</option>
                <option value="controversial">Most disputed</option>
                <option value="popular">Most votes</option>
                <option value="newest">Newest</option>
            </select>
        </div>

        <div id="list" class="space-y-3">
            <p class="text-gray-500 text-sm text-center py-6"><span class="spinner"></span> Loading links…</p>
        </div>
        <div class="flex justify-center mt-4"><button id="more" class="btn btn-ghost hidden">Show more</button></div>
    </div>

    <div id="toasts" class="fixed bottom-4 right-4 z-50 space-y-2 max-w-sm"></div>

    </main>

    <script>
        const { getJSON, post, toast, esc, shortUri, url } = AlignMe;
        AlignMe.requireAuth();

        const PAGE = 15;
        let links = [], shown = 0;
        const projectNames = {};

        const relName = (l) => l.link_type?.name || l.link_type?.value || `type ${l.link_type_id}`;
        const srcLabel = (l) => l.source_label || shortUri(l.source_node);
        const tgtLabel = (l) => l.target_label || shortUri(l.target_node);
        const norm = (s) => String(s || '').normalize('NFD').replace(/[̀-ͯ]/g, '').toLowerCase();

        async function load() {
            try {
                const [data, mine, shared] = await Promise.all([
                    getJSON("/links-vote"),
                    getJSON("/my-projects").catch(() => []),
                    getJSON("/projects/shared").catch(() => []),
                ]);
                links = data;
                mine.forEach(p => projectNames[p.id] = p.name);
                shared.forEach(p => projectNames[p.id] = `${p.name} (${p.owner_name || "shared"})`);

                const pf = document.getElementById("projectFilter");
                [...new Set(links.map(l => l.project_id))].forEach(id => pf.appendChild(new Option(projectNames[id] || `Project #${id}`, id)));
                const rf = document.getElementById("relationFilter");
                [...new Set(links.map(relName))].sort().forEach(r => rf.appendChild(new Option(r, r)));
                render(true);
            } catch (err) {
                document.getElementById("list").innerHTML = `<p class="text-red-600 text-sm text-center py-6">${esc(err.message)}</p>`;
            }
        }

        function updateProgress() {
            const voted = links.filter(l => l.my_vote).length;
            document.getElementById("progress").textContent = links.length ? `You have voted on ${voted} of ${links.length} links` : "";
        }

        function filtered() {
            const q = norm(document.getElementById("search").value.trim());
            const pf = document.getElementById("projectFilter").value;
            const rf = document.getElementById("relationFilter").value;
            const sort = document.getElementById("sort").value;
            const out = links.filter(l =>
                (!q || [l.source_node, l.target_node, l.source_label, l.target_label].some(x => norm(x).includes(q))) &&
                (!pf || String(l.project_id) === pf) &&
                (!rf || relName(l) === rf));
            const total = (l) => (l.upvote || 0) + (l.downvote || 0);
            const sorters = {
                unvoted: (a, b) => (!!a.my_vote - !!b.my_vote) || (b.suggestion_score || 0) - (a.suggestion_score || 0),
                score: (a, b) => (b.suggestion_score || 0) - (a.suggestion_score || 0),
                controversial: (a, b) => Math.min(b.upvote, b.downvote) - Math.min(a.upvote, a.downvote) || total(b) - total(a),
                popular: (a, b) => total(b) - total(a),
                newest: (a, b) => (b.id || 0) - (a.id || 0),
            };
            return out.sort(sorters[sort]);
        }

        function render(reset) {
            const list = document.getElementById("list");
            const items = filtered();
            if (reset) { list.innerHTML = ""; shown = 0; }
            updateProgress();
            if (!items.length) {
                list.innerHTML = `<div class="text-center py-10"><p class="font-medium text-gray-700">${links.length ? "No links match the filters." : "No links to vote on yet."}</p><p class="text-sm text-gray-500">${links.length ? "" : "Links appear here once you or someone sharing a project creates them."}</p></div>`;
                document.getElementById("more").classList.add("hidden");
                return;
            }
            items.slice(shown, shown + PAGE).forEach(l => list.appendChild(card(l)));
            shown = Math.min(shown + PAGE, items.length);
            const more = document.getElementById("more");
            more.classList.toggle("hidden", shown >= items.length);
            more.textContent = `Show more (${items.length - shown} left)`;
        }

        function card(l) {
            const score = l.suggestion_score != null ? Math.round(l.suggestion_score) : null;
            const el = document.createElement("div");
            el.className = "card p-4";
            el.innerHTML = `
                <div class="flex flex-col md:flex-row md:items-center gap-3">
                    <div class="flex-1 min-w-0">
                        <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
                            <strong class="text-gray-800 truncate max-w-full" title="${esc(l.source_node)}">${esc(srcLabel(l))}</strong>
                            <span class="rel" title="${esc(l.link_type?.uri || "")}">${esc(relName(l))}</span>
                            <strong class="text-gray-800 truncate max-w-full" title="${esc(l.target_node)}">${esc(tgtLabel(l))}</strong>
                        </div>
                        <div class="text-xs text-gray-500 mt-1"><a class="hover:underline" href="${url('/project/' + l.project_id)}">${esc(projectNames[l.project_id] || "Project #" + l.project_id)}</a>${score != null ? ` · suggested at ${score}%` : " · added manually"}</div>
                        ${score != null ? `<div class="score-bar mt-2 max-w-xs"><div style="width:${score}%"></div></div>` : ""}
                    </div>
                    <div class="flex items-center gap-2 shrink-0">
                        <button class="btn btn-up" data-vote="upvote" aria-label="Agree">👍 <span data-up>${l.upvote ?? 0}</span></button>
                        <button class="btn btn-down" data-vote="downvote" aria-label="Disagree">👎 <span data-down>${l.downvote ?? 0}</span></button>
                        <button class="btn btn-ghost" data-why aria-expanded="false">Why?</button>
                    </div>
                </div>
                <div class="why hidden" data-why-panel></div>`;
            paint(el, l);
            el.querySelectorAll("[data-vote]").forEach(b => b.addEventListener("click", () => vote(l, el, b.dataset.vote)));
            el.querySelector("[data-why]").addEventListener("click", (e) => explain(l, el, e.currentTarget));
            return el;
        }

        function paint(el, l) {
            el.classList.toggle("voted-up", l.my_vote === 1);
            el.classList.toggle("voted-down", l.my_vote === -1);
            el.querySelector('[data-vote="upvote"]').classList.toggle("active", l.my_vote === 1);
            el.querySelector('[data-vote="downvote"]').classList.toggle("active", l.my_vote === -1);
            el.querySelector('[data-vote="upvote"]').setAttribute("aria-pressed", String(l.my_vote === 1));
            el.querySelector('[data-vote="downvote"]').setAttribute("aria-pressed", String(l.my_vote === -1));
        }

        async function vote(l, el, kind) {
            const wanted = kind === "upvote" ? 1 : -1;
            const type = l.my_vote === wanted ? "remove" : kind;   // clicking your own vote again removes it
            el.querySelectorAll("[data-vote]").forEach(b => b.disabled = true);
            try {
                const r = await post(`/links/${l.id}/vote`, { type });
                l.upvote = r.upvote; l.downvote = r.downvote; l.my_vote = r.my_vote;
                el.querySelector("[data-up]").textContent = r.upvote;
                el.querySelector("[data-down]").textContent = r.downvote;
                paint(el, l);
                updateProgress();
                toast(type === "remove" ? "Vote removed" : "Thanks for voting!", "success", 2000);
            } catch (err) {
                toast("Could not save vote: " + err.message, "error");
            } finally {
                el.querySelectorAll("[data-vote]").forEach(b => b.disabled = false);
            }
        }

        // ---------- explanation: how does the matcher rate this pair? ----------
        const SIGNAL_NAMES = {
            jaro_winkler: "Spelling", token_set: "Words", dice: "Bigrams", notation: "Code", label_embedding: "Label meaning",
            concept_embedding: "Concept meaning", definition_embedding: "Definition meaning", definition_tfidf: "Definition words",
            parent: "Parents", child: "Children", sibling: "Siblings", ancestor_path: "Ancestors", depth: "Depth", subtree: "Subtree"
        };
        const REL = { exactMatch: "an exact match", closeMatch: "a close match", broadMatch: "a broader concept", narrowMatch: "a narrower concept", relatedMatch: "related" };
        const pick = (d, ...keys) => { for (const k of keys) { const v = d?.[k]; if (v) return Array.isArray(v) ? v.join(" / ") : v; } return ""; };

        async function explain(l, el, btn) {
            const panel = el.querySelector("[data-why-panel]");
            const open = panel.classList.contains("hidden");
            panel.classList.toggle("hidden", !open);
            btn.textContent = open ? "Hide" : "Why?";
            btn.setAttribute("aria-expanded", String(open));
            if (!open || panel.dataset.loaded) return;
            panel.innerHTML = `<p class="text-sm text-gray-500"><span class="spinner" style="border-color:#c7d2fe;border-top-color:#4f46e5"></span> Comparing the two concepts… (the first time for a project this can take a little while)</p>`;
            const [src, tgt, cmp] = await Promise.all([
                getJSON(`/node-details/?project_id=${l.project_id}&uri=${encodeURIComponent(l.source_node)}`).catch(() => null),
                getJSON(`/node-details/?project_id=${l.project_id}&uri=${encodeURIComponent(l.target_node)}`).catch(() => null),
                getJSON(`/projects/${l.project_id}/compare?source=${encodeURIComponent(l.source_node)}&target=${encodeURIComponent(l.target_node)}`).catch(err => ({ error: err.message })),
            ]);
            const concept = (d, label, uri) => `
                <div class="bg-gray-50 rounded-lg p-3 min-w-0">
                    <div class="font-semibold text-gray-800">${esc(label)}</div>
                    ${pick(d?.details, "altLabel") ? `<div class="text-xs text-gray-500">also: ${esc(pick(d?.details, "altLabel"))}</div>` : ""}
                    ${pick(d?.details, "definition", "scopeNote", "comment") ? `<p class="text-xs text-gray-600 mt-1">${esc(pick(d?.details, "definition", "scopeNote", "comment"))}</p>` : `<p class="text-xs text-gray-400 mt-1">No definition</p>`}
                    ${pick(d?.details, "broader") ? `<div class="text-xs text-gray-500 mt-1">broader: ${esc(shortUri(pick(d?.details, "broader")))}</div>` : ""}
                    <div class="text-[11px] text-gray-400 mt-1 break-all">${esc(uri)}</div>
                </div>`;
            let verdict;
            if (cmp && !cmp.error) {
                const s = Math.round(cmp.similarity * 100);
                verdict = `<div class="text-sm mb-2">${s >= 80 ? "🟢" : s >= 55 ? "🟡" : "🔴"} The matcher rates this pair at <strong>${s}%</strong>`
                    + (cmp.suggested_relation && cmp.suggested_relation !== "uncertain" ? ` and reads the target as <strong>${esc(REL[cmp.suggested_relation] || cmp.suggested_relation)}</strong>` : "")
                    + (cmp.rank > 1 ? `; ${cmp.rank - 1} other concept${cmp.rank > 2 ? "s" : ""} score higher` : "; it is the best candidate") + `.`
                    + (cmp.best_for_source ? ` <span class="text-amber-700">Best candidate: “${esc(cmp.best_for_source.label2)}” (${Math.round(cmp.best_for_source.similarity * 100)}%).</span>` : "")
                    + (cmp.reasons?.length ? ` <span class="text-green-700">${cmp.reasons.map(esc).join(" · ")}</span>` : "") + `</div>
                    <div class="sig mb-2">${Object.entries(cmp.scores || {}).map(([k, v]) => `<div>${SIGNAL_NAMES[k] || k}<strong class="${v >= 0.7 ? "text-green-600" : v >= 0.4 ? "text-indigo-600" : "text-gray-400"}">${Math.round(v * 100)}%</strong></div>`).join("")}</div>`;
            } else {
                verdict = `<p class="text-sm mb-2 text-amber-700">The matcher could not rate this pair${cmp?.error ? ": " + esc(cmp.error) : ""}.</p>`;
            }
            panel.innerHTML = `${verdict}<div class="grid grid-cols-1 sm:grid-cols-2 gap-2">${concept(src, srcLabel(l), l.source_node)}${concept(tgt, tgtLabel(l), l.target_node)}</div>
                <p class="text-xs text-gray-400 mt-2">This is only a hint. Vote on whether the concepts really mean the same thing.</p>`;
            panel.dataset.loaded = "1";
        }

        // ---------- events ----------
        let timer = null;
        document.getElementById("search").addEventListener("input", () => { clearTimeout(timer); timer = setTimeout(() => render(true), 150); });
        ["projectFilter", "relationFilter", "sort"].forEach(id => document.getElementById(id).addEventListener("change", () => render(true)));
        document.getElementById("more").addEventListener("click", () => render(false));
        load();
    </script>
</body>

</html>