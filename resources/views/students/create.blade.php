@extends('layouts.app')

@section('content')

<h1 class="text-3xl font-bold text-gray-900 mb-8">Crear estudiante</h1>

<div class="bg-white shadow-lg rounded-xl p-8 border border-gray-200">

    <form method="POST" action="{{ route('students.store') }}" class="space-y-6">
        @csrf

        <!-- Nombre -->
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1">Nombre</label>
            <input type="text" name="name"
                class="w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-2 
                focus:ring-indigo-500 focus:outline-none" placeholder="Ej. Lizbeth Jiménez">
        </div>

        <!-- Email -->
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1">Email</label>
            <input type="email" name="email"
                class="w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-2 
                focus:ring-indigo-500 focus:outline-none" placeholder="tuemail@gmail.com">
        </div>

        <!-- Teléfono -->
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1">Teléfono</label>
            <input type="text" name="phone"
                class="w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-2 
                focus:ring-indigo-500 focus:outline-none" placeholder="Ej. 555 123 4567">
        </div>

        <!-- Lenguaje -->
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1">Lenguaje</label>
            <input type="text" name="language"
                class="w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-2 
                focus:ring-indigo-500 focus:outline-none" placeholder="Ej. PHP, JavaScript, Python...">
        </div>

        <!-- Botones -->
        <div class="flex justify-end gap-4">

            <a href="{{ route('students.index') }}"
                class="px-5 py-2.5 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-100 transition">
                Cancelar
            </a>

            <button
                class="px-6 py-2.5 bg-indigo-600 text-white font-semibold rounded-lg shadow-md hover:bg-indigo-700 transition">
                Guardar
            </button>
        </div>

    </form>

</div>

@endsection
