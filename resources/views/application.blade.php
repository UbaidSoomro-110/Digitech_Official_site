<!DOCTYPE html>
<html>

<head>
    <title>Application Form</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <style>
        form {
            max-width: 600px;
            margin: 40px auto;
            padding: 20px;
            border: 1px solid #ccc;
            border-radius: 10px;
        }

        label {
            display: block;
            margin-top: 15px;
        }

        input,
        select {
            width: 100%;
            padding: 8px;
            margin-top: 5px;
        }

        button {
            margin-top: 20px;
            padding: 10px 20px;
            background-color: #28a745;
            color: white;
            border: none;
            border-radius: 5px;
        }
    </style>
</head>

<body>
    <form action="{{ route('application.submit') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <label for="full_name">Full Name</label>
        <input type="text" name="full_name" required>

        <label for="father_name">Father Name</label>
        <input type="text" name="father_name" required>

        <label for="email">Email</label>
        <input type="email" name="email" required>

        <label for="phone">Phone</label>
        <input type="text" name="phone" required>

        <label for="course">Course</label>
        <select name="course" required>
            <option value="">Select Course</option>
            <option value="Web Development">Web Development</option>
            <option value="Graphic Design">Graphic Design</option>
            <option value="Data Science">Data Science</option>
        </select>

        <label for="cv">Upload CV (PDF/DOC)</label>
        <input type="file" name="cv" accept=".pdf,.doc,.docx" required>

        <button type="submit">Submit Application</button>
    </form>
</body>

</html>