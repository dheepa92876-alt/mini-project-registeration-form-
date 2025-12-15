<?php include("header.html") ?>
<body>
    <h1>Registration Page</h1>
    <form action="connect.php" method="post">
        <label for="username">Username:</label>
        <input type="text" id="username" name="n" required><br><br>

        <label for="Age">Age</label>
        <input type="number" id="Age" name="a" required><br><br>

        <label for="DOB">DOB:</label>
        <input type="date" id="DOB" name="b" required><br><br>

        <label for="Gender">Gender:</label>
        <input type="radio" id="Gender" name="c" value="male" required>
        <label for="Gender">Male</label>
        <input type="radio" id="Gender" name="c" value="female" required>
        <label for="Gender">Female</label>
        <input type="radio" id="Gender" name="c" value="other" required>
        <label for="Gender">Others</label><br><br>

        <label for="email">Email:</label>
        <input type="email" id="email" name="d" required><br><br>
        
        <label for="password">Password:</label>
        <input type="password" id="password" name="f" required><br><br>

        <label for="Department">Department:</label>

        <select name="g" id="Department">
            <option value="CSE(AI&ML)">CSE</option>
            <option value="ECE">ECE</option>
            <option value="MECH">MECH</option>
            <option value="CIVIL">CIVIL</option>
            <option value="IT">IT</option>
        </select>
        <br><br>
        <input type="submit" value="Register">
        <input type="reset" value="Reset">

    </form>
    
</body>
<?php include("footer.html")?>