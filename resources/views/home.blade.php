<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    @auth
        <p>Congrats, You are logged in!</p>
        <form action="/logout" method="POST">
            @csrf
            <button>Logout</button>
        </form>

        <div style="border: 3px solid black; padding: 5px; margin: 5px">
            <h2>Create a new post</h2>
            <form action="/create-post" method="POST">
                @csrf
                <input type="text" placeholder="Title" name="title">
                <textarea placeholder="Body content..." name="body"></textarea>
                <button>Save Post</button>
            </form>
        </div>

        <div style="border: 3px solid black; padding: 5px; margin: 5px">
            <h2>All Posts</h2>
            @foreach ($posts as $post)
                <div style="background: gray; padding: 10px; margin: 10px">
                    <h3>{{$post['title']}} by {{$post->user->name}}</h3>
                    <p>{{$post['body']}}</p>
                    <p><a href="/edit-post/{{$post->id}}">Edit Post</a></p>
                    <form action="/delete-post/{{$post->id}}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button>Delete</button>
                    </form>
                </div>
            @endforeach
        </div>
    @else
        <div style="border: 3px solid black; padding: 5px; margin: 5px">
            <h2>Register</h2>
            <form action="/register" method="POST">
                @csrf
                <input type="text" placeholder="Name" name="name">
                <input type="text" placeholder="Email" name="email">
                <input type="password" placeholder="Password" name="password">
                <button>Register</button>
            </form>
        </div>

        <div style="border: 3px solid black; padding: 5px; margin: 5px">
            <h2>Login</h2>
            <form action="/login" method="POST">
                @csrf
                <input type="text" placeholder="Name" name="loginname">
                <input type="password" placeholder="Password" name="loginpassword">
                <button>Login</button>
            </form>
        </div>
    @endauth

</body>
</html>