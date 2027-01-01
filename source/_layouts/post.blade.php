@extends('_layouts.default')

@section('head_scripts')
<script src="/js/app.js" defer></script>
@endsection

@section('posts')
    <article class="post">
        <div class="postdata row no-gutters g-0">
            <h2 class="title col-md-auto">
                <a href="{{ $page->getPath() }}" rel="bookmark">{{ $page->title }}</a>
            </h2>
            <div class="col date text-end float-end">{{ $page->post_date }}</div>
        </div>
        <div class="entry">
            @yield('content')
        </div>

        <div class="post-license text-center">
            <small>
                Licensed under <a href="https://creativecommons.org/licenses/by-sa/3.0/deed.en">CC-BY-SA</a>
            </small>
        </div>
    </article>
@endsection
