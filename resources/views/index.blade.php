<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Погода</title>
    <link rel="stylesheet" href="{{ asset('css/weather.css') }}">
</head>
<body>

<!-- Смена города -->
<form method="get" style="text-align:center; margin:20px;">
    <label for="city">Выберите город: </label>
    <select name="city" id="city" onchange="this.form.submit()">
        <option value="Ust-Kamenogorsk" {{ $city == 'Ust-Kamenogorsk' ? 'selected' : '' }}>Усть-Каменогорск</option>
        <option value="Almaty" {{ $city == 'Almaty' ? 'selected' : '' }}>Алматы</option>
        <option value="Astana" {{ $city == 'Astana' ? 'selected' : '' }}>Астана</option>
    </select>
</form>

@if($weather)
    <table class="weather-table">
        <thead>
            <tr>
                <th colspan="2">Погода в {{ $displayCity }}</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Температура</td>
                <td>{{ $weather['temperature'] ?? 'нет данных' }} °C</td>
            </tr>
            <tr>
                <td>Скорость ветра</td>
                <td>{{ $weather['windspeed'] ?? 'нет данных' }} км/ч</td>
            </tr>
            <tr>
                <td>Направление ветра</td>
                <td>{{ $weather['winddirection'] ?? 'нет данных' }}°</td>
            </tr>
            <tr>
                <td>Время</td>
                <td>
                    @if(isset($weather['time']))
                        {{ \Carbon\Carbon::parse($weather['time'])
                            ->timezone('Asia/Almaty')
                            ->format('Y-m-d H:i') }}
                    @else
                        нет данных
                    @endif
                </td>
            </tr>
        </tbody>
    </table>
@else
    <p style="text-align:center;">Данные о погоде недоступны.</p>
@endif

</body>
</html>