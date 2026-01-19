<x-layout title="Pojects">

    <h1>My Projects</h1>

    <div style="margin-top: 2rem; min-width: 70%;">

        @foreach($projects as $project)
            <div style="background: #ecf0f1; padding: 1.5rem; margin-bottom: 1rem; border-radius: 5px;">

                <h3 style="color: #2c3e50;">{{ $project['title'] }}</h3>
                <p style="margin-top: 0.5rem; color: #555;">
                    {{$project['description'] }}
                </p>

            </div>
        @endforeach

    </div>
    
</x-layout>