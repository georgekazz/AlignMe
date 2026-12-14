<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Project - Alignment</title>
    <script src="https://cdn.tailwindcss.com"></script>
    @include('partials.app')
    <link rel="stylesheet" href="{{ asset('css/createproject.css') }}" />
</head>

<body class="app-bg min-h-screen">
    @include('partials.nav')

    <main class="px-4 py-8 sm:py-12">
    <div class="am-card p-6 sm:p-10 w-full max-w-lg mx-auto">

        <h2 class="text-3xl font-bold mb-2 text-indigo-900 text-center">Create <span class="text-pink-500">New
                Project</span></h2>
        <p class="text-center text-sm text-gray-500 mb-6">Pick two parsed files to align with each other.</p>

        <div id="loadError" class="hidden mb-4 p-3 rounded-lg bg-red-50 text-red-700 text-sm"></div>
        <div id="noFiles" class="hidden mb-4 p-4 rounded-lg bg-amber-50 text-amber-800 text-sm text-center">
            You don't have any parsed files yet.
            <a href="{{ url('/uploadfile') }}" class="font-semibold underline">Upload one</a> and parse it first.
        </div>

        <form id="createProjectForm" class="space-y-5">
            <div>
                <label class="block text-indigo-900 font-semibold mb-2" for="projectName">Project Name</label>
                <input type="text" id="projectName" placeholder="e.g. Animals thesaurus alignment" required
                    maxlength="120" class="input focus:ring-2 focus:ring-yellow-400">
            </div>

            <div>
                <label class="block text-indigo-900 font-semibold mb-2" for="file1">First file</label>
                <select id="file1" required class="input focus:ring-2 focus:ring-yellow-400">
                    <option value="">-- Choose File --</option>
                </select>
                <div id="preview1" class="file-preview mt-2 hidden"></div>
            </div>

            <div class="flex justify-center">
                <span class="text-indigo-300 text-2xl" aria-hidden="true">⇄</span>
            </div>

            <div>
                <label class="block text-indigo-900 font-semibold mb-2" for="file2">Second file</label>
                <select id="file2" required class="input focus:ring-2 focus:ring-yellow-400">
                    <option value="">-- Choose File --</option>
                </select>
                <div id="preview2" class="file-preview mt-2 hidden"></div>
            </div>

            <label class="flex items-start gap-3 cursor-pointer">
                <input type="checkbox" id="shareProject" class="h-5 w-5 mt-0.5 accent-yellow-400">
                <span><span class="text-indigo-900 font-semibold">Share with everyone</span><br><span
                        class="text-xs text-gray-500">Every user can open the project, add links and vote. You can
                        change this later.</span></span>
            </label>

            <p id="sameFileWarning" class="hidden text-sm text-red-600 text-center">Please select two different files.
            </p>

            <button type="submit" id="submitBtn" disabled
                class="am-primary">
                <svg id="submitIcon" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                    stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M12 12v8M8 16l4-4 4 4" />
                </svg>
                <span id="submitLabel">Create Project</span>
            </button>
        </form>
    </div>

    <div id="toasts" class="fixed bottom-4 right-4 z-50 space-y-2 max-w-sm"></div>

    </main>

    <script>
        AlignMe.requireAuth();
        const $ = (id) => document.getElementById(id);
        const { esc, toast } = AlignMe;

        let files = [];
        async function loadUserFiles() {
            try {
                files = (await AlignMe.getJSON('/my-files')).filter(f => f.parsed).sort((a, b) => a.filename.localeCompare(b.filename));
                const s1 = $('file1'), s2 = $('file2');
                if (!files.length) { $('noFiles').classList.remove('hidden'); return; }
                files.forEach(f => {
                    const label = `${f.filename}${f.public ? ' 🌐' : ''}`;
                    s1.appendChild(new Option(label, f.id));
                    s2.appendChild(new Option(label, f.id));
                });
            } catch (err) {
                $('loadError').textContent = 'Could not load your files: ' + err.message;
                $('loadError').classList.remove('hidden');
            }
        }

        function fileById(id) { return files.find(f => String(f.id) === String(id)); }
        function renderPreview(select, box) {
            const f = fileById(select.value);
            if (!f) { box.classList.add('hidden'); return; }
            box.classList.remove('hidden');
            box.innerHTML = `<strong>${esc(f.filename)}</strong>
                <span class="badge bg-indigo-100 text-indigo-800 ml-1">${esc((f.filetype || '').toUpperCase())}</span>
                ${f.public ? '<span class="badge bg-emerald-100 text-emerald-800 ml-1">public</span>' : ''}
                <br><span class="text-purple-500">${f.created_at ? 'added ' + new Date(f.created_at).toLocaleDateString() : ''}</span>`;
        }

        function validate() {
            const f1 = $('file1').value, f2 = $('file2').value;
            const same = f1 && f2 && f1 === f2;
            $('sameFileWarning').classList.toggle('hidden', !same);
            $('submitBtn').disabled = !($('projectName').value.trim() && f1 && f2 && !same);
        }

        ['file1', 'file2', 'projectName'].forEach(id => $(id).addEventListener('input', validate));
        $('file1').addEventListener('change', () => { renderPreview($('file1'), $('preview1')); validate(); });
        $('file2').addEventListener('change', () => { renderPreview($('file2'), $('preview2')); validate(); });

        loadUserFiles();

        $('createProjectForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            const name = $('projectName').value.trim();
            const file1_id = parseInt($('file1').value, 10);
            const file2_id = parseInt($('file2').value, 10);
            if (!name || !file1_id || !file2_id || file1_id === file2_id) { validate(); return; }

            const btn = $('submitBtn');
            btn.disabled = true;
            $('submitLabel').textContent = 'Creating…';
            $('submitIcon').outerHTML = '<span class="spinner" id="submitIcon"></span>';

            try {
                const data = await AlignMe.post('/projects/', { name, file1_id, file2_id, public: $('shareProject').checked });
                toast('Project created!', 'success');
                window.location.href = AlignMe.url(`/project/${data.project_id}`);
            } catch (err) {
                toast('Failed to create project: ' + err.message, 'error');
                btn.disabled = false;
                $('submitLabel').textContent = 'Create Project';
                document.getElementById('submitIcon').outerHTML = '<svg id="submitIcon" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M12 12v8M8 16l4-4 4 4"/></svg>';
            }
        });

        // ---------- background animation ----------
    </script>
</body>

</html>