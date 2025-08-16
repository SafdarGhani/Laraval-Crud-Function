<h2 >Crud Operation(IT Employees Database)</h2>

<div class="tablecontainer">
    
    
<div class="foam-button">
    <a href="{{ route('it-employees.create') }}">Add Employees</a>
</div>

   <div class="table">
     <table border="1" cellpadding="10" cellspacing="0">
   <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Age</th>
            <th>Skills</th>
            <th>Address</th>
            <th>Designation</th>
            <th colspan="2" style="text-align: center">Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($itEmployees as $employee)
            <tr>
                <td>{{ $employee->id }}</td>
                <td>{{ $employee->name }}</td>
                <td>{{ $employee->age }}</td>
                <td>{{ $employee->skills }}</td>
                <td>{{ $employee->address }}</td>
                <td>{{ $employee->designation }}</td>
                <td><a href="{{ route('it-employees.edit', $employee->id) }}" class="edit">Edit</a></td>
                {{-- Delete Method --}}
                 <td>
                    <form action="{{ route('it-employees.destroy', $employee->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this employee?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="delete">Delete</button>
                    </form>
                </td>
               
            </tr>
        @endforeach
    </tbody>
</table>
   </div>

</div>


<div>
     @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
</div> 



{{-- Css styling --}}
<style>
    h2 {
        text-align: center;
        margin-bottom: 20px;
        background-color: #f2f2f2
    }
    .tablecontainer {
        margin-top: 100px;
        max-width: 800px;
        margin: 0 auto;
        padding: 20px;
        border: 1px solid #ccc;
        border-radius: 5px;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
    }

    .foam-button {
        display: inline-block;
        margin-bottom: 20px;
        display: flex;
        justify-content: end;
    }

    a {
        text-decoration: none;
        background-color: green;
        color: #fff;
        padding: 10px 20px;
        border-radius: 5px;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
       

    }
   table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 20px;
    }

    th, td {
        border: 1px solid #ddd;
        padding: 8px;
        text-align: left;
    }

    th {
        background-color: #f2f2f2;
    }

    tr:nth-child(even) {
        background-color: #f9f9f9;
    }

    tr:hover {
        background-color: #f1f1f1;
    }
    .edit{
        background-color: orange;
        color: #fff;
        padding: 5px 10px;
        border-radius: 3px;
        text-decoration: none;
        font-family:-apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, 'Open Sans', 'Helvetica Neue', sans-serif;
        font-style: italic;
        font-weight: 500;
    }
    .delete {
        background-color: red;
        color: #fff;
        padding: 6px 10px;
        border-radius: 3px;
        border: none;
        margin-top: 15px;
        cursor: pointer;
        font-family:-apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, 'Open Sans', 'Helvetica Neue', sans-serif;
        font-style: italic;
        font-weight: 500;
        
    }
</style>