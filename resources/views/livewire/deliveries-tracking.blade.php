<div class="flex h-[calc(100vh-64px)] -m-6" wire:poll.15s="refreshLocations">
    @section('title', 'Suivi des Livraisons')

    <!-- Left Sidebar: Drivers List -->
    <div class="w-96 bg-white border-r border-border flex flex-col h-full flex-shrink-0 z-10 shadow-lg">
        <div class="p-4 border-b border-border">
            <h3 class="text-lg font-bold text-text-primary mb-3">Livreurs Actifs</h3>
            <div class="relative">
                <input wire:model.live="searchDriver" type="text" placeholder="Rechercher un chauffeur..." class="w-full pl-9 pr-3 py-2 border border-border rounded-md text-sm focus:ring-accent focus:border-accent bg-background">
                <svg class="w-4 h-4 text-gray-400 absolute left-3 top-2.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            </div>
        </div>

        <div class="flex-1 overflow-y-auto p-3 space-y-3">
            @forelse($drivers as $driver)
                <div wire:click="selectDriver({{ $driver['id'] }})" class="cursor-pointer border rounded-lg p-3 transition-colors hover:shadow-md 
                    {{ $selectedDriverId == $driver['id'] ? 'border-accent bg-accent/5' : 'border-border bg-white' }}
                    {{ !$driver['is_on_route'] ? 'border-danger bg-danger/5 shadow-sm' : '' }}">
                    
                    <div class="flex justify-between items-start mb-2">
                        <div class="flex items-center">
                            <img class="h-8 w-8 rounded-full" src="https://ui-avatars.com/api/?name={{ urlencode($driver['name']) }}&background=random" alt="">
                            <div class="ml-2">
                                <h4 class="text-sm font-semibold text-text-primary">{{ $driver['name'] }}</h4>
                                <p class="text-xs text-text-secondary">{{ $driver['last_seen'] }}</p>
                            </div>
                        </div>
                        <span class="px-2 py-0.5 inline-flex text-xs leading-4 font-semibold rounded-full 
                            {{ $driver['status'] == 'En route' ? 'bg-success/10 text-success' : 
                              ($driver['status'] == 'Déviation' ? 'bg-danger/10 text-danger' : 'bg-warning/10 text-warning') }}">
                            {{ $driver['status'] }}
                        </span>
                    </div>

                    @if(!$driver['is_on_route'])
                        <div class="flex items-center mt-2 text-xs text-danger font-medium bg-danger/10 p-1.5 rounded">
                            <svg class="w-4 h-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                            Alerte: Déviation de l'itinéraire prévu
                        </div>
                    @endif

                    <div class="mt-3">
                        <p class="text-xs text-text-secondary mb-1">Étape Actuelle: <span class="font-medium text-text-primary">{{ $driver['current_stop'] }}</span></p>
                        <div class="w-full bg-gray-200 rounded-full h-1.5">
                            <div class="bg-accent h-1.5 rounded-full" style="width: {{ $driver['progress'] }}%"></div>
                        </div>
                    </div>

                    @if(count($driver['stops']) > 0)
                        <div class="mt-3 pt-3 border-t border-border">
                            <h5 class="text-xs font-semibold text-text-primary mb-2">Progression:</h5>
                            <ul class="space-y-2">
                                @foreach($driver['stops'] as $stop)
                                    <li class="flex items-center text-xs">
                                        @if($stop['status'] == 'done')
                                            <svg class="w-4 h-4 text-success mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                            <span class="text-text-secondary line-through">{{ $stop['name'] }}</span>
                                        @elseif($stop['status'] == 'current')
                                            <span class="w-2 h-2 rounded-full bg-accent mr-3 ml-1 ring-2 ring-accent/30"></span>
                                            <span class="font-medium text-accent">{{ $stop['name'] }}</span>
                                        @else
                                            <span class="w-2 h-2 rounded-full bg-gray-300 mr-3 ml-1"></span>
                                            <span class="text-text-secondary">{{ $stop['name'] }}</span>
                                        @endif
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                </div>
            @empty
                <p class="text-sm text-text-secondary text-center mt-4">Aucun livreur trouvé.</p>
            @endforelse
        </div>
    </div>

    <!-- Right Area: Google Map -->
    <div class="flex-1 relative bg-gray-100">
        <!-- The Map Container -->
        <div id="deliveriesMap" class="absolute inset-0" wire:ignore></div>

        <!-- Floating Legend -->
        <div class="absolute bottom-6 right-6 bg-white p-4 rounded-lg shadow-lg border border-border z-10 w-64 pointer-events-none">
            <h4 class="text-sm font-bold text-text-primary mb-3">Légende</h4>
            <div class="space-y-2 text-xs">
                <div class="flex items-center"><span class="w-3 h-3 rounded-full bg-success mr-2 inline-block"></span> Livreur en route</div>
                <div class="flex items-center"><span class="w-3 h-3 rounded-full bg-danger mr-2 inline-block shadow-[0_0_8px_rgba(231,76,60,0.8)]"></span> Livreur en déviation</div>
                <div class="flex items-center"><span class="w-3 h-3 rounded-full bg-warning mr-2 inline-block"></span> Livreur en pause</div>
                <div class="flex items-center mt-2 pt-2 border-t border-border">
                    <div class="w-4 h-1 bg-blue-500 mr-2"></div> Itinéraire Prévu (IA)
                </div>
                <div class="flex items-center mt-1">
                    <div class="w-4 h-1 bg-red-500 mr-2"></div> Trajet GPS Réel
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Note: To make this functional, the real Google Maps JS API script must be included in layouts/app.blade.php
    // <script src="https://maps.googleapis.com/maps/api/js?key={{ $googleMapsKey }}&callback=initMap" async defer><\/script>
    
    let map;
    let markers = {};
    let infoWindows = {};
    
    // Fallback if google maps is not loaded
    document.addEventListener('livewire:init', () => {
        // We simulate the map initialization if API is not loaded to avoid JS errors in preview
        const mapContainer = document.getElementById('deliveriesMap');
        if (typeof google === 'undefined') {
            mapContainer.innerHTML = '<div class="flex items-center justify-center h-full flex-col bg-gray-200"><svg class="w-16 h-16 text-gray-400 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/></svg><p class="text-gray-500 font-medium">Carte Google Maps (Nécessite API KEY valide)</p></div>';
            return;
        }

        // Initialize Map centered on Algeria
        map = new google.maps.Map(mapContainer, {
            center: { lat: 36.752887, lng: 3.042048 },
            zoom: 10,
            styles: [
                { "featureType": "poi", "stylers": [{ "visibility": "off" }] },
                { "featureType": "transit", "stylers": [{ "visibility": "off" }] }
            ]
        });

        // Listen for selection from Livewire
        Livewire.on('focus-driver-map', ({ id }) => {
            if (markers[id]) {
                map.setCenter(markers[id].getPosition());
                map.setZoom(14);
                
                // Close others, open this one
                Object.values(infoWindows).forEach(iw => iw.close());
                infoWindows[id].open(map, markers[id]);
            }
        });
        
        // Example mock function to add driver to map
        // function updateDriverMarker(driver) { ... }
    });
</script>
@endpush
