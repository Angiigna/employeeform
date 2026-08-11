<!doctype html>

<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />

```
<title>Employee Form</title>

<link rel="stylesheet" href="styles.css" />

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

<link
    href="https://fonts.googleapis.com/css2?family=Fleur+De+Leah&family=IBM+Plex+Serif:wght@100;200;300;400;500;600;700&family=UnifrakturMaguntia&display=swap"
    rel="stylesheet"
/>
```

</head>

<body>

```
<div class="form-container">

    <form action="submit.php" method="POST">

        <h1>Employee Registration Form</h1>

        <div class="form-group">
            <label for="first-name">First Name:</label>
            <input
                type="text"
                id="first-name"
                name="first_name"
                required
            />
        </div>

        <div class="form-group">
            <label for="last-name">Last Name:</label>
            <input
                type="text"
                id="last-name"
                name="last_name"
                required
            />
        </div>

        <div class="form-group">
            <label for="employee-id">Employee ID:</label>
            <input
                type="text"
                id="employee-id"
                name="employee_id"
                required
            />
        </div>

        <div class="form-group">
            <label for="designation">Designation:</label>

            <select
                id="designation"
                name="designation"
                required
            >
                <option value="">Select Designation</option>
                <option value="manager">Manager</option>
                <option value="developer">Developer</option>
                <option value="designer">Designer</option>
            </select>
        </div>

        <div class="form-group">
            <label for="email">Email:</label>

            <input
                type="email"
                id="email"
                name="email"
                required
            />
        </div>

        <div class="form-group">
            <label for="contact-number">Contact Number:</label>

            <input
                type="text"
                id="contact-number"
                name="contact_number"
                required
                pattern="[0-9]{10}"
                maxlength="10"
            />
        </div>

        <button type="submit">Submit</button>

    </form>

</div>
```

</body>

</html>
