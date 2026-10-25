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
      <a href="{{ url('/projects/admin') }}">Admin</a>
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

      <div class="grid">

        <a class="card" href="#p-distributed-systems" data-status="in-progress" data-lang="java">
          <p class="meta">In progress &bull; <span class="status-in-progress">Java</span></p>
          <h3>Interactive Distributed Software Systems</h3>
          <p>Third-semester team project on distributed, interactive application design.</p>
        </a>

        <a class="card" href="#p-bitburner" data-status="completed" data-lang="js">
          <p class="meta">In progress &bull; <span class="status-in-progress">JavaScript</span></p>
          <h3>Bitburner Automation Suite</h3>
          <p>Money-making and market-automation scripts for the Bitburner programming game.</p>
        </a>

        <a class="card" href="#p-library-db" data-status="completed" data-lang="sql">
          <p class="meta">Completed &bull; <span class="status-complete">SQL</span></p>
          <h3>Library Database Schema</h3>
          <p>ER modelling, normalization, and query practice project. Replace with your own.</p>
        </a>

        <a class="card" href="#p-claude-skill" data-status="planned" data-lang="py">
          <p class="meta">In Planned &bull; <span class="status-planned">Python</span></p>
          <h3>Claude Skill Builder</h3>
          <p>A reusable skill for scaffolding new Claude tooling, built with the skill-creator approach.</p>
        </a>

        <a class="card" href="#p-portfolio" data-status="in-progress" data-lang="js">
          <p class="meta">In progress &bull; <span class="status-in-progress">HTML/CSS</span></p>
          <h3>This portfolio</h3>
          <p>The CRUD portfolio site you're looking at right now — admin side still to come.</p>
        </a>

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

</body>
</html>
