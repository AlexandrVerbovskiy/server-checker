@include("layouts.header")
@if (Auth::check())
    @include("components.link-list")
@else
    @include("components.login")
@endif
@include("layouts.footer")
