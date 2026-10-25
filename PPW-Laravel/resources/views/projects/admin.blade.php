<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin — Elmin's Portfolio</title>
  <link rel="stylesheet" href="{{ asset('css/style.css') }}">
  <script src="{{ asset('js./clock.js') }}" defer></script>
  <script src="{{ asset('js/crud.js') }}" defer></script>
</head>
<body>

  <nav class="rail" aria-label="Primary">
    <div>
      <p class="name">Elmin P.</p>
      <p class="role">Software Engineering Student, SDU</p>
      <p class="clock"><span id="local-time"></span></p>
    </div>
    <nav>
      <a href="{{ url('/') }}">Home</a>
      <a href="{{ url('/projects') }}">Projects</a>
      <a href="{{ url('/projects/admin') }}">Admin</a>
    </nav>
    <p class="admin-note">Meant to run on localhost only.</p>
  </nav>

  <main>
    <div class="content">

      <h1>Admin</h1>
      <p class="admin-banner">
        Static mockup — no real authentication or database yet. This is here
        to plan the layout; the actual create / update / delete logic and
        HTTPS-only login come once the backend exists.
      </p>

      <section aria-labelledby="projects-heading">
        <h2 id="projects-heading">Projects</h2>
        <table class="admin-table">
          <thead>
            <tr>
              <th>Title</th>
              <th>Language</th>
              <th>Status</th>
              <th></th>
            </tr>
          </thead>
          <tbody>
            <tr data-started="2026-02-01" data-repo="https://github.com/AzureAltruist" data-desc="Semester project covering client/server architecture, distributed state, and interactive real-time features.">
              <td>Interactive Distributed Software Systems</td>
              <td>Java</td>
              <td>In progress</td>
              <td class="row-actions"><a href="#" class="edit-row">Edit</a><button type="button" class="delete-row link-btn">Delete</button></td>
            </tr>
            <tr data-started="2025-11-10" data-repo="https://github.com/AzureAltruist" data-desc="A set of scripts for the Bitburner programming game — automated money generation and market/stock trading logic.">
              <td>Bitburner Automation Suite</td>
              <td>JavaScript</td>
              <td>Completed</td>
              <td class="row-actions"><a href="#" class="edit-row">Edit</a><button type="button" class="delete-row link-btn">Delete</button></td>
            </tr>
            <tr data-started="2025-09-05" data-repo="https://github.com/AzureAltruist" data-desc="ER modelling, normalization, and query practice project.">
              <td>Library Database Schema</td>
              <td>SQL</td>
              <td>Completed</td>
              <td class="row-actions"><a href="#" class="edit-row">Edit</a><button type="button" class="delete-row link-btn">Delete</button></td>
            </tr>
            <tr data-started="2025-01-15" data-repo="https://github.com/AzureAltruist" data-desc="An earlier freshman-year project, kept for reference only.">
              <td>Old Freshman Project</td>
              <td>Python</td>
              <td>Archived</td>
              <td class="row-actions"><a href="#" class="edit-row">Edit</a><button type="button" class="delete-row link-btn">Delete</button></td>
            </tr>
          </tbody>
        </table>
      </section>

      <section aria-labelledby="new-heading">
        <h2 id="new-heading">Add / edit project</h2>
        <form class="admin-form">
          <div>
            <label for="title">Title</label>
            <input type="text" id="title" name="title" placeholder="Project title">
          </div>
          <div>
            <label for="lang">Language</label>
            <select id="lang" name="lang">
              <option value="" selected>Select Language</option>
              <option>JavaScript</option>
              <option>Python</option>
              <option>Java</option>
              <option>SQL</option>
            </select>
          </div>
          <div>
            <label for="status">Status</label>
            <select id="status" name="status">
              <option value="" selected>Select Status</option>
              <option>Completed</option>
              <option>In Progress</option>
              <option>Planned</option>
              <option>Archived</option>
            </select>
          </div>
          <div>
            <label for="started">Start date</label>
            <input type="date" id="started" name="started">
          </div>
          <div>
            <label for="repo">Repository / demo link</label>
            <input type="url" id="repo" name="repo" placeholder="https://github.com/...">
          </div>
          <div>
            <label for="desc">Short description</label>
            <textarea id="desc" name="desc" rows="4" placeholder="What is this project?"></textarea>
          </div>
          <button class="btn" type="submit">Save project</button>
          <button class="btn ghost" type="button" id="cancel-edit" hidden>Cancel edit</button>
        </form>
      </section>

    </div>
  </main>

</body>
</html>