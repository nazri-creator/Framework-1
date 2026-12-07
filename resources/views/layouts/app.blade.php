<!DOCTYPE html>
<html lang="en">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>AdminLTE | Dashboard v3</title>
    @include('layouts.meta')
    @include('layouts.styles')
</head>

<body>
    <div class="app-wrapper">
        @include('layouts.navbar')
        @include('layouts.sidebar')
        @include('layouts.content')
        @include('layouts.footer')
    </div>
    @include('layouts.scripts')
</body>

</html>
