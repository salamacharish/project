<!DOCTYPE html>
<html lang="en">
    <title>@yield('title', 'Student Portal')</title>

    @include('partials.header')
    @include('partials.navbar')
    @include('partials.sidebar')

    <div id="layoutSidenav_content">
        <main>
            @if ($errors->any())
                <div class="container-fluid px-4 pt-3">
                    <div class="alert alert-danger" role="alert">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif

            @if (session('success'))
                <div class="container-fluid px-4 pt-3">
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                </div>
            @endif

            @yield('content')
        </main>

        @include('partials.footer')
    </div>
</div>

@include('partials.scripts')
</body>
</html>
