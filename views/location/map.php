<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Find Nearby Hospitals - Doccure</title>
    <link rel="stylesheet" href="/assets/css/bootstrap.min.css">
    <style>
        #map {
            height: 600px;
            width: 100%;
            border-radius: 10px;
        }
        .hospital-card {
            border: 1px solid #ddd;
            padding: 15px;
            margin: 10px 0;
            border-radius: 8px;
        }
    </style>
</head>
<body>
    <div class="container mt-5">
        <h2>Find Nearby Hospitals</h2>
        
        <div class="row">
            <div class="col-md-8">
                <div id="map"></div>
            </div>
            
            <div class="col-md-4">
                <h4>Nearby Hospitals</h4>
                <div id="hospital-list"></div>
                
                <button id="share-location" class="btn btn-danger btn-block mt-3">
                    🚨 Share Emergency Location
                </button>
            </div>
        </div>
    </div>

    <script src="/assets/js/jquery.min.js"></script>
    <script src="https://maps.googleapis.com/maps/api/js?key=YOUR_GOOGLE_MAPS_API_KEY&libraries=places"></script>
    <script>
        let map;
        let userMarker;
        let hospitalMarkers = [];

        function initMap() {
            // Get user's current location
            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(position => {
                    const userLocation = {
                        lat: position.coords.latitude,
                        lng: position.coords.longitude
                    };

                    // Initialize map
                    map = new google.maps.Map(document.getElementById('map'), {
                        center: userLocation,
                        zoom: 13
                    });

                    // Add user marker
                    userMarker = new google.maps.Marker({
                        position: userLocation,
                        map: map,
                        title: 'Your Location',
                        icon: 'http://maps.google.com/mapfiles/ms/icons/blue-dot.png'
                    });

                    // Update location in database
                    updateUserLocation(userLocation.lat, userLocation.lng);

                    // Find nearby hospitals
                    findNearbyHospitals(userLocation.lat, userLocation.lng);
                });
            }
        }

        function updateUserLocation(lat, lng) {
            $.post('/location/update', {
                latitude: lat,
                longitude: lng,
                location_type: 'current'
            });
        }

        function findNearbyHospitals(lat, lng) {
            $.get('/location/nearby-hospitals', {
                latitude: lat,
                longitude: lng,
                radius: 10
            }, function(hospitals) {
                displayHospitals(hospitals);
            });
        }

        function displayHospitals(hospitals) {
            // Clear existing markers
            hospitalMarkers.forEach(marker => marker.setMap(null));
            hospitalMarkers = [];

            let listHTML = '';

            hospitals.forEach(hospital => {
                // Add marker
                const marker = new google.maps.Marker({
                    position: { lat: parseFloat(hospital.latitude), lng: parseFloat(hospital.longitude) },
                    map: map,
                    title: hospital.hospital_name,
                    icon: 'http://maps.google.com/mapfiles/ms/icons/red-dot.png'
                });

                marker.addListener('click', () => {
                    const infoWindow = new google.maps.InfoWindow({
                        content: `<h5>${hospital.hospital_name}</h5><p>Distance: ${hospital.distance.toFixed(2)} km</p><button onclick="getDirections(${hospital.latitude}, ${hospital.longitude})">Get Directions</button>`
                    });
                    infoWindow.open(map, marker);
                });

                hospitalMarkers.push(marker);

                // Add to list
                listHTML += `
                    <div class="hospital-card">
                        <h5>${hospital.hospital_name}</h5>
                        <p>Distance: ${hospital.distance.toFixed(2)} km</p>
                        <button class="btn btn-sm btn-primary" onclick="getDirections(${hospital.latitude}, ${hospital.longitude})">Directions</button>
                    </div>
                `;
            });

            $('#hospital-list').html(listHTML);
        }

        function getDirections(lat, lng) {
            navigator.geolocation.getCurrentPosition(position => {
                const origin = `${position.coords.latitude},${position.coords.longitude}`;
                const destination = `${lat},${lng}`;
                const url = `https://www.google.com/maps/dir/?api=1&origin=${origin}&destination=${destination}`;
                window.open(url, '_blank');
            });
        }

        $('#share-location').click(function() {
            if (confirm('Share your location with emergency services?')) {
                navigator.geolocation.getCurrentPosition(position => {
                    $.post('/location/emergency-share', {
                        latitude: position.coords.latitude,
                        longitude: position.coords.longitude,
                        emergency_type: 'medical'
                    }, function(response) {
                        alert('Emergency location shared! Help is on the way.');
                    });
                });
            }
        });

        // Initialize map on load
        initMap();
    </script>
</body>
</html>
