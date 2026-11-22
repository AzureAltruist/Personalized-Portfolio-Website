<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>{{ $project->title }} — Project Details</title>
  <link rel="stylesheet" href="{{ asset('css/style.css') }}">
  <script src="{{ asset('js/clock.js') }}" defer></script>
</head>
<body>

  <nav class="rail" aria-label="Primary">
    <div>
      <p class="name">Elmin P.</p>
      <p class="role">Software Engineering Student, SDU</p>
      <p class="clock"><span id="local-time"></span></p>
    </div>
    <nav>
      @auth 
      <a href="{{ url('/projects/admin') }}">Admin</a>
      <span>{{ Auth::user()->name}}</span>

      <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit">Logout</button>
      </form>
      @endauth

      @guest
      <a href="{{ route('register') }}">Register</a>
      <a href="{{ route('login') }}">Login</a>
      @endguest
      <br>
      <br>
      <br>
      <br>

      <a href="{{ url('/') }}">Home</a>
      <a href="{{ url('/projects') }}">Projects</a>
      

    </nav>
    <div class="socials">
      <a href="https://github.com/AzureAltruist" target="_blank" rel="noopener">GitHub</a>
      <a href="https://www.linkedin.com/in/elmin-pitarevic" target="_blank" rel="noopener">LinkedIn</a>
      <a href="mailto:examplemail@exam.com">Email</a>
    </div>
  </nav>

  <main>
    <div class="content">
      <p><a href="{{ url('/projects') }}" style="text-decoration: none;">&larr; Back to all projects</a></p>

      <h1>{{ $project->title }}</h1>

      <div class="stat-strip">
        <div class="stat">
          <span class="value">{{ $project->lang }}</span>
          <span class="label">Language</span>
        </div>
        <div class="stat">
          <span class="value">{{ $project->status }}</span>
          <span class="label">Status</span>
        </div>
        <div class="stat">
          <span class="value">{{ $project->started }}</span>
          <span class="label">Started Date</span>
        </div>
      </div>

      <section>
        <h2>About this Project</h2>
        <p class="lede" style="white-space: pre-line;">{{ $project->desc }}</p>
      </section>

      @if($project->repo)
        <section>
          <h2>Source Code / Repository</h2>
          <p>
            <a class="btn" href="{{ $project->repo }}" target="_blank" rel="noopener">
              View on GitHub &rarr;
            </a>
          </p>
        </section>
      @endif

      @if($project->image)
        <div style="margin: 2rem 0;">
          <img src="{{ asset('storage/' . $project->image) }}"
            alt="{{ $project->title }} screenshot"
            style="max-width: 100%; height: auto; border: 1px solid var(--line); border-radius: 4px;">
        </div>
      @endif
    </div>
  </main>

</body>
</html>