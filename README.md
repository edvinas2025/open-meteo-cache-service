# Open-Meteo Caching Service (Symfony)
Symfony app to act as a caching service between the
Open Metro API and employee dashboard

## What it does
- A single endpoint `GET /forecast` to get weather forecast details from the Open Meteo API
- The endpoint always call this Open Meteo endpoint: https://api.open-meteo.com/v1/forecast?latitude=52.52&longitude=13.41&current=temperature_2m&hourly=temperature_2m&forecast_days=1
- The endpoint cache the result from the API call for 5 minutes, returning the cached results if it has them

## Why are we creating this service
- The idea is that by adding in this caching layer the business can avoid paying for a commercial license for the Open Meteo API.
- This is also a required task from Cancer Research UK for the interview.

## Run it locally
From the repository root:

```bash
composer install
php -S localhost:8000 -t public
```
Alternatively using symfony CLI start server
```bash
composer install
symfony server:start
```
Then call:

```bash
curl http://localhost:8000/forecast
```
## Key files
- `src/Service/OpenMeteoClient.php` contains the cache + API call.
- `src/Controller/ForecastController.php` defines the public endpoint.
