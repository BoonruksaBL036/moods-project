<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Mood Log</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light bg-light">
        <div class="container-fluid">
            <a class="navbar-brand" href="/dashboard">My App</a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('moods.index') }}">Mood Tracker</a>
                    </li>
                </ul>
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="#" id="logoutButton">Logout</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-5">
        <h1>Edit Mood Log</h1>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="card">
            <div class="card-body">
                <form action="{{ route('moods.update', $mood) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label for="date" class="form-label">Date</label>
                        <input type="date" class="form-control" id="date" name="date" value="{{ old('date', $mood->date) }}" required>
                    </div>
                    <div class="mb-3">
                        <label for="mood" class="form-label">How were you feeling?</label>
                        <select class="form-select" id="mood" name="mood" required>
                            <option value="happy" {{ old('mood', $mood->mood) == 'happy' ? 'selected' : '' }}>Happy</option>
                            <option value="sad" {{ old('mood', $mood->mood) == 'sad' ? 'selected' : '' }}>Sad</option>
                            <option value="neutral" {{ old('mood', $mood->mood) == 'neutral' ? 'selected' : '' }}>Neutral</option>
                            <option value="excited" {{ old('mood', $mood->mood) == 'excited' ? 'selected' : '' }}>Excited</option>
                            <option value="calm" {{ old('mood', $mood->mood) == 'calm' ? 'selected' : '' }}>Calm</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="notes" class="form-label">Notes (Optional)</label>
                        <textarea class="form-control" id="notes" name="notes" rows="3">{{ old('notes', $mood->notes) }}</textarea>
                    </div>
                    <a href="{{ route('moods.index') }}" class="btn btn-secondary">Cancel</a>
                    <button type="submit" class="btn btn-primary">Update Log</button>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
    <script>
        document.getElementById('logoutButton').addEventListener('click', function(event) {
            event.preventDefault();
            const token = localStorage.getItem('accessToken');
            axios.post('/api/logout', {}, {
                headers: { 'Authorization': `Bearer ${token}` }
            })
            .finally(() => {
                localStorage.removeItem('accessToken');
                window.location.href = '/login';
            });
        });
    </script>
</body>
</html>
