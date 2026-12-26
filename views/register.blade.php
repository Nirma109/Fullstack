
@extends('layout')

@section('title', 'Register | LearnBright')

@section('content')

<main class="auth-container">

    <section class="auth-intro">

        <a href="index.php" class="auth-brand">
            Learn<span>Bright</span>
        </a>

        <h1>Start Your Learning Journey!</h1>

        <p>
            Create your LearnBright account and discover
            new opportunities to learn, explore and grow.
            Access useful courses and learning resources
            all in one place.
        </p>

        <p class="auth-highlight">
            Learn. Explore. Grow.
        </p>

    </section>

    <section class="auth-card">

        <h2>Create Your Account</h2>

        <p class="auth-subtitle">
            Join LearnBright and begin your learning journey today.
        </p>

        @if ($error)
            <p class="auth-error">
                {{ $error }}
            </p>
        @endif

        <form method="POST" action="register.php" class="auth-form">

            <label for="username">Username</label>

            <input
                type="text"
                id="username"
                name="username"
                placeholder="Choose a username"
                required
            >

            <label for="password">Password</label>

            <input
                type="password"
                id="password"
                name="password"
                placeholder="Create a password (minimum 8 characters)"
                required
            >

            <button type="submit">Create Account</button>

        </form>

        <p class="auth-switch">
            Already have an account?
            <a href="login.php">Login here</a>
        </p>

    </section>

</main>

@endsection
