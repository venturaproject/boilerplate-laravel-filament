<div class="space-y-2 text-sm text-gray-700">
    <p><strong>Nombre:</strong> {{ $user->name }}</p>
    <p><strong>Usuario:</strong> {{ $user->username }}</p>
    <p><strong>Email:</strong> <a href="mailto:{{ $user->email }}" class="text-primary-600 underline">{{ $user->email }}</a></p>
    <p><strong>Ciudad:</strong> {{ $user->city ?? 'N/A' }}</p>
    <p><strong>Código postal:</strong> {{ $user->zipcode ?? 'N/A' }}</p>
</div>