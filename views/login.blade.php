
@extends('layout')

@section('title', 'Login | LearnBright')

@section('content')

<main class="auth-container">

    <section class="auth-intro">

        <a href="index.php" class="auth-brand">
            Learn<span>Bright</span>
        </a>

        <h1>Welcome Back!</h1>

        <p>
            Continue your learning journey with LearnBright.
            Explore courses, access learning resources and
            develop new skills for your future.
        </p>

        <p class="auth-highlight">
            Learn. Explore. Grow.
        </p>

    </section>

    <section class="auth-card">

        <h2>Login to Your Account</h2>

        <p class="auth-subtitle">
            Enter your details below to continue learning.
        </p>

        @if ($error)
            <p class="auth-error">
                {{ $error }}
            </p>
        @endif

        <form method="POST" action="login.php" class="auth-form">

            <label for="username">Username</label>

            <input
                type="text"
                id="username"
                name="username"
                placeholder="Enter your username"
                required
            >

            <label for="password">Password</label>

            <input
                type="password"
                id="password"
                name="password"
                placeholder="Enter your password"
                required
            >

            <button type="submit">Login</button>

        </form>

        <p class="auth-switch">
            Don't have an account?
            <a href="register.php">Create an account</a>
        </p>

    </section>

</main>

@endsection
