<x-app-layout>

    <div class="p-6">
        <h1 class="text-2xl mb-4 text-white">Notifikasi</h1>

        <div class="bg-gray-800 rounded-lg p-4">

            @forelse($notifications as $notification)

                <div class="border-b border-gray-600 py-3 flex justify-between items-center">

                    <div>
                        {{ $notification->data['message'] }}

                        @if($notification->read_at == null)
                            <span class="text-red-400">(Belum dibaca)</span>
                        @else
                            <span class="text-green-400">(Sudah dibaca)</span>
                        @endif
                    </div>

                    @if($notification->read_at == null)
                        <a href="{{ route('notification.read', $notification->id) }}"
                           class="text-blue-400">
                            Tandai Dibaca
                        </a>
                    @endif

                </div>

            @empty

                <p>Tidak ada notifikasi</p>

            @endforelse

        </div>
    </div>

</x-app-layout>