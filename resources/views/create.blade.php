@extends("layouts.main")

@section("title", "New Post")

@section("content")
    <div class="container">
        <h1>Create New Post</h1>
        <form action="{{ route('posts.store',[],false) }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="title" class="form-label">Title</label>
                <input type="text" class="form-control" id="title" name="title" required>
            </div>
            <div class="mb-3">
                <label for="content" class="form-label">Content</label>
                <textarea class="form-control" id="content" name="content" rows="5" required></textarea>
            </div>
            <button type="submit" class="btn btn-primary">Create Post</button>
        </form>
    </div>
@endsection
@section("scripts")
    <script>
        // You can add any JavaScript here if needed
    </script>
@endsection
@section("styles")
    <style>
        /* You can add any custom styles here */
        .container {
            max-width: 600px;
            margin: auto; 
            padding: 20px;
            background-color: #f8f9fa;
            border-radius: 5px;
        }
        .form-label {
            font-weight: bold;
        }
        .btn {
            margin-top: 10px;
        }
    </style>
@endsection