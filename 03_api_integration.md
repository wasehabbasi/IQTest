# Step 3 — API Integration Task

**API used:** OpenWeatherMap Current Weather API (`api.openweathermap.org/data/2.5/weather`)

## Implementation

- `api/weather.php` acts as a small server-side proxy: it calls the OpenWeather API with a city
  name and API key, then returns a simplified JSON response (city, temperature, condition,
  humidity) to the front-end. Doing this server-side keeps the API key out of the browser.
- The front-end (`public/index.html`) calls this proxy on page load with `fetch('api/weather.php?city=Rawalpindi')`
  and displays the result in the header, e.g. `Rawalpindi: 32°C, clear sky`.
- Error handling: if the city isn't found or the upstream request fails, the endpoint returns a
  clear JSON error and the UI falls back to "Weather unavailable" instead of breaking.

## To test it
1. Get a free API key from https://openweathermap.org/api
2. Paste it into `$apiKey` in `api/weather.php`
3. Open the app — the weather line in the header should populate within a second or two

## Screenshot
_Add a screenshot here of the app running with the weather line populated (e.g. "Rawalpindi: 32°C, clear sky") before submitting._

## GitHub commit
_After pushing to GitHub, link the specific commit that added `api/weather.php` and the front-end fetch call here._
