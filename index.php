<?php
$con=new mysqli("localhost","root","","to_do_list");

if($con->connect_error){
    echo "Connection Failed".$con->connect_error;
}
if(isset($_POST['add'])){
    $task=$_POST['task'];
    $ins="INSERT INTO `tasks`(task) VALUES('$task')";
    
    if(!$con->query($ins)){
        echo"Insert  ERROR:".$con->error;
    }
}
if(isset($_GET['delete'])){
    $id=$_GET['delete'];
    $con->query("DELETE FROM `tasks` WHERE id=$id");
}
if(isset($_GET['complete'])){
    $id=$_GET['complete'];
    $con->query("UPDATE `tasks` SET `completed`=NOT completed WHERE id=$id");
}

$completed=$con->query("SELECT * FROM `tasks` WHERE completed=1");
$pending=$con->query("SELECT * FROM `tasks` WHERE completed=0");

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TO DO LIST</title>
    <style>
        /* Background Gradient */
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #74ebd5, #9face6);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }
     
        /* Container */
        .todo-container {
            background: rgba(255, 255, 255, 0.9);
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0px 4px 15px rgba(0, 0, 0, 0.2);
            width: 400px;
            text-align: center;
        }

        h2, h3 {
            margin-bottom: 15px;
            color: #333;
        }

        /* Form */
        form {
            display: flex;
            justify-content: center;
            margin-bottom: 20px;
        }

        input[type="text"] {
            padding: 10px;
            border: 2px solid #74ebd5;
            border-radius: 5px 0 0 5px;
            flex: 1;
            outline: none;
        }

        button {
            padding: 10px 15px;
            border: none;
            background-color: #4CAF50;
            color: white;
            font-weight: bold;
            border-radius: 0 5px 5px 0;
            cursor: pointer;
        }

        button:hover {
            background-color: #45a049;
        }

        /* Task List */
        ul {
            list-style: none;
            padding: 0;
            margin: 0;
            text-align: left;
        }

        li {
            background: #f9f9f9;
            margin: 8px 0;
            padding: 10px;
            border-radius: 8px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }

        li span {
            flex: 1;
        }

        .done {
            text-decoration: line-through;
            color: green;
            font-weight: bold;
        }

        a {
            text-decoration: none;
            margin-left: 10px;
            font-size: 18px;
        }

        a[href*="complete"] {
            color: #4CAF50;
        }

        a[href*="delete"] {
            color: #e74c3c;
        }

        a:hover {
            opacity: 0.7;
        }
    </style>
</head>
<body>
    <div class="todo-container">
        <h2>To do list</h2>
        <form action="" method="post">
            <input type="text" name="task" placeholder="Enter task..." required>
            <button type="submit" name="add">ADD</button>
        </form>

        <ul>
            <?php if(mysqli_num_rows($pending) > 0) { ?>
                <h3 id="todo">Pending Tasks</h3>
               <?php } ?>  
               <?php while($row=mysqli_fetch_array($pending)) { ?>
            <li>
                <span class="<?= $row['completed'] ? 'done' : '' ?>">
                    <?= $row['task'] ?>
                </span>
                <div>
                    <a href="?complete=<?= $row['id']?>">&#x2713;</a>
                    <a href="?delete=<?= $row['id']?>">&#x274C;</a>
                </div>
            </li>
            <?php } ?> 
        </ul>
        
        <ul>
            <?php if(mysqli_num_rows($completed) > 0) { ?>
                <h3 id="todo">Completed Task</h3>
               <?php } ?> 
            <?php while($row=mysqli_fetch_array($completed)) { ?>
            <li>
                <span class="<?= $row['completed'] ? 'done' : '' ?>">
                    <?= $row['task'] ?>
                </span>
                <div>
                    <a href="?complete=<?= $row['id']?>">&#x21BA;</a>
                    <a href="?delete=<?= $row['id']?>">&#x274C;</a>
                </div>
            </li>
            <?php } ?>
        </ul>
    </div>
</body>
</html>
