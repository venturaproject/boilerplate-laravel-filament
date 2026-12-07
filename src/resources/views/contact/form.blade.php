@extends('layouts.app')

@section('title', 'Formulario de Contacto')

@section('content')

    <div class="flex flex-col justify-center items-center mt-8">
        <!-- Título del formulario fuera del contenedor -->
        <h1 class="text-3xl font-bold text-gray-800 mb-4 text-center">Formulario de Contacto</h1>
        <p class="mt-1 text-center text-gray-500">Descripción del formulario</p>

        <div class="w-full max-w-lg p-6 bg-white shadow-lg rounded-lg">
            <!-- Formulario de Contacto -->
            <form action="{{ route('contact.form.submit') }}" method="POST">
                @csrf  <!-- Protección CSRF -->
                
                <!-- Nombre -->
                <div class="mb-4">
                    <label for="name" class="block text-sm font-medium text-gray-700 mt-4">Nombre</label> <!-- Aumenta margen superior -->
                    <input type="text" id="name" name="name" value="{{ old('name') }}" 
                        class="mt-1 block w-full px-3 py-3 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:border-black focus:ring-1 focus:ring-black" 
                        required>
                    @error('name')
                        <span class="text-red-500 text-xs">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Correo Electrónico -->
                <div class="mb-4">
                    <label for="email" class="block text-sm font-medium text-gray-700 mt-4">Correo Electrónico</label> <!-- Aumenta margen superior -->
                    <input type="email" id="email" name="email" value="{{ old('email') }}" 
                        class="mt-1 block w-full px-3 py-3 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:border-black focus:ring-1 focus:ring-black" 
                        required>
                    @error('email')
                        <span class="text-red-500 text-xs">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Mensaje -->
                <div class="mb-4">
                    <label for="message" class="block text-sm font-medium text-gray-700 mt-4">Mensaje</label> <!-- Aumenta margen superior -->
                    <textarea id="message" name="message" rows="4" 
                        class="mt-1 block w-full px-3 py-3 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:border-black focus:ring-1 focus:ring-black" 
                        required>{{ old('message') }}</textarea>
                    @error('message')
                        <span class="text-red-500 text-xs">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Botón de Enviar -->
                <div class="text-center">
                    <button type="submit" 
                        class="bg-black text-white px-4 py-2 rounded-md hover:bg-gray-800 focus:outline-none focus:ring-2 focus:ring-black">
                        Enviar
                    </button>
                </div>
            </form>
        </div>
    </div>

@endsection
