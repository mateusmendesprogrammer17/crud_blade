@extends("layouts.main")

@section("title", "Home Page")
@section("description", "This is the home page of the CRUD application.")
@yield("content")
@section("content")
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <h1>Welcome to the CRUD Application</h1>
                <p>This is a simple CRUD application built with Laravel and Blade.</p>
                <p>Use the navigation menu to explore the application.</p>
            </div>
        </div>
    </div>
@endsection