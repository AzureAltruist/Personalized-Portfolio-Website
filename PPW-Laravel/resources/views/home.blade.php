<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Elmin Pitarevic.</title>
  <link rel="stylesheet" href="{{ asset('css/style.css') }}">
  <script src="{{ asset('js./clock.js') }}" defer> </script>
</head>
<body>

  <nav class="rail" aria-label="Primary"> 
    <div>
      <p class="name">Elmin Pitarevic</p>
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
      <a href="https://www.linkedin.com/in/elmin-pitarevic" target="_blank" rel="noopener">LinkedIn</a>
      <a href="examplemail@exam.com">Email</a>
    </div>
  </nav>

  <main>
    <div class="content">

      <div class="hero">
        <p class="line">Elmin P.<span class="cursor">&nbsp;</span></p>
        <p class="line dim">Software engineering student, SDU.</p>
        <p class="line dim">'Work to become Greater'</p>
      </div>
      <p class="lede">
        Technical Faculty student at the University of Southern Denmark, currently
        splitting time between coursework, a distributed-systems team project, and
        a few things I build for fun on the side.
      </p>

      <div class="stat-strip">
        <div class="stat">
          <span class="value">SDU</span>
          <span class="label">Technical Faculty</span>
        </div>
        <div class="stat">
          <span class="value">Ambassador</span>
          <span class="label">Faculty role</span>
        </div>
        <div class="stat">
          <span class="value">Sept 2026</span>
          <span class="label">Starting as Student Mentor</span>
        </div>
      </div>

      <section aria-labelledby="skills-heading">
        <h2 id="skills-heading">Skills</h2>
        <ul class="chips">
          <li>JavaScript</li>
          <li>Java</li>
          <li>Python</li>
          <li>SQL</li>
          <li>OOP &amp; design patterns</li>
          <li>Distributed systems</li>
          <li>Git</li>
          <li>HTML &amp; CSS</li>
        </ul>
      </section>

      <section aria-labelledby="featured-heading">
        <h2 id="featured-heading">Currently building</h2>
        <div class="featured">
          <p class="meta">In progress &bull; Java &bull; Team project</p>
          <h3>Interactive Distributed Software Systems</h3>
          <p>
            Third-semester project exploring interactive, distributed application
            design within a microservice architecture through to a working collaborated by making a Music Streaming Application.
          </p>
          <a class="btn ghost" href="{{ url('/projects') }}">See all projects -></a>
        </div>
      </section>

      <section aria-labelledby="experience-heading">
        <h2 id="experience-heading">Experience</h2>
        <div class="timeline">
          <div class="role-row">
            <div>
              <h3>Student Mentor</h3>
              <p class="org">SDU Technical Faculty</p>
            </div>
            <p class="when">Started May. 2026 &bull; Current</p>
          </div>
          <div class="role-row">
            <div>
              <h3>Ambassador</h3>
              <p class="org">SDU Technical Faculty</p>
            </div>
            <p class="when">Started: Feb. 2026 &bull; Current</p>
          </div>
          <div class="role-row">
            <div>
              <h3>Software Engineering Student</h3>
              <p class="org">University of Southern Denmark</p>
            </div>
            <p class="when">In progress</p>
          </div>
        </div>
      </section>

      <section aria-labelledby="about-heading">
        <h2 id="about-heading">About</h2>
        <p class="lede">
          Outside of coursework, I like picking small self-contained problems –
          automation scripts, tooling, the occasional game hack – and seeing
          them through to something that actually runs.
        </p>
      </section>

      <footer>
        <p class="mantra">Still learning. Still shipping.</p>
        <p>Built with plain HTML &amp; CSS &bull
          <a href="https://github.com/AzureAltruist" target="_blank" rel="noopener">peek my code</a> ·
          <a href="admin.html">Admin</a>
          <a href="{{ url('/projects/admin') }}">Admin</a>
        </p>
      </footer>

    </div>
  </main>

</body>
</html>
