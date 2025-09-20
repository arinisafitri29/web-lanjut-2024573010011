<!DOCTYPE html>
<html>
<head>
    <title>Laravel Calculator</title>
</head>
<body>
    <h1>Kalkulator Sederhana</h1>

    @if ($errors->any())
        <div style="color: red;">
            @foreach ($errors->all() as $error)
                {{ $error }} <br>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('calculator.calculate') }}">
        @csrf
        <select name="operator" required>
            <option value="+" {{ old('operator') == '+' ? 'selected' : '' }}>+</option>
            <option value="-" {{ old('operator') == '-' ? 'selected' : '' }}>-</option>
            <option value="*" {{ old('operator') == '*' ? 'selected' : '' }}>*</option>
            <option value="/" {{ old('operator') == '/' ? 'selected' : '' }}>/</option>
        </select>

        <input type="number" name="number1" value="{{ old('number1') }}" placeholder="Angka Pertama" required>
        <input type="number" name="number2" value="{{ old('number2') }}" placeholder="Angka Kedua" required>
        
        <button type="submit">Hitung</button>
    </form>

    @isset($result)
        <h2>Hasil: {{ $result }}</h2>
    @endisset
</body>
</html>