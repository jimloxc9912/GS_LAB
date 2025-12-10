@extends('layouts.app')

@section('content')

<h1 class="text-4xl font-extrabold text-gray-900 mb-8 tracking-tight">
    Gestión de Estudiantes
</h1>

<div class="flex justify-end mb-4">
    <a href="{{ route('students.create') }}" 
       class="px-5 py-2.5 bg-indigo-600 text-white rounded-lg shadow-md hover:bg-indigo-700 transition font-semibold">
       + Nuevo Estudiante
    </a>
</div>

<div class="mt-8 bg-white rounded-xl shadow-lg overflow-hidden border border-gray-200">
    <table class="w-full">
        <thead>
            <tr class="bg-gray-800 text-white text-sm">
                <th class="px-5 py-4 text-left">ID</th>
                <th class="px-5 py-4 text-left">Nombre</th>
                <th class="px-5 py-4 text-left">Email</th>
                <th class="px-5 py-2 text-left">Lenguaje</th>
                <th class="px-5 py-4 text-left">Acciones</th>
            </tr>
        </thead>

        <tbody class="text-gray-700 text-sm">
        @foreach($students as $s)
        <tr class="border-b hover:bg-gray-50 transition">
            <td class="px-5 py-2">{{ $s['id'] }}</td>
            <td class="px-5 py-2 font-medium">{{ $s['name'] }}</td>
            <td class="px-5 py-2">{{ $s['email'] }}</td>
            <td class="px-5 py-2">{{ $s['language'] }}</td>
            <td class="px-5 py-2 flex gap-3 items-center">

                {{-- EDITAR COMPLETO --}}
                <a href="{{ route('students.edit', $s['id']) }}"
                   class="inline-flex items-center gap-1 text-blue-600 font-medium hover:text-blue-800" title="Editar estudiante">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none"
                        viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M16.862 3.487a2.25 2.25 0 113.182 3.182L7.868 18.845a4.5 4.5 0 01-1.732 1.073l-3.03.909.91-3.03a4.5 4.5 0 011.072-1.732L16.862 3.487z" />
                    </svg>
                </a>

                {{-- EDITAR SOLO EMAIL --}}
                <form action="{{ route('students.updatePart', $s['id']) }}" method="POST" class="edit-email-form">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="email" value="{{ $s['email'] }}">
                    <button type="button" class="edit-email-btn text-yellow-600 hover:text-yellow-800" title="Editar correo">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" 
                             stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                            <path stroke-linecap="round" stroke-linejoin="round" 
                                d="M16.862 3.487a2.25 2.25 0 113.182 3.182L7.868 
                                18.845a4.5 4.5 0 01-1.732 1.073l-3.03.909.91-3.03a4.5 
                                4.5 0 011.072-1.732L16.862 3.487z" />
                        </svg>
                    </button>
                </form>

                {{-- ELIMINAR --}}
                <form action="{{ route('students.destroy', $s['id']) }}" 
                      method="POST" class="inline delete-form">
                    @csrf
                    @method('DELETE')
                    <button type="button" class="delete-btn inline-flex items-center gap-1 text-red-600 hover:text-red-800" title="Eliminar estudiante">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                            <path stroke-linecap="round" stroke-linejoin="round" 
                            d="M6 7.5h12m-9 0v11.25m6-11.25v11.25M4.5 7.5l1.125 
                               12.621A2.25 2.25 0 0 0 7.866 22.5h8.268a2.25 2.25 0 0 0 2.241-2.379L19.5 7.5m-10.125-3h5.25m-5.25 
                               0A2.25 2.25 0 0 1 10.5 2.25h3a2.25 2.25 0 0 1 2.25 2.25m-7.5 0h7.5" />
                        </svg>
                    </button>
                </form>

            </td>
        </tr>
        @endforeach
        </tbody>
    </table>
</div>

<script>
document.addEventListener('click', async function (e) {

    // ===========================
    // ELIMINAR
    // ===========================
    if (e.target.closest('.delete-btn')) {
        let form = e.target.closest('form');

        Swal.fire({
            title: '¿Eliminar estudiante?',
            text: "Esta acción no se puede deshacer",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Sí, eliminar',
            cancelButtonText: 'Cancelar'
        }).then((result) => {
            if (result.isConfirmed) {
                form.submit();
            }
        });
    }

    // ===========================
    // EDITAR SOLO EMAIL
    // ===========================
    if (e.target.closest('.edit-email-btn')) {
        let btn = e.target.closest('.edit-email-btn');
        let form = btn.closest('form');
        let input = form.querySelector('input[name="email"]');
        let currentEmail = input.value;

        const { value: newEmail } = await Swal.fire({
            title: 'Editar correo',
            input: 'email',
            inputLabel: 'Nuevo correo:',
            inputValue: currentEmail,
            showCancelButton: true,
            confirmButtonText: 'Actualizar',
            cancelButtonText: 'Cancelar',
            inputValidator: (value) => {
                if (!value) return 'El correo no puede estar vacío';
                if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value)) return 'Correo inválido';
            }
        });

        if (newEmail) {
            input.value = newEmail;
            form.submit();
        }
    }

});
</script>

@endsection
