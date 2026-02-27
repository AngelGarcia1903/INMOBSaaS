<x-app-layout>
    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <h2 class="text-3xl font-bold text-blue-900 mb-2">Portal del Asesor Inmobiliario</h2>
            <p class="text-gray-600 mb-8">Gestiona tus citas, horarios y notas personales</p>

            <div x-data="{ tab: 'citas' }">
                <div class="flex space-x-4 mb-6 bg-gray-200 p-1 rounded-xl w-fit">
                    <button @click="tab = 'citas'" :class="tab === 'citas' ? 'bg-white shadow text-blue-600' : 'text-gray-500'" class="px-6 py-2 rounded-lg font-medium transition">Citas</button>
                    <button @click="tab = 'horario'" :class="tab === 'horario' ? 'bg-white shadow text-blue-600' : 'text-gray-500'" class="px-6 py-2 rounded-lg font-medium transition">Horario</button>
                    <button @click="tab = 'notas'" :class="tab === 'notas' ? 'bg-white shadow text-blue-600' : 'text-gray-500'" class="px-6 py-2 rounded-lg font-medium transition">Notas</button>
                </div>

                <div x-show="tab === 'citas'" class="space-y-4">
                    <h3 class="text-xl font-semibold flex items-center"><i class="far fa-calendar-alt mr-2 text-blue-500"></i> Citas de Esta Semana</h3>
                    @forelse($appointments as $appo)
                        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex justify-between items-center">
                            <div>
                                <div class="flex items-center mb-2">
                                    <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center text-blue-600 font-bold mr-3">
                                        {{ substr($appo->client_name, 0, 1) }}
                                    </div>
                                    <div>
                                        <h4 class="font-bold text-gray-800">{{ $appo->client_name }}</h4>
                                        <span class="text-xs px-2 py-1 bg-green-100 text-green-700 rounded-full uppercase">{{ $appo->status }}</span>
                                    </div>
                                </div>
                                <p class="text-sm text-gray-500"><i class="fas fa-phone mr-1"></i> +51 987 654 321</p>
                                <p class="text-sm font-semibold text-blue-900 mt-1">{{ $appo->property->title }}</p>
                            </div>
                            <div class="text-right">
                                <p class="font-bold text-gray-800">{{ $appo->appointment_date->format('Y-m-d') }}</p>
                                <p class="text-sm text-gray-500">{{ $appo->appointment_date->format('H:i') }}</p>
                                <button class="mt-4 bg-blue-600 text-white px-4 py-2 rounded-lg text-sm font-bold hover:bg-blue-700 transition">Marcar Completada</button>
                            </div>
                        </div>
                    @empty
                        <p class="text-gray-500 italic">No tienes citas asignadas aún.</p>
                    @endforelse
                </div>

                <div x-show="tab === 'horario'" class="bg-white p-8 rounded-2xl shadow-sm">
                    <h3 class="text-xl font-bold mb-4 flex items-center text-blue-900"><i class="far fa-clock mr-2"></i> Mi Horario de Atención</h3>
                    <div class="space-y-3">
                        @php $dias = ['Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes']; @endphp
                        @foreach($dias as $dia)
                        <div class="flex justify-between p-4 border rounded-xl items-center hover:bg-gray-50 transition">
                            <span class="font-bold">{{ $dia }}</span>
                            <span class="text-gray-600">09:00 - 18:00</span>
                            <span class="text-green-600 bg-green-50 px-3 py-1 rounded-full text-xs font-bold uppercase border border-green-200">Disponible</span>
                        </div>
                        @endforeach
                    </div>
                </div>

                <div x-show="tab === 'notas'">
                    <div class="bg-gray-100 p-6 rounded-2xl mb-6">
                        <h4 class="font-bold mb-4">Nueva Nota</h4>
                        <input type="text" placeholder="Título de la nota" class="w-full mb-3 rounded-lg border-gray-300">
                        <textarea class="w-full rounded-lg border-gray-300" placeholder="Contenido de la nota..."></textarea>
                        <button class="mt-3 bg-blue-600 text-white px-6 py-2 rounded-lg font-bold">Guardar Nota</button>
                    </div>
                    @foreach($notes as $note)
                    <div class="bg-white p-4 rounded-xl shadow-sm mb-4 border-l-4 border-blue-500">
                        <div class="flex justify-between items-start">
                            <h5 class="font-bold text-gray-800">{{ $note->title }}</h5>
                            <span class="text-xs text-gray-400">{{ $note->created_at->format('Y-m-d') }}</span>
                        </div>
                        <p class="text-sm text-gray-600 mt-2">{{ $note->content }}</p>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
