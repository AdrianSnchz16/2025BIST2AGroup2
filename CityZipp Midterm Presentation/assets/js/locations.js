document.addEventListener('DOMContentLoaded', function() {
    const map = L.map('cityzipp-map').setView([10.6667, 122.9500], 13);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap contributors',
        maxZoom: 18
    }).addTo(map);

    const locations = [
        {
            name: "Bacolod City Hall",
            emoji: "🏛️",
            coordinates: [10.6718, 122.9550],
            type: "pickup",
            address: "Government Center, Bacolod City",
            hours: "24/7 Available",
            scooters: "15 scooters available",
            description: "Official government building in the heart of Bacolod"
        },
        {
            name: "SM City Bacolod",
            emoji: "🛍️",
            coordinates: [10.6730, 122.9510],
            type: "return",
            address: "Lacson Street, Bacolod City",
            hours: "24/7 Available",
            scooters: "25 scooters available",
            description: "Major shopping mall and entertainment hub"
        },
        {
            name: "University of St. La Salle",
            emoji: "🎓",
            coordinates: [10.6690, 122.9480],
            type: "both",
            address: "La Salle Avenue, Bacolod City",
            hours: "24/7 Available",
            scooters: "20 scooters available",
            description: "Prestigious educational institution"
        },
        {
            name: "Bacolod Airport",
            emoji: "✈️",
            coordinates: [10.7769, 122.9769],
            type: "pickup",
            address: "Silay City, Negros Occidental",
            hours: "24/7 Available",
            scooters: "30 scooters available",
            description: "International airport serving Bacolod and Negros Occidental"
        },
        {
            name: "The Ruins",
            emoji: "🏛️",
            coordinates: [10.7470, 122.9673],
            type: "pickup",
            address: "Talisay City, Negros Occidental",
            hours: "24/7 Available",
            scooters: "12 scooters available",
            description: "Historic mansion remains and top tourist attraction"
        },
        {
            name: "Capitol Park & Lagoon",
            emoji: "🌳",
            coordinates: [10.6765, 122.9532],
            type: "both",
            address: "Gatuslao Street, Bacolod City",
            hours: "24/7 Available",
            scooters: "18 scooters available",
            description: "Iconic park with lagoon and statues in Bacolod"
        },
        {
            name: "Bacolod Public Plaza",
            emoji: "⛪",
            coordinates: [10.6719, 122.9496],
            type: "return",
            address: "Araneta St, Bacolod City",
            hours: "24/7 Available",
            scooters: "16 scooters available",
            description: "Central plaza near San Sebastian Cathedral"
        }
    ];

    locations.forEach(location => {
        const emojiIcon = L.divIcon({
            html: `<div style="
                background: white;
                border: 3px solid #4F46E5;
                border-radius: 50%;
                width: 50px;
                height: 50px;
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 24px;
                box-shadow: 0 4px 12px rgba(79, 70, 229, 0.3);
                position: relative;
            ">${location.emoji}</div>`,
            className: 'custom-emoji-marker',
            iconSize: [50, 50],
            iconAnchor: [25, 25]
        });

        const marker = L.marker(location.coordinates, { icon: emojiIcon }).addTo(map);

        const popupContent = `
            <div class="map-popup">
                <div class="popup-header">
                    <span class="popup-emoji">${location.emoji}</span>
                    <h4>${location.name}</h4>
                </div>
                <div class="popup-content">
                    <p><strong>📍 Address:</strong> ${location.address}</p>
                    <p><strong>🕒 Hours:</strong> ${location.hours}</p>
                    <p><strong>🛵 Available:</strong> ${location.scooters}</p>
                    <p><strong>ℹ️ Info:</strong> ${location.description}</p>
                </div>
                <div class="popup-type">
                    <span class="type-badge ${location.type}">
                        ${location.type === 'pickup' ? '🚀 Pickup' : 
                          location.type === 'return' ? '🔄 Return' : '⭐ Both'}
                    </span>
                </div>
            </div>
        `;

        const tooltipContent = `
            <div class="map-tooltip">
                <div class="tooltip-header">
                    <span class="tooltip-emoji">${location.emoji}</span>
                    <h4>${location.name}</h4>
                </div>
                <p class="tooltip-description">${location.description}</p>
                <div class="tooltip-type">
                    <span class="type-badge ${location.type}">
                        ${location.type === 'pickup' ? '🚀 Pickup' : 
                          location.type === 'return' ? '🔄 Return' : '⭐ Both'}
                    </span>
                </div>
            </div>
        `;

        marker.bindPopup(popupContent, { maxWidth: 300, className: 'cityzipp-popup' });
        marker.bindTooltip(tooltipContent, { direction: 'top', offset: [0, -10], className: 'cityzipp-tooltip', permanent: false, sticky: false, opacity: 0.95 });

        marker.on('mouseover', function() { this.openTooltip(); });
        marker.on('mouseout', function() { this.closeTooltip(); });
    });

    const style = document.createElement('style');
    style.textContent = `
        .cityzipp-popup .leaflet-popup-content-wrapper { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; border-radius: 12px; box-shadow: 0 8px 32px rgba(0,0,0,0.3); }
        .cityzipp-popup .leaflet-popup-tip { background: #667eea; }
        .map-popup { padding: 8px; }
        .popup-header { display: flex; align-items: center; gap: 12px; margin-bottom: 12px; border-bottom: 1px solid rgba(255,255,255,0.2); padding-bottom: 8px; }
        .popup-emoji { font-size: 24px; }
        .popup-header h4 { margin: 0; color: white; font-size: 16px; font-weight: 600; }
        .popup-content p { margin: 6px 0; font-size: 13px; line-height: 1.4; }
        .popup-type { margin-top: 12px; text-align: center; }
        .type-badge { display: inline-block; padding: 4px 12px; background: rgba(255,255,255,0.2); border-radius: 20px; font-size: 12px; font-weight: 500; backdrop-filter: blur(10px); }
        .type-badge.pickup { background: rgba(34, 197, 94, 0.3); }
        .type-badge.return { background: rgba(59, 130, 246, 0.3); }
        .type-badge.both { background: rgba(245, 158, 11, 0.3); }
        .custom-emoji-marker { background: transparent; border: none; }
        .cityzipp-tooltip { background: linear-gradient(135deg, #4F46E5 0%, #7C3AED 100%); color: white; border: none; border-radius: 12px; box-shadow: 0 8px 32px rgba(0,0,0,0.3); padding: 0; font-size: 12px; max-width: 250px; }
        .cityzipp-tooltip::before { border-top-color: #4F46E5; }
        .map-tooltip { padding: 12px; text-align: center; }
        .tooltip-header { display: flex; align-items: center; justify-content: center; gap: 8px; margin-bottom: 8px; }
        .tooltip-emoji { font-size: 20px; }
        .tooltip-header h4 { margin: 0; color: white; font-size: 14px; font-weight: 600; }
        .tooltip-description { margin: 8px 0; font-size: 11px; line-height: 1.3; color: rgba(255, 255, 255, 0.9); }
        .tooltip-type { margin-top: 8px; }
        .tooltip-type .type-badge { font-size: 10px; padding: 3px 8px; }
    `;
    document.head.appendChild(style);

    const searchContainer = document.createElement('div');
    searchContainer.innerHTML = `
        <div style="position: absolute; top: 10px; left: 50%; transform: translateX(-50%); z-index: 1000; background: white; padding: 10px 15px; border-radius: 25px; box-shadow: 0 4px 15px rgba(0,0,0,0.2); display: flex; align-items: center; gap: 10px;">
            <input type="text" id="location-search" placeholder="🔍 Search locations..." style="border: none; outline: none; font-size: 14px; width: 200px; padding: 5px;">
            <button id="search-btn" style="background: linear-gradient(135deg, #4F46E5 0%, #7C3AED 100%); color: white; border: none; border-radius: 20px; padding: 8px 15px; cursor: pointer; font-size: 12px; transition: all 0.3s ease; font-weight: 600;">Search</button>
        </div>
    `;
    document.getElementById('cityzipp-map').appendChild(searchContainer);

    const searchInput = document.getElementById('location-search');
    const searchBtn = document.getElementById('search-btn');

    searchBtn.addEventListener('click', function() {
        const searchTerm = searchInput.value.toLowerCase();
        const matchingLocations = locations.filter(location => 
            location.name.toLowerCase().includes(searchTerm) ||
            location.address.toLowerCase().includes(searchTerm)
        );

        if (matchingLocations.length > 0) {
            map.setView(matchingLocations[0].coordinates, 15);
            const marker = map._layers[Object.keys(map._layers).find(key => 
                map._layers[key]._icon && map._layers[key]._icon.innerHTML.includes(matchingLocations[0].emoji)
            )];
            if (marker) {
                marker.openPopup();
            }
        }
    });

    searchInput.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            searchBtn.click();
        }
    });

    const locationCounter = document.createElement('div');
    locationCounter.innerHTML = `
        <div style="position: absolute; bottom: 10px; right: 10px; z-index: 1000; background: rgba(0,0,0,0.7); color: white; padding: 8px 12px; border-radius: 20px; font-size: 12px; backdrop-filter: blur(10px);">
            📍 ${locations.length} locations available
        </div>
    `;
    document.getElementById('cityzipp-map').appendChild(locationCounter);

    const locationBtn = document.createElement('div');
    locationBtn.innerHTML = `
        <div style="position: absolute; bottom: 10px; left: 10px; z-index: 1000;">
            <button id="find-location-btn" style="background: linear-gradient(135deg, #10B981 0%, #059669 100%); color: white; border: none; border-radius: 20px; padding: 8px 15px; cursor: pointer; font-size: 12px; transition: all 0.3s ease; font-weight: 600; box-shadow: 0 4px 15px rgba(16, 185, 129, 0.3);">📍 Find My Location</button>
        </div>
    `;
    document.getElementById('cityzipp-map').appendChild(locationBtn);

    const findLocationBtn = document.getElementById('find-location-btn');
    findLocationBtn.addEventListener('click', function() {
        if (navigator.geolocation) {
            findLocationBtn.textContent = '🔍 Finding...';
            findLocationBtn.style.background = 'linear-gradient(135deg, #F59E0B 0%, #D97706 100%)';

            navigator.geolocation.getCurrentPosition(function(position) {
                const userLat = position.coords.latitude;
                const userLng = position.coords.longitude;

                const userIcon = L.divIcon({
                    html: `<div style="
                        background: #10B981;
                        border: 3px solid white;
                        border-radius: 50%;
                        width: 40px;
                        height: 40px;
                        display: flex;
                        align-items: center;
                        justify-content: center;
                        font-size: 20px;
                        box-shadow: 0 4px 15px rgba(16, 185, 129, 0.4);
                        animation: pulse 2s infinite;
                    ">📍</div>`,
                    className: 'user-location-marker',
                    iconSize: [40, 40],
                    iconAnchor: [20, 20]
                });

                const userMarker = L.marker([userLat, userLng], { icon: userIcon }).addTo(map);
                userMarker.bindPopup(`
                    <div style="text-align: center; padding: 10px;">
                        <h4 style="margin: 0 0 10px 0; color: #10B981;">📍 Your Location</h4>
                        <p style="margin: 5px 0; font-size: 12px;">Lat: ${userLat.toFixed(6)}</p>
                        <p style="margin: 5px 0; font-size: 12px;">Lng: ${userLng.toFixed(6)}</p>
                    </div>
                `);

                map.setView([userLat, userLng], 15);

                findLocationBtn.textContent = '📍 Found!';
                findLocationBtn.style.background = 'linear-gradient(135deg, #10B981 0%, #059669 100%)';

                setTimeout(() => { findLocationBtn.textContent = '📍 Find My Location'; }, 2000);
            }, function() {
                findLocationBtn.textContent = '❌ Error';
                findLocationBtn.style.background = 'linear-gradient(135deg, #EF4444 0%, #DC2626 100%)';
                setTimeout(() => {
                    findLocationBtn.textContent = '📍 Find My Location';
                    findLocationBtn.style.background = 'linear-gradient(135deg, #10B981 0%, #059669 100%)';
                }, 2000);
            });
        } else {
            findLocationBtn.textContent = '❌ Not Supported';
            setTimeout(() => { findLocationBtn.textContent = '📍 Find My Location'; }, 2000);
        }
    });

    const pulseStyle = document.createElement('style');
    pulseStyle.textContent = `
        @keyframes pulse { 0% { transform: scale(1); } 50% { transform: scale(1.1); } 100% { transform: scale(1); } }
    `;
    document.head.appendChild(pulseStyle);
});


