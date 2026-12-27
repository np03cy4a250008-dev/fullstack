
@extends('layout')

@section('title', 'Learnova - Home')

@section('content')

<div class="content-layout">

    <div class="main-content">
        <div class="top-content">

        <!-- Learning Resources -->
        <section id="resources">
            <h1>Available Course</h1>

            <form method="get" action="index.php">

                <input
                    type="search"
                    name="q"
                    placeholder="Search courses..."
                    value="{{ $search }}"
                >

                <select name="filter">
                    <option value="">All Levels</option>

                    <option value="1" {{ $filter === '1' ? 'selected' : '' }}>
                        Beginner
                    </option>

                    <option value="2" {{ $filter === '2' ? 'selected' : '' }}>
                        Intermediate
                    </option>

                    <option value="3" {{ $filter === '3' ? 'selected' : '' }}>
                        Difficult
                    </option>
                </select>

                <button type="submit">Search</button>
                <a href="index.php">Reset</a>

            </form>

            <div class="courses-container">

                @forelse ($resources as $resource)

                    @include('partials.resource-card', [
                        'resource' => $resource,
                        'showActions' => true
                    ])

                @empty

                    <p>No resources found.</p>

                @endforelse

            </div>

            <!-- Pagination -->
            @for ($i = 1; $i <= $totalPages; $i++)

                @php
                    $linkParams = ['page' => $i];

                    if ($search !== '') {
                        $linkParams['q'] = $search;
                    }

                    if ($filter !== '') {
                        $linkParams['filter'] = $filter;
                    }

                    $url = 'index.php?' . http_build_query($linkParams);
                @endphp

                <a href="{{ $url }}">{{ $i }}</a>

            @endfor

        </section>


        <!-- Welcome Section -->
        <section class="welcome">

            <h2>Learn. Explore. Grow.!</h2>

            <p>
                Learn. Explore. Grow!

                Welcome to LEARNOVA, your gateway to knowledge, creativity,
                and endless learning opportunities! Our platform is designed
                to make education easier, more engaging, and accessible to everyone.
                We believe that learning should be an enjoyable experience where
                students can explore their interests, develop new skills, and
                expand their knowledge.

                At LEARNOVA, you can explore a variety of courses, access useful
                educational resources, discover helpful study materials, and
                watch informative videos covering different subjects. From
                programming and web development to cybersecurity and graphic
                design, our platform provides opportunities to learn about
                different fields and discover new interests.

                Whether you are a student looking to improve your academic
                knowledge, a beginner interested in learning something new,
                or someone eager to develop practical skills, LEARNOVA provides
                a supportive space to learn at your own pace.
            </p>

        </section>
        </div>


        <!-- Features Section -->
        <section id="Features">

            <div class="media">

                <h2>Visual Information</h2>

                <video controls width="600px" height="300px">
                    <source src="video.mp4" type="video/mp4">
                </video>

                <h2>Audio Information</h2>

                <audio controls>
                    <source src="audio.mp3" type="audio/mpeg">
                </audio>

            </div>


            <div class="audio">

                <section id="list">

                    <h2>Course at a glance</h2>

                    <ul class="list-container">

                        @foreach ($courseSummaries as $course)

                            <li class="summaries">
                                {{ $course }}
                            </li>

                        @endforeach

                        <li class="totallength">
                            <p>Total Duration: {{ $totalWeeks }} weeks</p>
                        </li>

                    </ul>

                </section>

            </div>

        </section>


        <!-- Beginner Courses -->
        <section id="beginner-course">

            <h2>Beginner Courses</h2>

            <div class="courses-container">

                @forelse ($beginnerCourses as $resource)

                    @include('partials.resource-card', [
                        'resource' => $resource,
                        'showActions' => false
                    ])

                @empty

                    <p>No beginner courses available.</p>

                @endforelse

            </div>

        </section>

    </div>

</div>

@endsection
