@extends('layouts.main')

@section('page-content')
    <div>

        <h2>Latest Posts</h2>

        <ul class="list-group">
            @foreach ($posts as $post)
                <li class="list-group-item d-flex justify-content-between">
                    <span>{{ $post->title }}</span>
                    <a href="/posts/{{ $post->id }}">
                        <span class="fa fa-eye"></span>
                    </a>
                </li>
            @endforeach
        </ul>


    </div>
@endsection
