<!DOCTYPE html>
<html>
<head>
    <title>Viser X Dummy</title>
    <style>
        body { font-family: sans-serif; display: flex; justify-content: center; align-items: center; height: 100vh; background-color: #f3f4f6; }
        .card { background: white; padding: 40px; border-radius: 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); text-align: center;}
        h1 { color: #2563eb; }
    </style>
</head>
<body>
    <div class="card">
        <h1>Hello, {{ $name }}!</h1>
        <p>You are applying for the <strong>{{ $role }}</strong> position at <strong>{{ $company }}</strong>.</p>
    </div>
</body>
</html>
