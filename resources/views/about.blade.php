@extends('layouts.app')

@section('title', 'About')

@section('content')
<div class="min-h-screen bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <!-- Header -->
        <div class="text-center mb-16">
            <h1 class="text-4xl font-bold text-gray-900 mb-4">About Service Management System</h1>
            <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                A comprehensive platform designed to streamline service operations and enhance productivity
            </p>
        </div>

        <!-- Mission Section -->
        <div class="bg-white rounded-lg shadow-md p-8 mb-12">
            <div class="max-w-3xl mx-auto">
                <h2 class="text-2xl font-bold text-gray-900 mb-4">Our Mission</h2>
                <p class="text-lg text-gray-600 leading-relaxed">
                    We are dedicated to providing businesses with powerful tools to manage their services efficiently. 
                    Our platform combines cutting-edge technology with user-friendly design to deliver a solution that 
                    meets the evolving needs of modern service organizations.
                </p>
            </div>
        </div>

        <!-- Features Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-12">
            <div class="bg-white rounded-lg shadow-md p-6">
                <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center mb-4">
                    <i class="fas fa-rocket text-blue-600 text-xl"></i>
                </div>
                <h3 class="text-xl font-semibold text-gray-900 mb-2">Fast & Efficient</h3>
                <p class="text-gray-600">
                    Optimized performance and intuitive interface ensure quick service management without delays.
                </p>
            </div>

            <div class="bg-white rounded-lg shadow-md p-6">
                <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center mb-4">
                    <i class="fas fa-shield-alt text-green-600 text-xl"></i>
                </div>
                <h3 class="text-xl font-semibold text-gray-900 mb-2">Secure & Reliable</h3>
                <p class="text-gray-600">
                    Enterprise-grade security features protect your data and ensure system reliability.
                </p>
            </div>

            <div class="bg-white rounded-lg shadow-md p-6">
                <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center mb-4">
                    <i class="fas fa-cogs text-purple-600 text-xl"></i>
                </div>
                <h3 class="text-xl font-semibold text-gray-900 mb-2">Customizable</h3>
                <p class="text-gray-600">
                    Flexible configuration options allow you to tailor the system to your specific needs.
                </p>
            </div>

            <div class="bg-white rounded-lg shadow-md p-6">
                <div class="w-12 h-12 bg-orange-100 rounded-lg flex items-center justify-center mb-4">
                    <i class="fas fa-headset text-orange-600 text-xl"></i>
                </div>
                <h3 class="text-xl font-semibold text-gray-900 mb-2">24/7 Support</h3>
                <p class="text-gray-600">
                    Our dedicated support team is always ready to help you make the most of our platform.
                </p>
            </div>
        </div>

        <!-- Technology Stack -->
        <div class="bg-white rounded-lg shadow-md p-8 mb-12">
            <h2 class="text-2xl font-bold text-gray-900 mb-6 text-center">Built with Modern Technology</h2>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                <div class="text-center">
                    <div class="w-16 h-16 bg-red-100 rounded-lg flex items-center justify-center mx-auto mb-2">
                        <i class="fab fa-laravel text-red-600 text-2xl"></i>
                    </div>
                    <p class="text-sm font-medium text-gray-900">Laravel</p>
                </div>
                <div class="text-center">
                    <div class="w-16 h-16 bg-blue-100 rounded-lg flex items-center justify-center mx-auto mb-2">
                        <i class="fab fa-php text-blue-600 text-2xl"></i>
                    </div>
                    <p class="text-sm font-medium text-gray-900">PHP</p>
                </div>
                <div class="text-center">
                    <div class="w-16 h-16 bg-cyan-100 rounded-lg flex items-center justify-center mx-auto mb-2">
                        <i class="fab fa-css3-alt text-cyan-600 text-2xl"></i>
                    </div>
                    <p class="text-sm font-medium text-gray-900">Tailwind CSS</p>
                </div>
                <div class="text-center">
                    <div class="w-16 h-16 bg-yellow-100 rounded-lg flex items-center justify-center mx-auto mb-2">
                        <i class="fab fa-js text-yellow-600 text-2xl"></i>
                    </div>
                    <p class="text-sm font-medium text-gray-900">JavaScript</p>
                </div>
            </div>
        </div>

        <!-- Stats -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-12">
            <div class="text-center">
                <div class="text-4xl font-bold text-blue-600 mb-2">1000+</div>
                <div class="text-lg text-gray-600">Active Users</div>
            </div>
            <div class="text-center">
                <div class="text-4xl font-bold text-green-600 mb-2">50K+</div>
                <div class="text-lg text-gray-600">Services Managed</div>
            </div>
            <div class="text-center">
                <div class="text-4xl font-bold text-purple-600 mb-2">99.9%</div>
                <div class="text-lg text-gray-600">Uptime</div>
            </div>
        </div>

        <!-- CTA -->
        <div class="text-center bg-blue-600 rounded-lg p-8 text-white">
            <h2 class="text-2xl font-bold mb-4">Ready to Transform Your Service Management?</h2>
            <p class="text-lg mb-6">Join thousands of satisfied customers who have streamlined their operations with our platform.</p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="{{ route('register') }}" class="px-8 py-3 bg-white text-blue-600 rounded-md font-semibold hover:bg-gray-100 transition-colors">
                    Get Started Today
                </a>
                <a href="{{ route('login') }}" class="px-8 py-3 bg-transparent border-2 border-white text-white rounded-md font-semibold hover:bg-white hover:text-blue-600 transition-colors">
                    Login to Account
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
