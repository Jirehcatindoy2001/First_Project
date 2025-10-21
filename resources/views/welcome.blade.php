<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Website</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <!-- Navigation -->
    <header>
        <nav>
            <ul>
                <li><a href="{{ url('/') }}">Home</a></li>
                <li><a href="{{ url('/about') }}">About</a></li>
                <li><a href="{{ url('/contact') }}">Contact</a></li>

                @if(session('user_id'))
                    <!-- If logged in -->
                    <li><a href="{{ url('/dashboard') }}">Dashboard</a></li>
                    <li><a href="{{ url('/logout') }}">Logout</a></li>
                @else
                    <!-- If not logged in -->
                    <li><a href="{{ url('/login') }}">Login</a></li>
                    <li><a href="{{ url('/register') }}">Register</a></li>
                @endif
            </ul>
        </nav>
    </header>

    <!-- Main Content -->
    <main>
        <section id="home">
            <h1>Welcome to My Website</h1>
            <p>This is your Laravel-powered homepage.</p>
        </section>

        <section id="about">
            <h2>About</h2>
            <p>This is the About section. Replace this text with your real content.</p>
        </section>

        <section id="contact">
            <h2>Contact</h2>
            <p>Email us at: contact@mywebsite.com</p>
        </section>
    </main>

    <!-- Footer -->
    <footer>
        <p>&copy; {{ date('Y') }} My Website. All rights reserved.</p>
    </footer>
</body>
</html>

@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <h1>Welcome to your Dashboard!</h1>
    <p>You are logged in.</p>
@endsection

