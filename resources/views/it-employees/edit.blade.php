<form action="{{ route('it-employees.update', $itEmployees->id) }}" method="get">
    @csrf
    <label for="name">Name:</label>
    <input type="text" id="name" name="name" value="{{ $itEmployees->name }}" required>

    <label for="age">Age:</label>
    <input type="number" id="age" name="age" value="{{ $itEmployees->age }}" required>

    <label for="skills">Skills:</label>
    <input type="text" id="skills" name="skills" value="{{ $itEmployees->skills }}" required>

    <label for="address">Address:</label>
    <input type="text" id="address" name="address" value="{{ $itEmployees->address }}" required>

    <label for="designation">Designation:</label>
    <input type="text" id="designation" name="designation" value="{{ $itEmployees->designation }}" required>

    <button type="submit">Update</button>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
</form>


{{-- Css styling --}}
<style>
    form {
        max-width: 400px;
        margin: 0 auto;
        padding: 20px;
        border: 1px solid #ccc;
        border-radius: 5px;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
    }

    label {
        display: block;
        margin-bottom: 5px;
    }

    input {
        width: 100%;
        padding: 8px;
        margin-bottom: 10px;
        border: 1px solid #ccc;
        border-radius: 4px;
    }

    button {
        background-color: darkblue;
        color: white;
        padding: 10px 15px;
        border: none;
        border-radius: 5px;
        cursor: pointer;
    }

    button:hover {
        background-color: blue;
    }
</style>

