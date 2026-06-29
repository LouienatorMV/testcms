<a href="/">Back</a><br><br>

@auth
    Hello {{ auth()->user()->name }}!
    
<br><br><br><br>

    <form action="/logout" method="POST">
        @csrf
        <button>Logout</button>
    </form>

@else
    <h2>Register Here</h2>

    <form action="{{ route('register') }}" method="POST">
        @csrf

        <input type="text" placeholder="Enter Name" name="name" required>

        <input type="email" placeholder="Enter Email" name="email" required>

        <input type="password" placeholder="Enter Password" name="password" required>

        <input type="submit" value="Register">
    </form>

    <br><br><br><br>

    <h2>Login Here</h2>

    @if(session('error'))
        <p style="color:red;">
            {{ session('error') }}
        </p>
    @endif

    <form action="/login" method="POST">
        @csrf

        <input type="text" placeholder="Use your name as username" name="loginname" required>

        <input type="password" placeholder="Your password" name="loginpassword" required>

        <button>Login</button>
    </form>

@endauth