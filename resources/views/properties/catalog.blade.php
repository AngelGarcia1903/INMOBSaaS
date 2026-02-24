<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inmobiliaria SaaS</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 p-8">

    <div class="max-w-6xl mx-auto">
        <h1 class="text-4xl font-bold text-blue-900 mb-8 text-center">Nuestro Catálogo Inmobiliario</h1>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($properties as $property)
                <div class="bg-white rounded-lg shadow-lg overflow-hidden border border-gray-200">
                    <div class="p-6">
                        <h2 class="text-xl font-semibold text-gray-800">{{ $property->title }}</h2>
                        <p class="text-gray-600 mt-2 text-sm">{{ $property->description }}</p>

                        <div class="mt-4 flex justify-between items-center">
                            <span class="text-2xl font-bold text-green-600">${{ number_format($property->price, 2) }}</span>
                            <span class="px-3 py-1 bg-blue-100 text-blue-800 text-xs font-semibold rounded-full uppercase">
                                {{ $property->type }}
                            </span>
                        </div>

                        <div class="mt-4 border-t pt-4">
                            <p class="text-xs text-gray-500 italic">Disponibles: {{ $property->stock }} unidades</p>
                            <button class="w-full mt-3 bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded transition duration-300">
                                Ver Detalles
                            </button>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

</body>
</html>
