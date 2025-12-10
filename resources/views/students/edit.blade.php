@extends('layouts.app')

@section('content')

<h1 class="text-3xl font-bold text-gray-900 mb-8">Editar Estudiante</h1>

<div class="bg-white shadow-lg rounded-xl p-6 border border-gray-200">

    <form method="POST" action="{{ route('students.update', $student['id']) }}" class="space-y-5">
        @csrf
        @method('PUT')

        <!-- NOMBRE -->
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1">Nombre</label>
            <input type="text" name="name" value="{{ $student['name'] }}"
                class="w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
        </div>

        <!-- EMAIL -->
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1">Email</label>
            <input type="email" name="email" value="{{ $student['email'] }}"
                class="w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
        </div>

        <!-- TELÉFONO -->
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1">Teléfono</label>
            <input type="text" name="phone" value="{{ $student['phone'] }}"
                class="w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
        </div>

        <!-- LENGUAJE -->
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1">Lenguaje</label>
            <input type="text" name="language" value="{{ $student['language'] }}"
                class="w-full px-4 py-2 border border-gray-300 rounded-lg rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
        </div>

        <!-- BOTONES -->
        <div class="flex justify-between mt-6">

            <!-- CANCELAR -->
            <a href="{{ route('students.index') }}"
               class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 shadow">
               Cancelar
            </a>

            <!-- ACTUALIZAR -->
            <button
                class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 shadow">
                Actualizar
            </button>
        </div>

    </form>
</div>

@endsection
