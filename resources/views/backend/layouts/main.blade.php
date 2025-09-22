@include('backend.components.header') 
    @include('backend.components.alert')

    @include('backend.components.sidebar') 
    @include('backend.components.navbar')

        @yield('content')

    @include('backend.components.footer') 
@include('backend.components.endbody') 



