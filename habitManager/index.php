<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Habit Manager</title>
</head>
<body>

    <?php
    $x=5;
    $y=10;
    echo $x + $y;
    ?>


    <h1>habit manager</h1>
        <form action="">
            <input type="text" id="taskInput" placeholder="Enter your task..." >
            <button type="button" onclick="addTask()">Add Task</button>
            <ul id="taskList"></ul>
        </form>
        <script>
            function addTask()
            {
                const input = document.getElementById('taskInput');
                const task = input.value.trim();
                // console.log(task);
                if(task ==="")
            {
                alert("please enter a task");
                return;
            }
            const li = document.createElement("li");
            li.innerText = task;
            document.getElementById("taskList").appendChild(li);
            // input.value="";

            }
        </script>
    
</body>
</html>