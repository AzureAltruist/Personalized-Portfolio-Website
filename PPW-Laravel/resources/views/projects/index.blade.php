<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Projects — Elmin</title>
  <link rel="stylesheet" href="{{ asset('css/style.css') }}">
  <script src="{{ asset('js./panel.js') }}" defer></script>
  <script src="{{ asset('js./clock.js') }}" defer></script>
</head>
<body>

  <nav class="rail" aria-label="Primary">  
    <div>
      <p class="name">Elmin P.</p>
      <p class="role">Software Engineering Student, SDU</p>      <p class="clock"><span id="local-time"></span></p>
      <p class="clock"><span id="local-time"></span></p>
    </div>
    <nav>
      <a href="{{ url('/') }}">Home</a>
      <a href="{{ url('/projects') }}">Projects</a>

      {{-- Authentication Section --}}
      <div class="auth-section", style="margin-top: 1rem; border-top: 1px solid var(--line); padding-top: 1rem;"></div>
      @auth
        {{-- Displaying user's name --}}
        <p style="front-size: 0.85rem; color: var(--ink-soft); margin 0 0 0.5rem;">
        Logged in as: <strong style="color: var(--accent);"></strong>{{ Auth::user()->name }}</strong>
        </p>

        <a href="{{ url('/projects/admin') }}">Admin</a>


        {{-- Logout form --}}
        <form action="{{ route('logout') }}" method="POST" style="margin: 0;">
          @csrf
          <button type="submit" class="link-btn" style="color: #ef4444; font-size: 0.85rem; background: none; border: none; cursor: pointer; padding: 0;">
          Logout
          </button>
        </form>
      @endauth

      @guest
      <div style="display: flex; flex-direction: column; gap: 0.4rem; font-size: 0.85rem;">
        <a href="{{ route('login') }}">Log in</a>
        <a href="{{ route('register') }}" style="color: var(--ink-soft);">Register</a>
      </div>
    @endguest

    </nav>
    <div class="socials">
      <a href="https://github.com/AzureAltruist" target="_blank" rel="noopener">GitHub</a>
      <a href="#" target="_blank" rel="noopener">LinkedIn</a>
      <a href="mailto:you@example.com">Email</a>
    </div>
  </nav>

  <main>
    <div class="content">

      <h1>Projects</h1>
      <p class="lede">
        Everything below is either finished, in progress, or planned. Archived
        projects aren't shown here — only from the admin area.
      </p>

      <input type="radio" name="status" id="status-all" checked>
      <input type="radio" name="status" id="status-completed">
      <input type="radio" name="status" id="status-progress">
      <input type="radio" name="status" id="status-planned">
      <input type="radio" name="lang" id="lang-all" checked>
      <input type="radio" name="lang" id="lang-js">
      <input type="radio" name="lang" id="lang-py">
      <input type="radio" name="lang" id="lang-java">
      <input type="radio" name="lang" id="lang-sql">

      <div class="filters">
        <div class="filter-group">
          <span class="group-label">Status</span>
          <div class="options">
            <label for="status-all">All</label>
            <label for="status-completed">Completed</label>
            <label for="status-progress">In progress</label>
            <label for="status-planned">Planned</label>
          </div>
        </div>
        <div class="filter-group">
          <span class="group-label">Language</span>
          <div class="options">
            <label for="lang-all">All</label>
            <label for="lang-js">JavaScript</label>
            <label for="lang-py">Python</label>
            <label for="lang-java">Java</label>
            <label for="lang-sql">SQL</label>
          </div>
        </div>
      </div>

      <!-- Button to reload projects list via AJAX -->
      <div style="margin-bottom: 1.25rem;">
        <button type="button" class="btn" onclick="reloadProject()">
          Reload Projects (Partial View)
        </button>
        
        <!-- Button to fetch #projects in JSON format -->
        <button type="button" class="btn" onclick="reloadProjectsJson()">
          Reload Projects (JSON)
        </button>

      </div>


      <div class="grid" id="projects-container">
        @include('projects._list')
      </div>

    </div>
  </main>

  <!-- Shared backdrop, dims whenever any .panel below is the current :target -->
  <a href="#" class="backdrop" tabindex="-1" aria-hidden="true"></a>

  <!-- List of each project; the structure and description of each-->
  <aside class="panel" id="p-distributed-systems">
    <a class="panel-close" href="#">Close</a>
    <p class="meta">In progress &bull; Java &bull; Team project</p>
    <h3>Interactive Distributed Software Systems</h3>
    <p>
      Semester project covering client/server architecture, distributed state,
      and interactive real-time features. Built collaboratively as part of the
      E26 course.
    </p>
    <a class="btn" href="https://github.com/AzureAltruist" target="_blank" rel="noopener">View on GitHub</a>
  </aside>

  <aside class="panel" id="p-bitburner">
    <a class="panel-close" href="#">Close</a>
    <p class="meta">Completed &bull; JavaScript</p>
    <h3>Bitburner Automation Suite</h3>
    <p>
      A set of scripts for the Bitburner programming game — automated money
      generation, server management, and market/stock trading logic.
    </p>
    <a class="btn" href="https://github.com/AzureAltruist" target="_blank" rel="noopener">View on GitHub</a>
  </aside>

  <aside class="panel" id="p-library-db">
    <a class="panel-close" href="#">Close</a>
    <p class="meta">Completed &bull; SQL</p>
    <h3>Library Database Schema</h3>
    <p>
      Placeholder project — swap this description for a real one. Good spot
      for an ER diagram, normalization notes, or a link to a demo query set.
    </p>
    <a class="btn" href="https://github.com/AzureAltruist" target="_blank" rel="noopener">View on GitHub</a>
  </aside>

  <aside class="panel" id="p-claude-skill">
    <a class="panel-close" href="#">Close</a>
    <p class="meta">Planned &bull; Python</p>
    <h3>Claude Skill Builder</h3>
    <p>
      Scaffolding a reusable Claude skill, following the skill-creator
      methodology, to make future tool-building faster and more consistent.
    </p>
    <a class="btn" href="https://github.com/AzureAltruist" target="_blank" rel="noopener">View on GitHub</a>
  </aside>

  <aside class="panel" id="p-portfolio">
    <a class="panel-close" href="#">Close</a>
    <p class="meta">In progress &bull; HTML &amp; CSS</p>
    <h3>This portfolio</h3>
    <p>
      A CRUD-style personal portfolio: a public site for visitors and a
      separate authenticated admin area for managing project entries.
    </p>
    <a class="btn" href="https://github.com/AzureAltruist" target="_blank" rel="noopener">View on GitHub</a>
  </aside>

  <script>
    async function reloadProject() {
      const container = document.getElementById('projects-container');
      try {
        const response = await fetch('{{ url('/projects/partial') }}');
        if (!response.ok) throw new Error ('Failed to laod partial view');
        container.innerHTML = await response.text();
      } catch (error) {
        console.error('Error reloading project:', error);
      }
    }
  </script>

  <script>
    function escapeHtml(text) {
      const div = document.createElement('div');
      div.textContent = text ?? '';
      return div.innerHTML;
    }

    function slugify(text) {
      return String(text ?? '')
        .toLowerCase()
        .trim()
        .replace(/[^a-z0-9]+/g, '-')
        .replace(/^-+|-+$/g, '');
    }

    async function reloadProjectsJson() {
      const container = document.getElementById('projects-container');
      try {
        const response = await fetch('{{ url('/projects/json') }}');
        if (!response.ok) throw new Error('Failed to load JSON');
        const projects = await response.json();

        if (!projects.length) {
          container.innerHTML = '<p class="lede">No projects found in the database.</p>';
          return;
        }

        container.innerHTML = projects.map(project => {
          const desc = (project.desc ?? '').length > 90
            ? project.desc.slice(0, 90) + '...'
            : (project.desc ?? '');

          return `
            <a class="card" href="{{ url('/projects') }}/${project.id}"
              data-status="${slugify(project.status)}"
              data-lang="${escapeHtml((project.lang ?? '').toLowerCase())}">
              <p class="meta">
                ${escapeHtml(project.status)} &bull;
                <span>${escapeHtml(project.lang)}</span>
              </p>
              <h3>${escapeHtml(project.title)}</h3>
              <p>${escapeHtml(desc)}</p>
            </a>
          `;
        }).join('');
      } catch (err) {
        console.error(err);
      }
    }
  </script>

</body>
</html>
