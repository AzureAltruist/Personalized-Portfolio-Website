<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin — Elmin's Portfolio</title>
  <link rel="stylesheet" href="{{ asset('css/style.css') }}">
  <script src="{{ asset('js./clock.js') }}" defer></script>
  {{-- <script src="{{ asset('js/crud.js') }}" defer></script> --}}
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

      {{-- Authentication Section --}}
      <div class="auth-section", style="margin-top: 1rem; border-top: 1px solid var(--line); padding-top: 1rem;"></div>
      @auth
        {{-- Displaying user's name --}}
        <p style="front-size: 0.85rem; color: var(--ink-soft); margin 0 0 0.5rem;">
        Logged in as: <strong style="color: var(--accent);"></strong>{{ Auth::user()->name }}</strong>
        </p>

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
            @forelse ($projects as $project)
              <tr data-started="{{ $project->started }}" 
                  data-repo="{{ $project->repo }}" 
                  data-desc="{{ $project->desc }}">
                <td>{{ $project->title }}</td>
                <td>{{ $project->lang }}</td>
                <td>{{ $project->status }}</td>
                <td class="row-actions">
                  <a href="{{ url('/projects/' . $project->id) }}" class="edit-row">View</a>
                  
                  <a href="#" class="edit-row edit-btn" 
                    data-id="{{ $project->id }}"
                    data-title="{{ $project->title }}"
                    data-lang="{{ $project->lang }}"
                    data-status="{{ $project->status }}"
                    data-started="{{ $project->started }}"
                    data-repo="{{ $project->repo }}"
                    data-desc="{{ $project->desc }}">Edit</a>                  
                  
                  <!-- Delete Form -->
                  <form action="{{ url('/projects/' . $project->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this project?');" style="display: inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="delete-row">Delete</button>
                  </form>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="4">No projects recorded yet.</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </section>

      <section aria-labelledby="new-heading">
        <h2 id="new-heading">Add / edit project</h2>
        <!-- Just for Success Feedback Message (Debugging) -->
        
        @if (session('success'))
          <div class="form-feedback succes">
            {{ session('success') }}
          </div>
        @endif

        <form class="admin-form" action="{{ url('/projects') }}" method="POST" enctype="multipart/form-data">
          @csrf

          <div>
            <label for="title">Title</label>
            <input type="text" id="title" name="title" value="{{ old('title') }}" placeholder="Project title" required>
            @error('title') <span class="field-error">{{ $message }}</span> @enderror
          </div>

          <div>
            <label for="lang">Language</label>
            <select id="lang" name="lang" required>
              <option value="" disabled {{ old('lang') ? '' : 'selected' }}>Select Language</option>
              <option value="JavaScript" {{ old('lang') == 'JavaScript' ? 'selected' : '' }}>JavaScript</option>
              <option value="Python" {{ old('lang') == 'Python' ? 'selected' : '' }}>Python</option>
              <option value="Java" {{ old('lang') == 'Java' ? 'selected' : '' }}>Java</option>
              <option value="SQL" {{ old('lang') == 'SQL' ? 'selected' : '' }}>SQL</option>
            </select>
            @error('lang') <span class="field-error">{{ $message }}</span> @enderror
          </div>

          <div>
            <label for="status">Status</label>
            <select id="status" name="status" required>
              <option value="" disabled {{ old('status') ? '' : 'selected' }}>Select Status</option>
              <option value="Completed" {{ old('status') == 'Completed' ? 'selected' : '' }}>Completed</option>
              <option value="In progress" {{ old('status') == 'In progress' ? 'selected' : '' }}>In progress</option>
              <option value="Planned" {{ old('status') == 'Planned' ? 'selected' : '' }}>Planned</option>
              <option value="Archived" {{ old('status') == 'Archived' ? 'selected' : '' }}>Archived</option>
            </select>
            @error('status') <span class="field-error">{{ $message }}</span> @enderror
          </div>

          <div>
            <label for="started">Start date</label>
            <input type="date" id="started" name="started" value="{{ old('started') }}" required>
            @error('started') <span class="field-error">{{ $message }}</span> @enderror
          </div>

          <div>
            <label for="repo">Repository / demo link</label>
            <input type="url" id="repo" name="repo" value="{{ old('repo') }}" placeholder="https://github.com/...">
            @error('repo') <span class="field-error">{{ $message }}</span> @enderror
          </div>

          <div>
            <label for="desc">Short description</label>
            <textarea id="desc" name="desc" rows="4" placeholder="What is this project?" required>{{ old('desc') }}</textarea>
            @error('desc') <span class="field-error">{{ $message }}</span> @enderror
          </div>

          <div>
            <label for="image">Project Image / Screenshot (optional)</label>
            <input type="file" id="image" name="image" accept="image/*">
            @error('image') <span class="field-error">{{ $message }}</span> @enderror
          </div>

          <button class="btn" type="submit">Save project</button>
        </form>
      </section>

    </div>
  </main>

  <script>
    document.addEventListener("DOMContentLoaded", function () {
      const form = document.querySelector(".admin-form");
      const cancelBtn = document.getElementById("cancel-edit");
      const submitBtn = form.querySelector("button[type='submit']");
      const baseAction = "{{ url('/projects') }}";
      document.querySelectorAll(".edit-btn").forEach(function (btn) {
        btn.addEventListener("click", function (e) {
          e.preventDefault();
          // 1. Populate the form inputs with data from the row
          document.getElementById("title").value = this.dataset.title;
          document.getElementById("lang").value = this.dataset.lang;
          document.getElementById("status").value = this.dataset.status;
          document.getElementById("started").value = this.dataset.started;
          document.getElementById("repo").value = this.dataset.repo || "";
          document.getElementById("desc").value = this.dataset.desc;
          // 2. Change form action to PUT /projects/{id}
          form.action = baseAction + "/" + this.dataset.id;
          // 3. Add hidden _method=PUT input if not already present
          let methodInput = form.querySelector("input[name='_method']");
          if (!methodInput) {
            methodInput = document.createElement("input");
            methodInput.type = "hidden";
            methodInput.name = "_method";
            methodInput.value = "PUT";
            form.prepend(methodInput);
          }
          submitBtn.textContent = "Update project";
          if (cancelBtn) cancelBtn.hidden = false;
          // Scroll down to the form
          form.scrollIntoView({ behavior: "smooth" });
        });
      });
      if (cancelBtn) {
        cancelBtn.addEventListener("click", function () {
          form.reset();
          form.action = baseAction;
          const methodInput = form.querySelector("input[name='_method']");
          if (methodInput) methodInput.remove();
          submitBtn.textContent = "Save project";
          this.hidden = true;
        });
      }
    });
  </script>
</body>
</html>