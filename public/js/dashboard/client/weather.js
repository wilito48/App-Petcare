document.addEventListener('DOMContentLoaded', function () {
    const weatherWidget = document.getElementById('minimalWeatherWidget');

    if (!weatherWidget) return;

    // Coordenadas por defecto (Bogotá, Colombia) - Se puede ajustar o pedir geolocalización
    const defaultLat = 4.6097;
    const defaultLon = -74.0817;

    function getWeatherIcon(code) {
        // Mapeo de códigos WMO a iconos FontAwesome
        const icons = {
            0: 'fa-sun', // Despejado
            1: 'fa-cloud-sun', // Mayormente despejado
            2: 'fa-cloud-sun', // Parcialmente nublado
            3: 'fa-cloud', // Nublado
            45: 'fa-smog', // Niebla
            48: 'fa-smog', // Niebla con escarcha
            51: 'fa-cloud-rain', // Llovizna ligera
            53: 'fa-cloud-rain', // Llovizna moderada
            55: 'fa-cloud-showers-heavy', // Llovizna densa
            61: 'fa-cloud-rain', // Lluvia ligera
            63: 'fa-cloud-showers-heavy', // Lluvia moderada
            65: 'fa-cloud-showers-heavy', // Lluvia fuerte
            80: 'fa-cloud-rain', // Lluvia ligera
            81: 'fa-cloud-showers-heavy', // Lluvia moderada
            82: 'fa-cloud-showers-heavy', // Lluvia violenta
            95: 'fa-bolt', // Tormenta
            96: 'fa-bolt', // Tormenta con granizo
            99: 'fa-bolt' // Tormenta fuerte
        };
        return icons[code] || 'fa-cloud';
    }

    function fetchWeather(lat, lon) {
        const url = `https://api.open-meteo.com/v1/forecast?latitude=${lat}&longitude=${lon}&current_weather=true&timezone=auto`;

        fetch(url)
            .then(response => response.json())
            .then(data => {
                const current = data.current_weather;
                const temp = Math.round(current.temperature);
                const iconClass = getWeatherIcon(current.weathercode);

                // Actualizar DOM
                weatherWidget.innerHTML = `
                    <i class="fas ${iconClass} weather-icon"></i>
                    <div class="weather-info">
                        <span class="weather-temp">${temp}°C</span>
                        <span class="weather-desc">Clima Actual</span>
                    </div>
                `;
            })
            .catch(error => {
                console.error('Error fetching weather:', error);
                weatherWidget.innerHTML = '<span class="weather-loading">No disponible</span>';
            });
    }

    // Iniciar con coordenadas por defecto
    fetchWeather(defaultLat, defaultLon);

    // Opcional: Intentar geolocalización del usuario
    if ("geolocation" in navigator) {
        navigator.geolocation.getCurrentPosition(function (position) {
            fetchWeather(position.coords.latitude, position.coords.longitude);
        });
    }
});
