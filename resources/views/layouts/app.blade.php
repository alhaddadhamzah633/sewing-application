@include('partials.header')
@include('partials.topbar')

<div class="d-flex">
    @include('partials.sidebar')
    <main class="flex-grow-1 p-3" style="min-height: calc(100vh - 64px); margin-top: 64px;">
        @yield('content')
    </main>
</div>

@include('partials.footer')