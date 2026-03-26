<h1>Student List</h1>
<p>This is the student view page.</p>

<hr>

<h3>Register Student</h3>
<form action="/student/update" method="POST">
    @csrf @method('PUT') <input type="text" name="name" placeholder="Enter Name">
    <button type="submit">Register</button>
</form>