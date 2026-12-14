<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Alignment</title>
    <script src="https://cdn.tailwindcss.com"></script>
    @include('partials.app')
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}" />
</head>

<body class="app-bg min-h-screen flex flex-col">

    @include('partials.nav')

    <main class="max-w-7xl w-full mx-auto px-4 sm:px-6 py-8 space-y-8 flex-1">

        <!-- Welcome -->
        <div>
            <h2 class="text-3xl sm:text-4xl font-extrabold mb-2 text-gray-800">
                Welcome back, <span id="userName"
                    class="bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-500 bg-clip-text text-transparent"></span>!
                👋
            </h2>
            <p class="text-gray-600">Manage your RDF files, projects, and alignments all in one place.</p>
        </div>

        <!-- Quick actions -->
        <section class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-6">
            <div class="action-card hover:border-indigo-200">
                <div class="action-icon bg-gradient-to-br from-indigo-500 to-purple-600">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                    </svg>
                </div>
                <h3 class="text-lg font-bold text-gray-800 mb-1">Upload RDF</h3>
                <p class="action-stat"><strong id="statFiles">–</strong> <span id="statFilesLabel">files</span></p>
                <a href="{{ url('/uploadfile') }}" class="btn btn-primary w-full">Upload File</a>
            </div>
            <div class="action-card hover:border-green-200">
                <div class="action-icon bg-gradient-to-br from-green-500 to-emerald-600">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m6-6H6" />
                    </svg>
                </div>
                <h3 class="text-lg font-bold text-gray-800 mb-1">Create Project</h3>
                <p class="action-stat"><strong id="statProjects">–</strong> <span id="statProjectsLabel">projects</span></p>
                <a href="{{ url('/createproject') }}" class="btn btn-green w-full">New Project</a>
            </div>
            <div class="action-card hover:border-yellow-200">
                <div class="action-icon bg-gradient-to-br from-yellow-500 to-orange-500">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M14 10h4.764a2 2 0 011.789 2.894l-3.5 7A2 2 0 0115.263 21h-4.017c-.163 0-.326-.02-.485-.06L7 20m7-10V5a2 2 0 00-2-2h-.095c-.5 0-.905.405-.905.905 0 .714-.211 1.412-.608 2.006L7 11v9m7-10h-2M7 20H5a2 2 0 01-2-2v-6a2 2 0 012-2h2.5" />
                    </svg>
                </div>
                <h3 class="text-lg font-bold text-gray-800 mb-1">Vote</h3>
                <p class="action-stat"><strong id="statToVote">–</strong> <span id="statToVoteLabel">links to review</span></p>
                <a href="{{ url('/vote') }}" class="btn btn-amber w-full">Start Voting</a>
            </div>
            <div class="action-card hover:border-purple-200">
                <div class="flex items-start justify-between">
                    <div class="action-icon bg-gradient-to-br from-purple-500 to-pink-500">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M4 5a1 1 0 011-1h4a1 1 0 011 1v7a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM14 5a1 1 0 011-1h4a1 1 0 011 1v7a1 1 0 01-1 1h-4a1 1 0 01-1-1V5zM4 16a1 1 0 011-1h4a1 1 0 011 1v3a1 1 0 01-1 1H5a1 1 0 01-1-1v-3zM14 16a1 1 0 011-1h4a1 1 0 011 1v3a1 1 0 01-1 1h-4a1 1 0 01-1-1v-3z" />
                        </svg>
                    </div>
                </div>
                <h3 class="text-lg font-bold text-gray-800 mb-1">Graph Explorer</h3>
                <p class="action-stat"><span class="text-sm text-gray-500">Any parsed file as a graph</span></p>
                <a href="{{ url('/force-tree') }}" class="btn btn-primary w-full">Open</a>
            </div>
        </section>

        <!-- Files -->
        <section class="panel">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-4">
                <h2 class="panel-title">📁 Your RDF Files <span id="filesCount" class="muted font-normal"></span></h2>
                <div class="flex gap-2 w-full sm:w-auto">
                    <input id="fileSearch" type="search" placeholder="Filter files…" class="input sm:w-56">
                    <select id="fileFilter" class="input sm:w-40">
                        <option value="all">All files</option>
                        <option value="mine">Mine</option>
                        <option value="public">Public</option>
                        <option value="unparsed">Not parsed</option>
                    </select>
                </div>
            </div>
            <div class="rows">
                <div class="row row-head files-grid">
                    <span>File</span><span>Type</span><span>Status</span><span>Visibility</span><span>Added</span><span>Actions</span>
                </div>
                <div id="filesList" class="rows">
                    <p class="muted p-2">Loading…</p>
                </div>
            </div>
            <div id="pagination" class="flex justify-center flex-wrap gap-1 mt-4"></div>
        </section>

        <!-- Projects -->
        <section class="panel">
            <h2 class="panel-title mb-4">🚀 Your Projects <span id="projectsCount" class="muted font-normal"></span>
            </h2>
            <div class="rows">
                <div class="row row-head projects-grid"><span>Name</span><span>File 1</span><span>File
                        2</span><span>Links</span><span>Created</span><span>Shared</span><span>Actions</span></div>
                <div id="projectsList" class="rows">
                    <p class="muted p-2">Loading…</p>
                </div>
            </div>
        </section>

        <!-- Projects shared by other users -->
        <section id="sharedSection" class="panel hidden">
            <h2 class="panel-title mb-1">🤝 Shared by others <span id="sharedCount" class="muted font-normal"></span></h2>
            <p class="muted text-sm mb-4">Projects other users made public. You can open them, add links and vote.</p>
            <div class="rows">
                <div class="row row-head shared-grid"><span>Name</span><span>File 1</span><span>File
                        2</span><span>Owner</span><span>Links</span><span></span></div>
                <div id="sharedList" class="rows"></div>
            </div>
        </section>

        <!-- Links -->
        <section class="panel">
            <h2 class="panel-title mb-4">🔗 My Links <span id="linksCount" class="muted font-normal"></span></h2>
            <div class="rows">
                <div class="row row-head links-grid">
                    <span>From</span><span>To</span><span>Relation</span><span>Score</span><span>Votes</span><span></span>
                </div>
                <div id="linksList" class="rows">
                    <p class="muted p-2">Loading…</p>
                </div>
            </div>
        </section>
    </main>

    <footer class="py-4 text-center text-sm text-pink-500">&copy; <span id="current-year"></span> Alignment</footer>

    <div id="toasts" class="fixed bottom-4 right-4 z-50 space-y-2 max-w-sm"></div>

    <script>
        const { getJSON, post, patch, del, toast, esc, fmtDate, shortUri, url } = AlignMe;
        AlignMe.requireAuth();
        document.getElementById("current-year").textContent = new Date().getFullYear();

        // ---------- user ----------
        let currentUser = null;
        async function loadUser() {
            currentUser = await getJSON('/me');
            document.getElementById('userName').textContent = currentUser.name;
        }

        // ---------- files ----------
        let allFiles = [], currentPage = 1;
        const rowsPerPage = 8;
        const isMine = (file) => currentUser && file.owner_id === currentUser.id;

        async function loadFiles() {
            try {
                allFiles = await getJSON('/my-files');
                setStat('Files', allFiles.length, 'file', 'files');
                allFiles.sort((a, b) => new Date(b.created_at || 0) - new Date(a.created_at || 0));
                renderFiles();
            } catch (err) {
                document.getElementById('filesList').innerHTML = `<p class="text-red-600 text-sm p-2">${esc(err.message)}</p>`;
            }
        }

        function filteredFiles() {
            const q = document.getElementById('fileSearch').value.trim().toLowerCase();
            const f = document.getElementById('fileFilter').value;
            return allFiles.filter(file => {
                if (q && !file.filename.toLowerCase().includes(q)) return false;
                if (f === 'mine' && !isMine(file)) return false;
                if (f === 'public' && !file.public) return false;
                if (f === 'unparsed' && file.parsed) return false;
                return true;
            });
        }

        function renderFiles() {
            const list = document.getElementById('filesList');
            const files = filteredFiles();
            document.getElementById('filesCount').textContent = `(${files.length})`;
            list.innerHTML = '';

            if (!files.length) {
                list.innerHTML = `<div class="text-center py-8"><p class="text-gray-700 font-medium">${allFiles.length ? 'No files match the filter.' : 'No files yet.'}</p>${allFiles.length ? '' : `<a href="${url('/uploadfile')}" class="btn btn-primary mt-3">Upload your first file</a>`}</div>`;
                document.getElementById('pagination').innerHTML = '';
                return;
            }

            const totalPages = Math.ceil(files.length / rowsPerPage);
            currentPage = Math.min(Math.max(1, currentPage), totalPages);
            files.slice((currentPage - 1) * rowsPerPage, currentPage * rowsPerPage).forEach(file => list.appendChild(fileRow(file)));

            const pag = document.getElementById('pagination');
            pag.innerHTML = '';
            if (totalPages > 1) {
                for (let i = 1; i <= totalPages; i++) {
                    const b = document.createElement('button');
                    b.textContent = i;
                    b.className = `btn btn-sm ${i === currentPage ? 'btn-primary' : 'btn-ghost'}`;
                    if (i === currentPage) b.setAttribute('aria-current', 'page');
                    b.addEventListener('click', () => { currentPage = i; renderFiles(); });
                    pag.appendChild(b);
                }
            }
        }

        function fileRow(file) {
            const mine = isMine(file);
            const status = file.status === 'error'
                ? '<span class="badge badge-red">Parse failed</span>'
                : file.parsed ? '<span class="badge badge-green">Parsed</span>' : '<span class="badge badge-gray">Not parsed</span>';
            const visibility = mine
                ? `<label class="switch text-xs" title="Public files can be used by every user"><input type="checkbox" data-public ${file.public ? 'checked' : ''}><span class="track"></span><span>${file.public ? 'Public' : 'Private'}</span></label>`
                : '<span class="badge badge-green">Public</span>';
            const row = document.createElement('div');
            row.className = 'row files-grid';
            row.innerHTML = `
                <div class="min-w-0"><div class="font-medium text-gray-800 truncate" title="${esc(file.filename)}">${esc(file.filename)}</div>${mine ? '' : '<span class="muted text-xs">shared by another user</span>'}</div>
                <div><span class="cell-label">Type</span><span class="badge badge-indigo">${esc((file.filetype || '').toUpperCase())}</span></div>
                <div><span class="cell-label">Status</span>${status}</div>
                <div><span class="cell-label">Visibility</span>${visibility}</div>
                <div><span class="cell-label">Added</span><span class="text-sm text-gray-600">${fmtDate(file.created_at)}</span></div>
                <div class="cell-actions">
                    <button class="btn btn-sm ${file.parsed ? 'btn-ghost' : 'btn-green'}" data-parse>${file.parsed ? 'Re-parse' : 'Parse'}</button>
                    <a class="btn btn-sm btn-primary ${file.parsed ? '' : 'pointer-events-none opacity-50'}" href="${url('/skosviewer/' + file.id)}" target="_blank" rel="noopener" ${file.parsed ? '' : 'aria-disabled="true" title="Parse the file first"'}>Viewer</a>
                    <a class="btn btn-sm btn-ghost ${file.parsed ? '' : 'pointer-events-none opacity-50'}" href="${url('/force-tree')}?file=${file.id}" ${file.parsed ? '' : 'aria-disabled="true"'}>Graph</a>
                    ${mine ? '<button class="btn btn-sm btn-danger" data-delete>Delete</button>' : ''}
                </div>`;

            row.querySelector('[data-parse]').addEventListener('click', async (e) => {
                const btn = e.currentTarget;
                btn.disabled = true; btn.innerHTML = '<span class="spinner"></span> Parsing…';
                try {
                    const data = await post(`/files/${file.id}/parse`);
                    toast(`Parsed ${file.filename}: ${data.triples_count.toLocaleString()} triples, ${data.concepts_count.toLocaleString()} concepts`, 'success');
                    file.parsed = true; file.status = 'parsed';
                } catch (err) {
                    toast(`Could not parse ${file.filename}: ${err.message}`, 'error', 7000);
                    file.status = 'error';
                }
                renderFiles();
            });
            row.querySelector('[data-public]')?.addEventListener('change', async (e) => {
                const box = e.currentTarget;
                box.disabled = true;
                try {
                    const updated = await patch(`/files/${file.id}`, { public: box.checked });
                    file.public = updated.public;
                    toast(file.public ? `${file.filename} is now public` : `${file.filename} is now private`, 'success');
                } catch (err) { toast(err.message, 'error'); }
                renderFiles();
            });
            row.querySelector('[data-delete]')?.addEventListener('click', async () => {
                if (!await AlignMe.confirm('Delete file', `Delete "${file.filename}"? Files used in a project cannot be deleted.`)) return;
                try {
                    await del(`/files/${file.id}`);
                    toast('File deleted', 'success');
                    loadFiles();
                } catch (err) { toast(err.message, 'error'); }
            });
            return row;
        }
        document.getElementById('fileSearch').addEventListener('input', () => { currentPage = 1; renderFiles(); });
        document.getElementById('fileFilter').addEventListener('change', () => { currentPage = 1; renderFiles(); });

        // ---------- projects ----------
        let projectNames = {};
        async function loadProjects() {
            const list = document.getElementById('projectsList');
            try {
                const projects = await getJSON('/my-projects');
                setStat('Projects', projects.length, 'project', 'projects');
                projects.forEach(p => projectNames[p.id] = p.name);
                document.getElementById('projectsCount').textContent = `(${projects.length})`;
                list.innerHTML = '';
                if (!projects.length) {
                    list.innerHTML = `<div class="text-center py-8"><p class="text-gray-700 font-medium">No projects yet.</p><p class="muted">Parse two files, then create a project to align them.</p><a href="${url('/createproject')}" class="btn btn-green mt-3">New project</a></div>`;
                    return;
                }
                projects.forEach(p => list.appendChild(projectRow(p)));
            } catch (err) {
                list.innerHTML = `<p class="text-red-600 text-sm p-2">${esc(err.message)}</p>`;
            }
        }

        function projectRow(p) {
            const row = document.createElement('div');
            row.className = 'row projects-grid';
            row.innerHTML = `
                <div class="font-medium text-gray-800 truncate" title="${esc(p.name)}">${esc(p.name)}</div>
                <div class="truncate text-sm" title="${esc(p.file1_name || '')}"><span class="cell-label">File 1</span>${esc(p.file1_name || '—')}</div>
                <div class="truncate text-sm" title="${esc(p.file2_name || '')}"><span class="cell-label">File 2</span>${esc(p.file2_name || '—')}</div>
                <div class="text-sm"><span class="cell-label">Links</span>${p.links_count}</div>
                <div class="text-sm text-gray-600"><span class="cell-label">Created</span>${fmtDate(p.created_at)}</div>
                <div><label class="switch text-xs" title="Shared projects can be opened and voted on by every user"><input type="checkbox" data-share ${p.public ? 'checked' : ''}><span class="track"></span><span>${p.public ? 'Shared' : 'Private'}</span></label></div>
                <div class="cell-actions">
                    <a href="${url('/project/' + p.id)}" class="btn btn-sm btn-primary">Open</a>
                    <button class="btn btn-sm btn-danger" data-delete>Delete</button>
                </div>`;
            row.querySelector('[data-share]').addEventListener('change', async (e) => {
                const box = e.currentTarget;
                box.disabled = true;
                try {
                    const updated = await patch(`/projects/${p.id}`, { public: box.checked });
                    p.public = updated.public;
                    box.nextElementSibling.nextElementSibling.textContent = p.public ? 'Shared' : 'Private';
                    toast(p.public ? `"${p.name}" is shared: every user can open it and vote` : `"${p.name}" is private again`, 'success');
                } catch (err) { box.checked = !box.checked; toast(err.message, 'error'); }
                finally { box.disabled = false; }
            });
            row.querySelector('[data-delete]').addEventListener('click', async () => {
                if (!await AlignMe.confirm('Delete project', `Delete "${p.name}"? Its ${p.links_count} link(s) and their votes will be removed. This cannot be undone.`)) return;
                try {
                    const data = await del(`/projects/${p.id}`);
                    toast(`Deleted "${p.name}" (${data.deleted_links} links)`, 'success');
                    loadProjects(); loadLinks();
                } catch (err) { toast(err.message, 'error'); }
            });
            return row;
        }

        async function loadShared() {
            try {
                const shared = await getJSON('/projects/shared');
                shared.forEach(p => projectNames[p.id] = p.name);
                document.getElementById('sharedSection').classList.toggle('hidden', !shared.length);
                document.getElementById('sharedCount').textContent = `(${shared.length})`;
                const list = document.getElementById('sharedList');
                list.innerHTML = '';
                shared.forEach(p => {
                    const row = document.createElement('div');
                    row.className = 'row shared-grid';
                    row.innerHTML = `
                        <div class="font-medium text-gray-800 truncate" title="${esc(p.name)}">${esc(p.name)}</div>
                        <div class="truncate text-sm"><span class="cell-label">File 1</span>${esc(p.file1_name || '—')}</div>
                        <div class="truncate text-sm"><span class="cell-label">File 2</span>${esc(p.file2_name || '—')}</div>
                        <div class="truncate text-sm"><span class="cell-label">Owner</span>${esc(p.owner_name || '—')}</div>
                        <div class="text-sm"><span class="cell-label">Links</span>${p.links_count}</div>
                        <div class="cell-actions justify-end"><a href="${url('/project/' + p.id)}" class="btn btn-sm btn-primary">Open</a></div>`;
                    list.appendChild(row);
                });
            } catch (_) { /* optional section */ }
        }

        // ---------- links ----------
        async function loadLinks() {
            const list = document.getElementById('linksList');
            try {
                const links = await getJSON('/links');
                document.getElementById('linksCount').textContent = `(${links.length})`;
                list.innerHTML = '';
                if (!links.length) {
                    list.innerHTML = `<div class="text-center py-8"><p class="text-gray-700 font-medium">You haven't created any links yet.</p><p class="muted">Open a project, pick a concept and find matches.</p></div>`;
                    return;
                }
                links.forEach(l => {
                    const row = document.createElement('div');
                    row.className = 'row links-grid';
                    const rel = l.link_type?.name || l.link_type?.value || `#${l.link_type_id}`;
                    row.innerHTML = `
                        <div class="min-w-0"><div class="font-medium text-gray-800 truncate" title="${esc(l.source_node)}">${esc(l.source_label || shortUri(l.source_node))}</div><div class="muted text-xs truncate">${esc(projectNames[l.project_id] || 'project ' + l.project_id)}</div></div>
                        <div class="font-medium text-gray-800 truncate" title="${esc(l.target_node)}"><span class="cell-label">To</span>${esc(l.target_label || shortUri(l.target_node))}</div>
                        <div><span class="cell-label">Relation</span><span class="badge badge-indigo">${esc(rel)}</span></div>
                        <div class="text-sm"><span class="cell-label">Score</span>${l.suggestion_score != null ? Number(l.suggestion_score).toFixed(0) + '%' : '—'}</div>
                        <div class="text-sm"><span class="cell-label">Votes</span>👍 ${l.upvote ?? 0} &nbsp; 👎 ${l.downvote ?? 0}</div>
                        <div class="cell-actions justify-end"><a href="${url('/project/' + l.project_id)}" class="btn btn-sm btn-ghost">Open</a><button class="btn btn-sm btn-danger" data-delete>Delete</button></div>`;
                    row.querySelector('[data-delete]').addEventListener('click', async () => {
                        if (!await AlignMe.confirm('Delete link', `Remove the link "${l.source_label}" → "${l.target_label}"?`)) return;
                        try { await del(`/links/${l.id}`); toast('Link deleted', 'success'); loadLinks(); loadProjects(); }
                        catch (err) { toast(err.message, 'error'); }
                    });
                    list.appendChild(row);
                });
            } catch (err) {
                list.innerHTML = `<p class="text-red-600 text-sm p-2">${esc(err.message)}</p>`;
            }
        }

        function setStat(name, n, one, many) {
            document.getElementById('stat' + name).textContent = n.toLocaleString();
            document.getElementById('stat' + name + 'Label').textContent = n === 1 ? one : many;
        }
        async function loadVoteCount() {
            try {
                const links = await getJSON('/links-vote');
                setStat('ToVote', links.filter(l => !l.my_vote).length, 'link to review', 'links to review');
            } catch (_) { document.getElementById('statToVote').textContent = '–'; }
        }

        // ---------- init ----------
        (async () => {
            try { await loadUser(); } catch (err) { toast(err.message, 'error'); }
            loadFiles();
            await Promise.all([loadProjects(), loadShared()]);
            loadLinks();
            loadVoteCount();
        })();
    </script>
</body>

</html>