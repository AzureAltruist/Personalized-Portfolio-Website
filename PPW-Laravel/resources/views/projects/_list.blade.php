@forelse ($projects as $project)
    <a class="card" href="{{ url('/projects/' . $project->id) }}"    
        data-status=""{{  Str::slug($project->status) }}
        data-lang="{{ strtolower($project->lang) }}">
        <p class="meta">
            {{ $project->status }} &bull;
            <span>{{  $project->lang }}</span>
        </p>
        <h3>{{  $project->title }}</h3>
        <p>{{  Str::limit($project->desc. 90) }}</p>
    </a>
@empty
    <p class="lede">No projects foudn in the database.</p>
@endforelse