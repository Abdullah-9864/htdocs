<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Event Scheduler</title>
</head>
<body>

<h2>Add New Event</h2>

<form action="save.php" method="POST">

    <fieldset>
        <legend>Event Details</legend>

        <!-- Main Category -->
        <label for="category">Event Category:</label><br>
        <select name="category" id="category" required onchange="updateSubcategories()">
            <option value="">-- Select Category --</option>
            <option value="personal">Personal</option>
            <option value="academic">Academic</option>
            <option value="work">Work</option>
            <option value="recurring">Recurring</option>
        </select>
        <br><br>

        <!-- Subcategory -->
        <label for="subcategory">Event Subcategory:</label><br>
        <select name="subcategory" id="subcategory" required>
            <option value="">-- Select Subcategory --</option>
        </select>
        <br><br>

        <!-- Event Title -->
        <label for="title">Event Title:</label><br>
        <input type="text" name="title" id="title" required>
        <br><br>

        <!-- Event Date -->
        <label for="date">Event Date:</label><br>
        <input type="date" name="date" id="date" required>
        <input type="time" name="time" id="time" required>
        <br><br>

        <!-- Reminder -->
        <label for="reminder">Remind me (days before):</label><br>
        <input type="number" name="reminder" id="reminder" min="0" required>
        <br><br>

        <!-- Email -->
        <label for="email">Email:</label><br>
        <input type="email" name="email" id="email" required>
        <br><br>

        <button type="submit">Save Event</button>
    </fieldset>

</form>

<script>
    const subcategories = {
        personal: [
            { value: "birthday", text: "Birthday" },
            { value: "anniversary", text: "Anniversary" },
            { value: "wedding", text: "Wedding" },
            { value: "deadline", text: "Deadline" }
        ],
        academic: [
            { value: "exam", text: "Exam" },
            { value: "assignment", text: "Assignment" },
            { value: "project", text: "Project" },
            { value: "semester", text: "Semester Start / End" }
        ],
        work: [
            { value: "meeting", text: "Meeting" },
            { value: "deadline", text: "Work Deadline" }
        ],
        recurring: [
            { value: "bill", text: "Bill" },
            { value: "workout", text: "Workout" },
            { value: "medication", text: "Medication" }
        ]
    };

    function updateSubcategories() {
        const categorySelect = document.getElementById("category");
        const subcategorySelect = document.getElementById("subcategory");

        const selectedCategory = categorySelect.value;

        // Reset subcategory
        subcategorySelect.innerHTML = '<option value="">-- Select Subcategory --</option>';

        if (!selectedCategory) return;

        subcategories[selectedCategory].forEach(item => {
            const option = document.createElement("option");
            option.value = item.value;
            option.textContent = item.text;
            subcategorySelect.appendChild(option);
        });
    }
</script>

</body>
</html>
